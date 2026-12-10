<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Menampilkan notifikasi customer
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('shop.notifications.index', compact('notifications'));
    }

    // Menandai notifikasi sebagai sudah dibaca
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(404);
        }

        $notification->update([
            'is_read' => true,
        ]);

        return back()->with('success', 'Notifikasi berhasil dibaca.');
    }
}
