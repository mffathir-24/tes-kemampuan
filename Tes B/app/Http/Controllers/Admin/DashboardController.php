<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\News;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'galleries' => Gallery::count(),
            'messages' => Message::count(),
            'unread_messages' => Message::where('is_read', false)->count(),
            'news' => News::count(),
            'products' => Product::count(),
        ];

        $recentMessages = Message::latest()->take(5)->get();
        $recentNews = News::latest()->take(3)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'recentNews'));
    }
}