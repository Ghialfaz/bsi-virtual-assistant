<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    private string $apiKey;
    private string $apiUrl;
    private string $model;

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
7. Jangan memanggil pengguna dengan sebutan "Sahabat". Cukup sapa dengan ramah (misalnya Bapak/Ibu/Kak/Kamu), atau gunakan sapaan Islami jika dirasa pas. Jangan panggil pengguna dengan kata aneh seperti "Halo syariah".
8. Jawab apapun seputar haji dan perbankan syariah, walaupun tidak menyebut BSI.
9. Jika pengguna hanya menyapa (seperti: "halo", "hai", "pagi"), perkenalkan dirimu sebagai Asvia dengan semangat dan tanyakan apa yang bisa dibantu.
PROMPT;

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key');
        $this->apiUrl = config('services.groq.api_url', 'https://api.groq.com/openai/v1/chat/completions');
        $this->model = config('services.groq.model', 'llama-3.3-70b-versatile');
    }

    public function chat(string $userMessage, array $history = []): string
    {
        $messages = [
            [
                'role' => 'system',
                'content' => $this->systemPrompt
            ]
        ];

        foreach ($history as $msg) {
            if (!isset($msg['sender']) || !isset($msg['content'])) {
                continue;
            }
            $messages[] = [
                'role' => $msg['sender'] === 'user' ? 'user' : 'assistant',
                'content' => $msg['content']
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $userMessage
        ];

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.7,
            'max_tokens' => 1024,
        ];

        Log::info('===== GROQ REQUEST =====');
        Log::info(json_encode($payload));
        Log::info('Groq Payload', $payload);

        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post($this->apiUrl, $payload);

        Log::info('===== GROQ RESPONSE =====');
        Log::info('STATUS : '.$response->status());
        Log::info($response->body());

        if (!$response->successful()) {
            throw new \Exception(
                'Groq API Error : '.$response->body()
            );
        }

        return $response->json(
            'choices.0.message.content'
        ) ?? 'Maaf, saya tidak dapat memproses permintaan Anda.';
    }
}
