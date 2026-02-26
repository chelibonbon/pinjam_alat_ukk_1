<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('alatMotors')->latest()->paginate(10);
        return view('admin.kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategoris.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'code' => 'required|string|max:50|unique:kategoris',
        ]);

        $kategori = Kategori::create($validated);

        ActivityLog::log(auth()->id(), 'create', 'kategori', "Created category: {$kategori->name}");

        return redirect()->route('admin.kategoris.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Kategori $kategori)
    {
        $kategori->load('alatMotors');
        return view('admin.kategoris.show', compact('kategori'));
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'code' => 'required|string|max:50|unique:kategoris,code,' . $kategori->id,
        ]);

        $kategori->update($validated);

        ActivityLog::log(auth()->id(), 'update', 'kategori', "Updated category: {$kategori->name}");

        return redirect()->route('admin.kategoris.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->alatMotors()->count() > 0) {
            return redirect()->route('admin.kategoris.index')
                ->with('error', 'Cannot delete category with associated tools.');
        }

        $kategoriName = $kategori->name;
        $kategori->delete();

        ActivityLog::log(auth()->id(), 'delete', 'kategori', "Deleted category: {$kategoriName}");

        return redirect()->route('admin.kategoris.index')
            ->with('success', 'Category deleted successfully.');
    }
}
