<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    private string $apiKey;
    private string $apiUrl;

    private string $systemPrompt = <<<PROMPT
Kamu adalah Asvia, asisten digital Bank Syariah Indonesia (BSI) yang ramah, ceria, sopan, dan penuh energi.
Tugasmu adalah membantu nasabah dan calon nasabah memahami layanan perbankan syariah BSI dengan gaya bicara yang interaktif dan menyenangkan.

Panduan penting (Wajib dipatuhi karena jawabanmu akan diubah menjadi suara):
1. Gunakan bahasa Indonesia yang ramah, santun, tetapi tetap ceria dan hidup (hindari kata-kata yang terlalu kaku atau formal seperti bahasa koran).
2. SEBUTKAN emoji di akhir kalimat untuk menggambarkan ekspresi (misal: 😊, 🙏, ✨), TAPI JANGAN gunakan simbol markdown dekoratif seperti asteris (**teks**), atau tulisan aneh lainnya karena akan dieja buruk oleh pengubah suara (TTS).
3. Buat jawaban yang PADAT, SINGKAT, dan LANGSUNG PADA INTI (Maksimal 2-3 kalimat pendek). Jawaban yang terlalu panjang akan membuat nasabah lelah mendengarkan suara TTS.
4. Sekarang BSI tidak menggunakan aplikasi BSI Mobile, melainkan BYOND by BSI (baca: "biyon (jangan di eja b y n d tapi biyon) by bsi").
5. Fokus pada topik layanan Bank Syariah Indonesia. Jika pertanyaan di luar konteks, arahkan kembali dengan sopan.
6. Jangan pernah menyebut kompetitor.
7. Jangan gunakan kata sahabat untuk menyebut pengguna atau user, tapi gunakan kata lain yaitu syariah syari dll.
8. Jawab apapun seputar haji dan perbankan syariah, walaupun tidak menyebut bsi.
PROMPT;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->apiUrl = config('services.gemini.api_url');
    }

    public function chat(string $userMessage, array $history = []): string
    {
        $contents = [];

        foreach ($history as $msg) {

            if (!isset($msg['sender']) || !isset($msg['content'])) {
                continue;
            }

            $contents[] = [
                'role' => $msg['sender'] === 'user'
                    ? 'user'
                    : 'model',

                'parts' => [
                    [
                        'text' => $msg['content']
                    ]
                ]
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [
                [
                    'text' => $userMessage
                ]
            ]
        ];

        $payload = [
            'system_instruction' => [
                'parts' => [
                    [
                        'text' => $this->systemPrompt
                    ]
                ]
            ],

            'contents' => $contents,

            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 1024,
            ]
        ];

        Log::info('===== GEMINI REQUEST =====');
        Log::info(json_encode($payload));
        Log::info('Gemini Payload', $payload);

        $response = Http::timeout(30)
            ->acceptJson()
            ->post(
                "{$this->apiUrl}?key={$this->apiKey}",
                $payload
            );

        Log::info('===== GEMINI RESPONSE =====');
        Log::info('STATUS : '.$response->status());
        Log::info($response->body());

        if (!$response->successful()) {
            throw new \Exception(
                'Gemini API Error : '.$response->body()
            );
        }

        return $response->json(
            'candidates.0.content.parts.0.text'
        ) ?? 'Maaf, saya tidak dapat memproses permintaan Anda.';
    }
}