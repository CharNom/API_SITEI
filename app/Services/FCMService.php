<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class FCMService
{
    /**
     * Send push notification via FCM HTTP v1 API
     */
    public static function sendNotification($fcmToken, $title, $body, $data = [])
    {
        if (empty($fcmToken)) return false;

        $credentialPath = storage_path('app/firebase_credentials.json');
        
        if (!file_exists($credentialPath)) {
            Log::error('Firebase credential file not found at: ' . $credentialPath);
            return false;
        }

        try {
            $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
            $credentials = new ServiceAccountCredentials($scopes, $credentialPath);
            $token = $credentials->fetchAuthToken();
            $accessToken = $token['access_token'] ?? null;

            if (!$accessToken) {
                Log::error('Failed to get FCM access token.');
                return false;
            }

            $projectId = json_decode(file_get_contents($credentialPath), true)['project_id'];

            $message = [
                'message' => [
                    'token' => $fcmToken,
                    'notification' => [
                        'title' => $title,
                        'body' => $body
                    ],
                    'data' => (object)$data
                ]
            ];

            $response = Http::withToken($accessToken)
                ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $message);

            if ($response->successful()) {
                return true;
            } else {
                Log::error('FCM Send Error: ' . $response->body());
                return false;
            }
        } catch (Exception $e) {
            Log::error('FCM Exception: ' . $e->getMessage());
            return false;
        }
    }
}
