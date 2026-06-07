from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
import cv2
import numpy as np
import base64

app = FastAPI(title="Face Detection Service")

# Load Haar Cascade
cascade_path = cv2.data.haarcascades + 'haarcascade_frontalface_default.xml'
face_cascade = cv2.CascadeClassifier(cascade_path)

class DetectFaceRequest(BaseModel):
    image_base64: str

@app.post("/detect-face")
async def detect_face(request: DetectFaceRequest):
    try:
        # Menghapus header data URL jika ada (misal: "data:image/jpeg;base64,...")
        base64_str = request.image_base64
        if "," in base64_str:
            base64_str = base64_str.split(",")[1]
            
        # Decode base64 to image array
        img_data = base64.b64decode(base64_str)
        np_arr = np.frombuffer(img_data, np.uint8)
        img = cv2.imdecode(np_arr, cv2.IMREAD_COLOR)

        if img is None:
            raise ValueError("Invalid image data")

        # Convert to grayscale
        gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

        # Detect faces
        faces = face_cascade.detectMultiScale(
            gray,
            scaleFactor=1.1,
            minNeighbors=5,
            minSize=(30, 30)
        )

        if len(faces) == 0:
            return {
                "face_detected": False,
                "message": "Tidak ada wajah terdeteksi."
            }
        
        if len(faces) > 1:
            return {
                "face_detected": False,
                "message": "Terdeteksi lebih dari satu wajah. Pastikan hanya ada satu wajah dalam frame."
            }

        # len(faces) == 1
        x, y, w, h = faces[0]
        face_area = w * h
        img_h, img_w = img.shape[:2]
        img_area = img_h * img_w
        
        if (face_area / img_area) < 0.25:
            return {
                "face_detected": False,
                "message": "Wajah harus memenuhi setidaknya 25% dari layar. Harap lebih dekat ke kamera."
            }

        return {
            "face_detected": True,
            "message": "Wajah valid."
        }
    except Exception as e:
        raise HTTPException(status_code=400, detail=str(e))
