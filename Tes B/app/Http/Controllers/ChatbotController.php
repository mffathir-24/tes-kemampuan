<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'message' => 'required|string|max:1000'
            ]);

            $userMessage = $request->input('message');

            // System prompt untuk konteks admin
            $systemPrompt = "Anda adalah asisten admin untuk sistem PT Lematang Coal. Berikan jawaban yang profesional, informatif, dan ramah dalam Bahasa Indonesia. Fokus pada bantuan administratif seperti manajemen produk, berita, user, dan statistik sistem.";

            $response = Http::timeout(30) // Timeout 30 detik
                ->withHeaders([
                    'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
                    'Content-Type'  => 'application/json',
                    'HTTP-Referer'  => env('APP_URL', 'http://localhost'),
                    'X-Title'       => env('APP_NAME', 'Laravel Chatbot'),
                ])
                ->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model'    => 'openrouter/andromeda-alpha',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt
                        ],
                        [
                            'role' => 'user',
                            'content' => $userMessage
                        ]
                    ],
                    'max_tokens' => 500, // Batasi panjang respons
                    'temperature' => 0.7
                ]);
            
            if ($response->failed()) {
                Log::error('OpenRouter API Error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'reply'   => 'Maaf, server sedang sibuk. Silakan coba lagi dalam beberapa saat.'
                ], 500);
            }

            $data = $response->json();
            $reply = $data['choices'][0]['message']['content'] ?? 'Maaf, tidak ada jawaban dari server.';

            // Bersihkan thinking tags dari DeepSeek R1
            $reply = preg_replace('/<think>[\s\S]*?<\/think>/i', '', $reply);
            $reply = trim($reply);

            return response()->json([
                'success' => true,
                'reply'   => $reply
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'reply'   => 'Pesan tidak valid. Silakan coba lagi.'
            ], 422);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Connection Error', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'reply'   => 'Koneksi ke server gagal. Periksa koneksi internet Anda.'
            ], 503);

        } catch (\Exception $e) {
            Log::error('Chatbot Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'reply'   => 'Terjadi kesalahan sistem. Silakan hubungi administrator.'
            ], 500);
        }
    }
}