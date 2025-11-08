<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\News;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(6)->get();
        $galleries = Gallery::latest()->take(8)->get();
        $news = News::latest()->take(3)->get();
        
        return view('home', compact('products', 'galleries', 'news'));
    }

    public function detailnews($id): View
    {
        $news = News::findOrFail($id);
        return view('detailberita', compact('news'));
    }
}