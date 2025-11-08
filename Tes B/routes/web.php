<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ChatbotDataController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/detailnews/{id}', [HomeController::class, 'detailnews'])->name('detailnews');
Route::post('/chatbot', [ChatbotController::class, 'chat'])->name('chatbot.chat');
Route::post('/chat', [ChatbotController::class, 'chat'])->name('chat');

// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Galleries Resource
    Route::resource('galleries', GalleryController::class);
    
    // Messages Resource
    Route::resource('messages', MessageController::class);
    Route::patch('/messages/{message}/toggle-read', [MessageController::class, 'toggleRead'])->name('messages.toggle-read');
    
    // News Resource
    Route::resource('news', NewsController::class);
    
    // Products Resource
    Route::resource('products', ProductController::class);

    Route::get('/chatbotadmin', function(){
        return view('admin.chatbot.chatbot');
    })->name('chatbotdata.index');
});




