<?php

namespace App\Http\Controllers;

use App\Models\AlatMotor;
use App\Models\Kategori;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatMotorController extends Controller
{
    public function index()
    {
        $alatMotors = AlatMotor::with('kategori')->latest()->paginate(10);
        return view('admin.alat-motors.index', compact('alatMotors'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alat-motors.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:alat_motors',
            'kategori_id' => 'required|exists:kategoris,id',
            'description' => 'nullable|string|max:500',
            'stock' => 'required|integer|min:1',
            'daily_rate' => 'required|numeric|min:0',
            'late_fee_per_day' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:available,maintenance,unavailable',
        ]);

        $validated['available'] = $validated['stock'];

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('alat-motors', 'public');
            $validated['image'] = $imagePath;
        }

        $alatMotor = AlatMotor::create($validated);

        ActivityLog::log(auth()->id(), 'create', 'alat_motor', "Created tool: {$alatMotor->name}");

        return redirect()->route('admin.alat-motors.index')
            ->with('success', 'Tool created successfully.');
    }

    public function show(AlatMotor $alatMotor)
    {
        $alatMotor->load(['kategori', 'peminjamen' => function($query) {
            $query->latest()->take(5);
        }]);
        return view('admin.alat-motors.show', compact('alatMotor'));
    }

    public function edit(AlatMotor $alatMotor)
    {
        $kategoris = Kategori::all();
        return view('admin.alat-motors.edit', compact('alatMotor', 'kategoris'));
    }

    public function update(Request $request, AlatMotor $alatMotor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:alat_motors,code,' . $alatMotor->id,
            'kategori_id' => 'required|exists:kategoris,id',
            'description' => 'nullable|string|max:500',
            'stock' => 'required|integer|min:1',
            'daily_rate' => 'required|numeric|min:0',
            'late_fee_per_day' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:available,maintenance,unavailable',
        ]);

        $currentAvailable = $alatMotor->available;
        $newStock = $validated['stock'];
        
        if ($newStock > $alatMotor->stock) {
            $validated['available'] = $currentAvailable + ($newStock - $alatMotor->stock);
        } elseif ($newStock < $alatMotor->stock) {
            $maxReduction = $alatMotor->stock - $currentAvailable;
            $reduction = min($maxReduction, $alatMotor->stock - $newStock);
            $validated['available'] = $currentAvailable - $reduction;
        }

        if ($request->hasFile('image')) {
            if ($alatMotor->image) {
                Storage::disk('public')->delete($alatMotor->image);
            }
            $imagePath = $request->file('image')->store('alat-motors', 'public');
            $validated['image'] = $imagePath;
        }

        $alatMotor->update($validated);

        ActivityLog::log(auth()->id(), 'update', 'alat_motor', "Updated tool: {$alatMotor->name}");

        return redirect()->route('admin.alat-motors.index')
            ->with('success', 'Tool updated successfully.');
    }

    public function destroy(AlatMotor $alatMotor)
    {
        if ($alatMotor->peminjamen()->where('status', '!=', 'returned')->count() > 0) {
            return redirect()->route('admin.alat-motors.index')
                ->with('error', 'Cannot delete tool with active borrowings.');
        }

        if ($alatMotor->image) {
            Storage::disk('public')->delete($alatMotor->image);
        }

        $alatMotorName = $alatMotor->name;
        $alatMotor->delete();

        ActivityLog::log(auth()->id(), 'delete', 'alat_motor', "Deleted tool: {$alatMotorName}");

        return redirect()->route('admin.alat-motors.index')
            ->with('success', 'Tool deleted successfully.');
    }
}
