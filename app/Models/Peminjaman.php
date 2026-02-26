<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'alat_motor_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_pengembalian',
        'status',
        'total_cost',
        'late_fee',
        'total_payment',
        'notes',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_pengembalian' => 'date',
        'approved_at' => 'datetime',
        'total_cost' => 'decimal:2',
        'late_fee' => 'decimal:2',
        'total_payment' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alatMotor()
    {
        return $this->belongsTo(AlatMotor::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function calculateDays()
    {
        return $this->tanggal_pinjam->diffInDays($this->tanggal_kembali) + 1;
    }

    public function calculateLateDays()
    {
        if (!$this->tanggal_pengembalian) {
            return 0;
        }
        
        $lateDays = $this->tanggal_kembali->diffInDays($this->tanggal_pengembalian);
        return max(0, $lateDays);
    }

    public function calculateTotalPayment()
    {
        return $this->total_cost + $this->late_fee;
    }

    public function approve($approvedBy)
    {
        $this->status = 'approved';
        $this->approved_by = $approvedBy;
        $this->approved_at = now();
        $this->save();

        $this->alatMotor->decrement('available');
    }

    public function return()
    {
        $this->status = 'returned';
        $this->tanggal_pengembalian = now();
        
        $lateDays = $this->calculateLateDays();
        if ($lateDays > 0) {
            $this->late_fee = $this->alatMotor->calculateLateFee($lateDays);
        }
        
        $this->total_payment = $this->calculateTotalPayment();
        $this->save();

        $this->alatMotor->increment('available');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    public function reject()
    {
        $this->status = 'rejected';
        $this->save();
    }

    public function calculateDaysLate()
    {
        if ($this->tanggal_pengembalian) {
            return max(0, $this->tanggal_pengembalian->diffInDays($this->tanggal_kembali));
        }
        
        return max(0, now()->diffInDays($this->tanggal_kembali));
    }

    public function calculateLateFee()
    {
        $daysLate = $this->calculateDaysLate();
        return $daysLate * $this->alatMotor->late_fee_per_day;
    }
}
