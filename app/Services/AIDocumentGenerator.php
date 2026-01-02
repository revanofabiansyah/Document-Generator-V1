<?php

namespace App\Services;

use OpenAI;

class AIDocumentGenerator
{
    protected $client;

    public function __construct()
    {
        $apiKey = config('openai.api_key');
        
        if (!$apiKey) {
            throw new \Exception('OpenAI API key tidak ditemukan di .env (OPENAI_API_KEY)');
        }
        
        $this->client = OpenAI::client($apiKey);
    }

    /**
     * Generate body content (paragraph1, keterangan, paragraph2) dari prompt
     * 
     * @param string $prompt User prompt untuk generate content
     * @return array Array dengan keys: paragraph1, hari, tanggal, waktu, tempat, paragraph2
     */
    public function generateBodyContent(string $prompt): array
    {
        $systemPrompt = <<<'SYSTEM'
Anda adalah expert dalam membuat surat undangan rapat profesional dalam bahasa Indonesia.
Tugas Anda adalah menghasilkan konten untuk surat undangan rapat berdasarkan prompt dari user.

Anda harus menghasilkan response dalam format JSON dengan struktur berikut:
{
    "paragraph1": "Paragraf pembuka surat (3-4 kalimat yang berisi konteks dan tujuan utama rapat)",
    "hari": "Hari (contoh: Senin)",
    "tanggal": "Tanggal rapat (format: DD Bulan YYYY, contoh: 15 Januari 2026)",
    "waktu": "Waktu rapat (format: HH:MM - HH:MM, contoh: 14:00 - 15:30)",
    "tempat": "Tempat/Lokasi rapat (contoh: Ruang Rapat Lt. 2 atau Link Zoom: ...)",
    "paragraph2": "Paragraf penutup surat (2-3 kalimat yang ringkas dan profesional, berisi atas perhatian/apresiasi dan tanda tangan)"
}

PENTING:
- Gunakan bahasa Indonesia yang formal dan profesional
- Setiap paragraf harus ringkas dan jelas (tidak lebih dari 4-5 kalimat)
- Hari dan tanggal harus benar dan realistis (gunakan tanggal masa depan jika perlu)
- Waktu dan tempat harus spesifik dan jelas
- Response HARUS valid JSON format
- Jangan tambahkan penjelasan diluar JSON
SYSTEM;

        try {
            $response = $this->client->chat()->create([
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $systemPrompt,
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

            // Extract content dari response
            $content = $response->choices[0]->message->content;

            // Parse JSON response
            $data = json_decode($content, true);

            if (!$data || !is_array($data)) {
                throw new \Exception('Invalid JSON response from OpenAI: ' . $content);
            }

            return [
                'paragraph1' => $data['paragraph1'] ?? '',
                'hari' => $data['hari'] ?? '',
                'tanggal' => $data['tanggal'] ?? '',
                'waktu' => $data['waktu'] ?? '',
                'tempat' => $data['tempat'] ?? '',
                'paragraph2' => $data['paragraph2'] ?? '',
                'success' => true,
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Gagal generate konten: ' . $e->getMessage(),
            ];
        }
    }
}
