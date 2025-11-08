<?php

namespace Database\Seeders;

use App\Models\ChatbotData;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@lematangcoal.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Sample chatbot data
        $chatbotData = [
            [
                'question' => 'Apa itu PT Lematang Coal Lestari?',
                'answer' => 'PT Lematang Coal Lestari adalah perusahaan pertambangan batu bara yang berkomitmen pada praktik penambangan berkelanjutan di Sumatera Selatan, Indonesia.',
                'category' => 'company_info'
            ],
            [
                'question' => 'Dimana lokasi perusahaan?',
                'answer' => 'PT Lematang Coal Lestari berlokasi di Palembang, Sumatera Selatan, Indonesia.',
                'category' => 'location'
            ],
            [
                'question' => 'Bagaimana cara menghubungi perusahaan?',
                'answer' => 'Anda dapat menghubungi kami melalui form kontak di website ini atau datang langsung ke kantor kami di Palembang, Sumatera Selatan.',
                'category' => 'contact'
            ],
        ];

        foreach ($chatbotData as $data) {
            ChatbotData::create($data);
        }
    }
}