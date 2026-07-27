<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TtsController extends Controller
{
    public function synthesize(Request $request)
    {
        try {

            $request->validate([
                'text' => ['required', 'string', 'max:1000'],
            ]);

            $apiKey = config('services.elevenlabs.api_key');
            $voiceId = config('services.elevenlabs.voice_id');

            if (empty($apiKey) || empty($voiceId)) {

                Log::error('ElevenLabs configuration missing.');

                return response()->json([
                    'error' => 'Konfigurasi ElevenLabs belum benar.',
                    'api_key' => empty($apiKey) ? 'NULL' : 'OK',
                    'voice_id' => empty($voiceId) ? 'NULL' : 'OK',
                ], 500);

            }

            Log::info('========== ELEVENLABS REQUEST ==========');
            Log::info('Voice ID : ' . $voiceId);
            Log::info('Text : ' . $request->text);

            $response = Http::timeout(60)
                ->withHeaders([
                    'xi-api-key'   => $apiKey,
                    'Accept'       => 'audio/mpeg',
                    'Content-Type' => 'application/json',
                ])
                ->post(
                    "https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}",
                    [
                        'text' => $request->text,

                        'model_id' => 'eleven_flash_v2_5',

                        'voice_settings' => [
                            'stability' => 0.4,
                            'similarity_boost' => 0.8,
                            'style' => 0.3,
                            'use_speaker_boost' => true,
                        ],
                    ]
                );

            Log::info('========== ELEVENLABS RESPONSE ==========');
            Log::info('Status : ' . $response->status());

            if (!$response->successful()) {

                Log::error('ElevenLabs Error');
                Log::error($response->body());

                return response()->json([
                    'error' => 'ElevenLabs API Error',
                    'status' => $response->status(),
                    'body' => json_decode($response->body(), true),
                ], 500);

            }

            Log::info('Audio berhasil dibuat.');

            return response($response->body(), 200, [
                'Content-Type' => 'audio/mpeg',
                'Content-Length' => strlen($response->body()),
                'Cache-Control' => 'no-store',
                'Accept-Ranges' => 'bytes',
            ]);

        } catch (\Throwable $e) {

            Log::error('========== TTS EXCEPTION ==========');
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());

            return response()->json([
                'error' => $e->getMessage(),
            ], 500);

        }
    }
}