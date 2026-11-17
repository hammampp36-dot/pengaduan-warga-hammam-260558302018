<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WargaLaporanController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $stats = [
            'total' => $user->laporans()->count(),
            'pending' => $user->laporans()->where('status', 'pending')->count(),
            'proses' => $user->laporans()->where('status', 'proses')->count(),
            'selesai' => $user->laporans()->where('status', 'selesai')->count(),
        ];

        $query = $user->laporans()->latest();

        if ($request->filled('status') && in_array($request->status, ['pending', 'proses', 'selesai'])) {
            $query->where('status', $request->status);
        }

        $laporans = $query->paginate(8)->withQueryString();

        return view('warga.dashboard', compact('stats', 'laporans'));
    }

    public function create(): View
    {
        return view('warga.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ], [
            'judul.required' => 'Judul pengaduan wajib diisi.',
            'tanggal.required' => 'Tanggal kejadian wajib diisi.',
            'deskripsi.required' => 'Deskripsi pengaduan wajib diisi secara jelas.',
            'deskripsi.min' => 'Deskripsi pengaduan minimal 10 karakter.',
            'foto.image' => 'File bukti harus berupa gambar.',
            'foto.mimes' => 'Format gambar yang diperbolehkan: jpeg, png, jpg, webp.',
            'foto.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        $laporan = Laporan::create([
            'pelapor_id' => Auth::id(),
            'judul' => $validated['judul'],
            'tanggal' => $validated['tanggal'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('warga.laporan.show', $laporan)
            ->with('success', 'Pengaduan berhasil diajukan! Laporan Anda telah masuk ke sistem antrean atasan/petugas.');
    }

    public function show(Laporan $laporan): View
    {
        // Pastikan hanya warga yang bersangkutan atau admin yang dapat melihat
        if ($laporan->pelapor_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki hak untuk melihat pengaduan ini.');
        }

        $laporan->load('pelapor');

        return view('warga.show', compact('laporan'));
    }

    public function destroy(Laporan $laporan): RedirectResponse
    {
        if ($laporan->pelapor_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if ($laporan->status !== 'pending') {
            return back()->with('error', 'Laporan yang sedang diproses atau sudah selesai tidak dapat dibatalkan.');
        }

        if ($laporan->foto && Storage::disk('public')->exists($laporan->foto)) {
            Storage::disk('public')->delete($laporan->foto);
        }

        $laporan->delete();

        return redirect()->route('warga.dashboard')
            ->with('success', 'Pengaduan Anda berhasil dibatalkan dan dihapus.');
    }
}
