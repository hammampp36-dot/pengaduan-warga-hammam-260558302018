<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLaporanController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_laporan' => Laporan::count(),
            'pending' => Laporan::where('status', 'pending')->count(),
            'proses' => Laporan::where('status', 'proses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
            'total_warga' => User::where('role', 'warga')->count(),
        ];

        // Laporan pending yang membutuhkan tindak lanjut segera
        $pendingLaporans = Laporan::with('pelapor')
            ->where('status', 'pending')
            ->oldest()
            ->take(5)
            ->get();

        // Laporan terbaru masuk
        $recentLaporans = Laporan::with('pelapor')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingLaporans', 'recentLaporans'));
    }

    public function index(Request $request): View
    {
        $query = Laporan::with('pelapor')->latest();

        if ($request->filled('status') && in_array($request->status, ['pending', 'proses', 'selesai'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = '%'.$request->q.'%';
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', $keyword)
                    ->orWhere('deskripsi', 'like', $keyword)
                    ->orWhereHas('pelapor', function ($sub) use ($keyword) {
                        $sub->where('name', 'like', $keyword)
                            ->orWhere('email', 'like', $keyword)
                            ->orWhere('no_whatsapp', 'like', $keyword)
                            ->orWhere('alamat', 'like', $keyword);
                    });
            });
        }

        $laporans = $query->paginate(12)->withQueryString();

        $stats = [
            'all' => Laporan::count(),
            'pending' => Laporan::where('status', 'pending')->count(),
            'proses' => Laporan::where('status', 'proses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
        ];

        return view('admin.laporan.index', compact('laporans', 'stats'));
    }

    public function show(Laporan $laporan): View
    {
        $laporan->load('pelapor');

        return view('admin.laporan.show', compact('laporan'));
    }

    public function update(Request $request, Laporan $laporan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,proses,selesai'],
            'tanggapan' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status laporan wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'tanggapan.max' => 'Tanggapan maksimal 2000 karakter.',
        ]);

        $updates = [
            'status' => $validated['status'],
        ];

        if (array_key_exists('tanggapan', $validated)) {
            $updates['tanggapan'] = $validated['tanggapan'];
            if (! empty($validated['tanggapan'])) {
                $updates['tanggapan_at'] = now();
            }
        }

        $laporan->update($updates);

        return redirect()->route('admin.laporan.show', $laporan)
            ->with('success', 'Status pengaduan dan catatan tindak lanjut berhasil diperbarui.');
    }
}
