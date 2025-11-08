<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenAIService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
        $this->baseUrl = 'https://api.openai.com/v1';
    }

    public function generateResponse($message)
    {
        $companyInfo = $this->getCompanyContext();
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/chat/completions', [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "Anda adalah asisten AI untuk PT Lematang Coal Lestari. Jawablah pertanyaan dalam bahasa Indonesia dengan ramah dan profesional. Informasi perusahaan: " . $companyInfo
                ],
                [
                    'role' => 'user',
                    'content' => $message
                ]
            ],
            'max_tokens' => 300,
            'temperature' => 0.7,
        ]);

        if ($response->successful()) {
                $data = $response->json();
                return $data['choices'][0]['message']['content'];
            } else {
                // debug error
                throw new \Exception('Error AI: ' . $response->body());
            }
    }

    private function getCompanyContext()
    {
        return "PT Lematang Coal Lestari adalah perusahaan pertambangan batu bara yang berkomitmen pada praktik penambangan berkelanjutan. 
                Perusahaan ini berlokasi di Sumatera Selatan, Indonesia. 
                Visi: Menjadi perusahaan pertambangan terdepan yang berkelanjutan dan bertanggung jawab.
                Misi: Mengekstraksi sumber daya alam dengan teknologi ramah lingkungan dan memberikan nilai terbaik bagi stakeholder.";
    }
}