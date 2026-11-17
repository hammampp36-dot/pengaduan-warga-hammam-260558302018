<?php

namespace App\Models;

use Database\Factories\LaporanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    /** @use HasFactory<LaporanFactory> */
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Menunggu',
        'proses' => 'Diproses',
        'selesai' => 'Selesai',
    ];

    /**
     * Backward-compatibility alias for typo STATUES.
     */
    public const STATUES = [
        'pending' => 'Menunggu',
        'proses' => 'Diproses',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'pelapor_id',
        'judul',
        'deskripsi',
        'tanggal',
        'foto',
        'status',
        'tanggapan',
        'tanggapan_at',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggapan_at' => 'datetime',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function statusDescription(): string
    {
        return match ($this->status) {
            'proses' => 'Pengaduan sedang di tindaklanjuti',
            'selesai' => 'Pengaduan telah selesai ditangani',
            default => 'Pengaduan menunggu peninjauan admin',
        };
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800',
            'proses' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800',
            'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}
