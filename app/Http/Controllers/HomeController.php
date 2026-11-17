<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Laporan::count(),
            'pending' => Laporan::where('status', 'pending')->count(),
            'proses' => Laporan::where('status', 'proses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
        ];

        // Pengaduan publik terbaru (menampilkan judul, tanggal, status, tanggapan singkat)
        $publicLaporans = Laporan::with('pelapor')
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('stats', 'publicLaporans'));
    }
}
