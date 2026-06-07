<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MedicalCase;
use App\Models\Mentorship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MedicalCaseController extends Controller {

    public function index() {
        return response()->json(
            MedicalCase::where('user_id', Auth::id())
                ->orderBy('tanggal_tindakan', 'desc')
                ->get()
        );
    }

    public function store(Request $request) {
        // Validasi Manual untuk menangkap pesan error detail
        $validator = Validator::make($request->all(), [
            'tanggal_tindakan' => 'required|date',
            'jenis_kelamin'    => 'required', 
            'umur'             => 'required|integer',
            'diagnosis'        => 'required|array',
            'tindakan'         => 'required|string',
            'jenis_kasus'      => 'required|string',
            'jenis_anestesi'   => 'required|string',
            'dpjp_name'        => 'required|string',
            'catatan'          => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        // Normalisasi Jenis Kelamin (Convert Laki-laki -> L, Perempuan -> P)
        $jk = strtoupper($data['jenis_kelamin']);
        if (str_starts_with($jk, 'L')) {
            $jk = 'L';
        } elseif (str_starts_with($jk, 'P')) {
            $jk = 'P';
        }

        $case = MedicalCase::create([
            'user_id'          => Auth::id(),
            'tanggal_tindakan' => $data['tanggal_tindakan'],
            'jenis_kelamin'    => $jk,
            'umur'             => $data['umur'],
            'diagnosis'        => $data['diagnosis'],
            'tindakan'         => $data['tindakan'],
            'jenis_kasus'      => $data['jenis_kasus'],
            'jenis_anestesi'   => $data['jenis_anestesi'],
            'dpjp_name'        => $data['dpjp_name'],
            'catatan'          => $data['catatan'] ?? null,
            'status'           => 'pending'
        ]);

        return response()->json([
            'message' => 'Kasus berhasil disimpan',
            'data'    => $case
        ], 201);
    }

    public function getKonsulen() {
        $user = Auth::user();
        $mentorship = Mentorship::with('lecturer')
            ->where('student_id', $user->id)
            ->first();

        return response()->json([
            'konsulen_name' => $mentorship ? $mentorship->lecturer->name : null
        ]);
    }

    public function getLecturerCases() {
        $lecturerId = Auth::id();

        $studentIds = Mentorship::where('lecturer_id', $lecturerId)->pluck('student_id');

        $cases = MedicalCase::with('user')
            ->whereIn('user_id', $studentIds)
            ->orderBy('tanggal_tindakan', 'desc')
            ->get();

        return response()->json($cases);
    }

    public function verifyCase(Request $request, $id) {
        $request->validate([
            'action' => 'required|in:approve,reject,pending'
        ]);

        $case = MedicalCase::find($id);

        if (!$case) {
            return response()->json(['message' => 'Kasus tidak ditemukan.'], 404);
        }

        $isMentor = Mentorship::where('lecturer_id', Auth::id())
            ->where('student_id', $case->user_id)
            ->exists();

        if (!$isMentor) {
            return response()->json(['message' => 'Anda tidak memiliki hak akses untuk memverifikasi residen ini.'], 403);
        }

        $status = 'pending';
        if ($request->action === 'approve') $status = 'verified';
        if ($request->action === 'reject') $status = 'rejected';

        $case->update(['status' => $status]);

        $messages = [
            'verified' => 'Kasus berhasil diverifikasi.',
            'rejected' => 'Kasus telah ditolak.',
            'pending'  => 'Verifikasi kasus telah dibatalkan (Kembali ke Pending).'
        ];

        return response()->json([
            'message' => $messages[$status],
            'data' => $case
        ]);
    }
}