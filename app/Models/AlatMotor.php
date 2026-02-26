<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatMotor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'kategori_id',
        'description',
        'stock',
        'available',
        'daily_rate',
        'late_fee_per_day',
        'image',
        'status',
    ];

    protected $casts = [
        'daily_rate' => 'decimal:2',
        'late_fee_per_day' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function isAvailable()
    {
        return $this->status === 'available' && $this->available > 0;
    }

    public function calculateTotalCost($days)
    {
        return $this->daily_rate * $days;
    }

    public function calculateLateFee($days)
    {
        return $this->late_fee_per_day * $days;
    }
}
