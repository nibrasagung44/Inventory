<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\InventoryNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(): View
    {
        return view('chat.index', [
            'messages' => ChatMessage::latest()->limit(30)->get()->reverse(),
            'notifications' => InventoryNotification::latest()->limit(15)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sender' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:500'],
            'channel' => ['nullable', 'string', 'max:40'],
        ]);

        $data['channel'] = $data['channel'] ?: 'gudang';
        ChatMessage::create($data);

        return back()->with('status', 'Pesan terkirim.');
    }

    public function markRead(InventoryNotification $notification): RedirectResponse
    {
        $notification->update(['read_at' => now()]);

        return back();
    }
}
