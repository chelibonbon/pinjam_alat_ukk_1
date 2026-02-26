<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalians = Pengembalian::with(['peminjaman.user', 'peminjaman.alatMotor', 'processedBy'])
            ->latest()
            ->paginate(10);
        
        return view('admin.pengembalians.index', compact('pengembalians'));
    }

    public function create()
    {
       $borrowedItems = Peminjaman::with(['user', 'alatMotor'])
        ->whereIn('status', ['borrowed', 'approved'])
        ->get();
        return view('admin.pengembalians.create', compact('borrowedItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id' => 'required|exists:peminjamen,id',
            'tanggal_pengembalian' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $peminjaman = Peminjaman::findOrFail($validated['peminjaman_id']);
        
        if ($peminjaman->status !== 'borrowed') {
            return back()->with('error', 'Item is not currently borrowed.');
        }

        // Calculate late days and fee
        $tanggalKembali = $peminjaman->tanggal_kembali;
        $tanggalPengembalian = \Carbon\Carbon::parse($validated['tanggal_pengembalian']);
        
        $lateDays = 0;
        $lateFee = 0;
        
        if ($tanggalPengembalian->gt($tanggalKembali)) {
            $lateDays = $tanggalKembali->diffInDays($tanggalPengembalian);
            $lateFee = $peminjaman->alatMotor->calculateLateFee($lateDays);
        }

        $totalPayment = $peminjaman->total_cost + $lateFee;

        // Create pengembalian record
        $pengembalian = Pengembalian::create([
            'peminjaman_id' => $validated['peminjaman_id'],
            'tanggal_pengembalian' => $validated['tanggal_pengembalian'],
            'late_days' => $lateDays,
            'late_fee' => $lateFee,
            'total_payment' => $totalPayment,
            'notes' => $validated['notes'],
            'processed_by' => auth()->id(),
        ]);

        // Update peminjaman status
        $peminjaman->update([
            'status' => 'returned',
            'tanggal_pengembalian' => $validated['tanggal_pengembalian'],
            'late_fee' => $lateFee,
            'total_payment' => $totalPayment,
        ]);

        // Update alat motor available stock
        $peminjaman->alatMotor->increment('available');

        ActivityLog::log(auth()->id(), 'return', 'pengembalian', "Processed return for {$peminjaman->code}");

        return redirect()->route('admin.pengembalians.index')
            ->with('success', 'Pengembalian berhasil diproses.');
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.user', 'peminjaman.alatMotor', 'processedBy']);
        return view('admin.pengembalians.show', compact('pengembalian'));
    }

    public function edit(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.user', 'peminjaman.alatMotor']);
        return view('admin.pengembalians.edit', compact('pengembalian'));
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $pengembalian->update([
            'notes' => $validated['notes'],
        ]);

        ActivityLog::log(auth()->id(), 'update', 'pengembalian', "Updated return for {$pengembalian->peminjaman->code}");

        return redirect()->route('admin.pengembalians.index')
            ->with('success', 'Data pengembalian berhasil diperbarui.');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        $peminjamanCode = $pengembalian->peminjaman->code;
        
        // Restore peminjaman status to borrowed
        $pengembalian->peminjaman->update([
            'status' => 'borrowed',
            'tanggal_pengembalian' => null,
            'late_fee' => 0,
            'total_payment' => $pengembalian->peminjaman->total_cost,
        ]);

        // Decrease available stock
        $pengembalian->peminjaman->alatMotor->decrement('available');

        $pengembalian->delete();

        ActivityLog::log(auth()->id(), 'delete', 'pengembalian', "Deleted return for {$peminjamanCode}");

        return redirect()->route('admin.pengembalians.index')
            ->with('success', 'Data pengembalian berhasil dihapus.');
    }

    // Methods for peminjam role
    public function userIndex()
    {
        $pengembalians = Pengembalian::with(['peminjaman.alatMotor', 'processedBy'])
            ->whereHas('peminjaman', function($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(10);
        
        return view('peminjam.pengembalians.index', compact('pengembalians'));
    }

    public function userReturnForm()
    {
        $borrowedItems = Peminjaman::with(['alatMotor'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['borrowed', 'approved'])
            ->get();
        
        return view('peminjam.pengembalians.create', compact('borrowedItems'));
    }

    public function userReturn(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id' => 'required|exists:peminjamen,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $peminjaman = Peminjaman::findOrFail($validated['peminjaman_id']);
        
        // Check if this belongs to current user
        if ($peminjaman->user_id !== auth()->id()) {
            return back()->with('error', 'Anda tidak berhak mengembalikan item ini.');
        }

        if ($peminjaman->status !== 'borrowed') {
            return back()->with('error', 'Item tidak dalam status dipinjam.');
        }

        $tanggalPengembalian = now();
        $tanggalKembali = $peminjaman->tanggal_kembali;
        
        $lateDays = 0;
        $lateFee = 0;
        
        if ($tanggalPengembalian->gt($tanggalKembali)) {
            $lateDays = $tanggalKembali->diffInDays($tanggalPengembalian);
            $lateFee = $peminjaman->alatMotor->calculateLateFee($lateDays);
        }

        $totalPayment = $peminjaman->total_cost + $lateFee;

        // Create pengembalian record (directly processed)
        $pengembalian = Pengembalian::create([
            'peminjaman_id' => $validated['peminjaman_id'],
            'tanggal_pengembalian' => $tanggalPengembalian,
            'late_days' => $lateDays,
            'late_fee' => $lateFee,
            'total_payment' => $totalPayment,
            'notes' => $validated['notes'],
            'processed_by' => auth()->id(), // Set as processed by the user who returned
        ]);

        // Update peminjaman status to returned
        $peminjaman->update([
            'status' => 'returned',
            'tanggal_pengembalian' => $tanggalPengembalian,
            'late_fee' => $lateFee,
            'total_payment' => $totalPayment,
        ]);

        // Update alat motor available stock
        $peminjaman->alatMotor->increment('available');

        ActivityLog::log(auth()->id(), 'return', 'pengembalian', "Processed return for {$peminjaman->code}");

        return redirect()->route('peminjam.pengembalians.index')
            ->with('success', 'Pengembalian berhasil diproses. Alat telah dikembalikan.');
    }

    public function process(Pengembalian $pengembalian)
    {
        if ($pengembalian->processed_by) {
            return back()->with('error', 'Pengembalian sudah diproses.');
        }

        // Update pengembalian as processed
        $pengembalian->update([
            'processed_by' => auth()->id(),
        ]);

        // Update peminjaman status to returned
        $pengembalian->peminjaman->update([
            'status' => 'returned',
            'tanggal_pengembalian' => $pengembalian->tanggal_pengembalian,
            'late_fee' => $pengembalian->late_fee,
            'total_payment' => $pengembalian->total_payment,
        ]);

        // Update alat motor available stock
        $pengembalian->peminjaman->alatMotor->increment('available');

        ActivityLog::log(auth()->id(), 'process_return', 'pengembalian', "Processed return for {$pengembalian->peminjaman->code}");

        return redirect()->route('petugas.pengembalians.index')
            ->with('success', 'Pengembalian berhasil diproses.');
    }

    public function userShow(Pengembalian $pengembalian)
    {
        // Check if this belongs to current user
        if ($pengembalian->peminjaman->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $pengembalian->load(['peminjaman.alatMotor', 'processedBy']);
        return view('peminjam.pengembalians.show', compact('pengembalian'));
    }
}
