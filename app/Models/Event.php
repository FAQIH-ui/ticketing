<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Event extends Model
{
    use HasFactory;

    /**
     * 2.1.1: Fillable Fields
     */
    protected $fillable = [
    'user_id',
    'kategori_id',
    'judul',
    'deskripsi',
    'lokasi',
    'gambar',
    'tanggal_waktu',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    /**
     * 2.1.2: Relationships
     */

    // Event hasMany Tiket
    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    // Event belongsTo Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Event belongsTo User (pembuat/pemilik event)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Event hasMany Order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * 2.1.3: Status Accessor
     *
     * - Upcoming  : tanggal_waktu > now()
     * - Ongoing   : sedang berlangsung (dianggap dalam rentang 3 jam sejak mulai)
     * - Completed : sudah lewat dari 3 jam
     */
    public function getStatusAttribute()
    {
        $now = Carbon::now();
        $eventTime = $this->tanggal_waktu;

        if (!$eventTime) {
            return 'Unknown';
        }

        if ($eventTime->greaterThan($now)) {
            return 'Upcoming';
        }

        // Ongoing: sudah mulai, tapi belum lewat 3 jam dari waktu mulai
        $eventEndWindow = $eventTime->copy()->addHours(3);

        if ($now->between($eventTime, $eventEndWindow)) {
            return 'Ongoing';
        }

        return 'Completed';
    }

    /**
     * 2.1.4: Helper Methods
     */
    public function hasSales(): bool
    {
        return $this->orders()->exists();
    }

    /**
     * 2.1.5: Query Scopes
     */

    // Event yang akan datang
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_waktu', '>', Carbon::now());
    }

    // Event yang sedang berlangsung (dalam window 3 jam sejak mulai)
    public function scopeOngoing($query)
    {
        $now = Carbon::now();

        return $query->where('tanggal_waktu', '<=', $now)
                     ->where('tanggal_waktu', '>=', $now->copy()->subHours(3));
    }

    // Event yang sudah selesai
    public function scopeCompleted($query)
    {
        return $query->where('tanggal_waktu', '<', Carbon::now()->subHours(3));
    }

    /**
     * 2.1.6: Image URL Accessor
     *
     * Prioritas:
     * 1. Jika 'gambar' adalah URL valid -> pakai langsung
     * 2. Jika file ada di storage -> pakai storage URL
     * 3. Fallback -> default image 'konser.jpg' (storage/app/public/konser.jpg)
     */
    public function getImageUrlAttribute()
    {
        $gambar = $this->gambar;

        // 1. Cek apakah valid URL (link eksternal http/https)
        if ($gambar && filter_var($gambar, FILTER_VALIDATE_URL)) {
            return $gambar;
        }

        // 2. Cek apakah file ada di storage (disk 'public')
        if ($gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($gambar)) {
            return \Illuminate\Support\Facades\Storage::url($gambar);
        }

        // 3. Fallback ke gambar default di storage/app/public/konser.jpg
        return \Illuminate\Support\Facades\Storage::url('konser.jpg');
    }
}