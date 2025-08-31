<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('notifications.index', [
            'unread' => $user->unreadNotifications()->latest()->get(),
            'all'    => $user->notifications()->latest()->limit(50)->get(),
        ]);
    }

    public function markRead($id)
    {
        $n = auth()->user()->notifications()->where('id', $id)->firstOrFail();
        $n->markAsRead();
        return back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Toutes les notifications ont été lues.');
    }
}
