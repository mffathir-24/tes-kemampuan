<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Services\OpenAIService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    protected $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000'
        ]);

        // Klasifikasi pesan menggunakan AI
        $category = $this->classifyMessage($request->message);

        Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'category' => $category
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }

    private function classifyMessage($message)
    {
        try {
            $prompt = "Klasifikasikan pesan berikut ke dalam kategori: keluhan, kerjasama, pertanyaan_umum, atau lainnya. 
                      Berikan hanya nama kategori tanpa penjelasan.
                      Pesan: " . $message;
                      
            $response = $this->openAIService->generateResponse($prompt);
            $category = strtolower(trim($response));
            
            $validCategories = ['keluhan', 'kerjasama', 'pertanyaan_umum', 'lainnya'];
            
            return in_array($category, $validCategories) ? $category : 'lainnya';
        } catch (\Exception $e) {
            return 'lainnya';
        }
    }
}