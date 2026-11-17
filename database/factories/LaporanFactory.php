<?php

namespace Database\Factories;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Laporan>
 */
class LaporanFactory extends Factory
{
    protected $model = Laporan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judulContoh = [
            'Jalan Rusak dan Berlubang di RT 02 RW 04',
            'Lampu Penerangan Jalan Umum (PJU) Padam Berhari-hari',
            'Saluran Air Mampet Menyebabkan Genangan Banjir',
            'Tumpukan Sampah Liar Dekat Area Fasum Warga',
            'Pohon Rindang Rawan Tumbang ke Kabel Listrik',
            'Tutup Saluran Drainase Hilang Membahayakan Pengendara',
            'Kebocoran Pipa Saluran Air Bersih Warga',
            'Fasilitas Taman Bermain Anak Rusak',
        ];

        $status = fake()->randomElement(['pending', 'proses', 'selesai']);
        $tanggapan = null;
        $tanggapanAt = null;

        if ($status === 'proses') {
            $tanggapan = 'Laporan telah kami terima dan diteruskan kepada tim lapangan untuk proses pengecekan serta penanganan teknis.';
            $tanggapanAt = now()->subDays(rand(1, 3));
        } elseif ($status === 'selesai') {
            $tanggapan = 'Petugas dinas/lingkungan telah menyelesaikan perbaikan di lokasi pengaduan. Terima kasih atas kepedulian warga.';
            $tanggapanAt = now()->subHours(rand(1, 24));
        }

        return [
            'pelapor_id' => User::query()->where('role', 'warga')->inRandomOrder()->value('id') ?? User::factory(),
            'judul' => fake()->randomElement($judulContoh).' - '.fake()->streetName(),
            'deskripsi' => fake()->paragraph(3),
            'tanggal' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'foto' => null,
            'status' => $status,
            'tanggapan' => $tanggapan,
            'tanggapan_at' => $tanggapanAt,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => 'pending',
            'tanggapan' => null,
            'tanggapan_at' => null,
        ]);
    }

    public function proses(): static
    {
        return $this->state(fn () => [
            'status' => 'proses',
            'tanggapan' => 'Petugas sedang menindaklanjuti pengaduan ini di lapangan.',
            'tanggapan_at' => now(),
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => [
            'status' => 'selesai',
            'tanggapan' => 'Penanganan laporan telah selesai dilakukan oleh tim petugas.',
            'tanggapan_at' => now(),
        ]);
    }
}
