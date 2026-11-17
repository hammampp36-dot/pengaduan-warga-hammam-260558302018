<?php

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('halaman utama publik dapat diakses dengan menampilkan statistik', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('AduWarga');
    $response->assertSee('Total Laporan Masuk');
});

test('tamu dapat melihat halaman login dan register', function () {
    $this->get('/login')->assertStatus(200)->assertSee('Masuk ke AduWarga');
    $this->get('/register')->assertStatus(200)->assertSee('Registrasi Akun Warga');
});

test('warga dapat melakukan registrasi akun baru', function () {
    $response = $this->post('/register', [
        'name' => 'Warga Baru',
        'email' => 'wargabaru@example.com',
        'no_whatsapp' => '081299998888',
        'alamat' => 'Jl. Mawar Indah No. 5 RT 01 RW 02',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('warga.dashboard'));
    $this->assertAuthenticated();

    $this->assertDatabaseHas('users', [
        'email' => 'wargabaru@example.com',
        'role' => 'warga',
    ]);
});

test('warga dapat membuat pengaduan baru dengan melampirkan foto', function () {
    Storage::fake('public');

    $warga = User::factory()->create([
        'role' => 'warga',
    ]);

    $foto = UploadedFile::fake()->image('bukti.jpg', 600, 400);

    $response = $this->actingAs($warga)->post('/warga/laporan', [
        'judul' => 'Jalan Rusak Berlubang Parah',
        'tanggal' => now()->format('Y-m-d'),
        'deskripsi' => 'Terdapat lubang sedalam 20cm yang sangat membahayakan pengendara motor di depan pos ronda.',
        'foto' => $foto,
    ]);

    $laporan = Laporan::first();

    $response->assertRedirect(route('warga.laporan.show', $laporan));

    $this->assertDatabaseHas('laporans', [
        'pelapor_id' => $warga->id,
        'judul' => 'Jalan Rusak Berlubang Parah',
        'status' => 'pending',
    ]);

    Storage::disk('public')->assertExists($laporan->foto);
});

test('warga tidak dapat mengakses area dashboard admin', function () {
    $warga = User::factory()->create(['role' => 'warga']);

    $response = $this->actingAs($warga)->get('/admin/dashboard');

    $response->assertStatus(403);
});

test('atasan atau admin dapat meninjau dan memperbarui status serta memberikan tanggapan', function () {
    $admin = User::factory()->admin()->create();
    $warga = User::factory()->create(['role' => 'warga']);

    $laporan = Laporan::factory()->pending()->create([
        'pelapor_id' => $warga->id,
        'judul' => 'Lampu PJU Padam',
    ]);

    // Admin akses halaman show
    $this->actingAs($admin)
        ->get("/admin/laporan/{$laporan->id}")
        ->assertStatus(200)
        ->assertSee('Lampu PJU Padam')
        ->assertSee('Instruksi & Tindak Lanjut Atasan', false);

    // Admin update status dan beri tanggapan
    $response = $this->actingAs($admin)->patch("/admin/laporan/{$laporan->id}", [
        'status' => 'proses',
        'tanggapan' => 'Petugas teknis PLN/Dinas telah diberangkatkan menuju lokasi.',
    ]);

    $response->assertRedirect(route('admin.laporan.show', $laporan));

    $this->assertDatabaseHas('laporans', [
        'id' => $laporan->id,
        'status' => 'proses',
        'tanggapan' => 'Petugas teknis PLN/Dinas telah diberangkatkan menuju lokasi.',
    ]);
});
