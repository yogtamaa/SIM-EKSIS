<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        abort_if($request->user()->isSekretaris(), 403);

        $notifikasi = $request->user()
            ->notifikasi()
            ->latest('created_at')
            ->paginate(15);

        return view('notifikasi.index', compact('notifikasi'));
    }

    public function markAsRead(Request $request, int $notifikasi): RedirectResponse
    {
        abort_if($request->user()->isSekretaris(), 403);

        $request->user()
            ->notifikasi()
            ->whereKey($notifikasi)
            ->update(['dibaca' => true]);

        return back();
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        abort_if($request->user()->isSekretaris(), 403);

        $request->user()
            ->notifikasi()
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
