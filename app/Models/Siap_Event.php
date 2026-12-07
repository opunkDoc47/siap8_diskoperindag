<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siap_Event extends Model
{
    protected $connection = 'mysql';
    protected $table = 'events';
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'location',
        'start_date',
        'end_date',
        'tenant_quota',
        'tenant_registered',
        'status',
        'visitor_count',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Format the date range like "12 Okt - 15 Okt 2024".
     */
    public function getDateRangeAttribute(): string
    {
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $start = $this->start_date;
        $end = $this->end_date;

        $startStr = $start->format('d') . ' ' . $months[(int) $start->format('n')];
        $endStr = $end->format('d') . ' ' . $months[(int) $end->format('n')] . ' ' . $end->format('Y');

        return "{$startStr} - {$endStr}";
    }

    /**
     * Badge styling classes based on status.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'Pendaftaran Dibuka' => [
                'classes' => 'bg-secondary-fixed/20 text-on-secondary-container border-secondary-fixed-dim/30',
                'dot' => 'bg-secondary',
                'icon' => null,
            ],
            'Berjalan' => [
                'classes' => 'bg-primary/10 text-primary border-primary/20',
                'dot' => 'bg-primary animate-pulse',
                'icon' => null,
            ],
            'Selesai' => [
                'classes' => 'bg-surface-container-high text-on-surface-variant border-outline-variant/50',
                'dot' => null,
                'icon' => 'check_circle',
            ],
            default => [
                'classes' => 'bg-error-container text-on-error-container border-error/20',
                'dot' => 'bg-error',
                'icon' => null,
            ],
        };
    }

    public function getIsOpenAttribute(): bool
    {
        if ($this->status !== 'Pendaftaran Dibuka') {
            return false;
        }

        $now = now()->startOfDay();
        $targetDate = $this->end_date ? $this->end_date->startOfDay() : $this->start_date->startOfDay();

        return $targetDate->gte($now);
    }

    /**
     * Scope untuk pencarian berdasarkan nama atau lokasi.
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * Scope untuk filter berdasarkan kategori.
     */
    public function scopeCategory($query, $category)
    {
        if (! $category || $category === 'Semua Kategori') {
            return $query;
        }

        return $query->where('category', $category);
    }

    public function umkms()
    {
        return $this->belongsToMany(Siap_Umkm::class, 'event_umkm', 'event_id', 'umkm_id')
            ->withPivot('id', 'status', 'catatan')
            ->withTimestamps();
    }
}
