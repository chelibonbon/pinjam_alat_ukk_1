<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable = [
        'peminjaman_id',
        'tanggal_pengembalian',
        'late_days',
        'late_fee',
        'total_payment',
        'notes',
        'processed_by',
    ];

    protected $casts = [
        'tanggal_pengembalian' => 'date',
        'late_days' => 'integer',
        'late_fee' => 'decimal:2',
        'total_payment' => 'decimal:2',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function calculateTotalPayment()
    {
        return $this->peminjaman->total_cost + $this->late_fee;
    }

}
