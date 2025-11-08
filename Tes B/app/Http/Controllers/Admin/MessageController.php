<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        $messages = Message::latest()->paginate(10);
        return view('admin.messages.index', compact('messages'));
    }

    public function show(Message $message): View
{
    // Mark as read when viewing
    if (!$message->is_read) {
        $message->update(['is_read' => true]);
    }
    
    // Get previous and next messages for navigation
    $previousMessage = Message::where('id', '<', $message->id)
        ->orderBy('id', 'desc')
        ->first();
        
    $nextMessage = Message::where('id', '>', $message->id)
        ->orderBy('id', 'asc')
        ->first();
    
    return view('admin.messages.show', compact('message', 'previousMessage', 'nextMessage'));
}

    public function toggleRead(Message $message): RedirectResponse
    {
        $message->update(['is_read' => !$message->is_read]);
        
        $status = $message->is_read ? 'read' : 'unread';
        return back()->with('success', "Message marked as {$status}.");
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();
        return redirect()->route('admin.messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}