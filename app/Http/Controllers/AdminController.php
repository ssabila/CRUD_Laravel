<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataDiseminasi;
use Inertia\Inertia; // <-- WAJIB: Import Inertia

class AdminController extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        $allData = DataDiseminasi::latest()->get();
        return Inertia::render('Admin/Dashboard', [
            'dataList' => $allData
        ]);
    }

    // Menampilkan halaman form.
    public function create()
    {
        // Me-render komponen form, tanpa mengirim data
        return Inertia::render('Admin/DataForm');
    }

    /**
     * 3. CREATE (Step 2): Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'deskripsi' => 'nullable|string',
            'nilai' => 'required|numeric',
        ]);
        DataDiseminasi::create($validated);
        return redirect()->route('admin.dashboard')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * 4. UPDATE (Step 1): Menampilkan form edit.
     */
    public function edit($id)
    {
        $data = DataDiseminasi::findOrFail($id);
        // Me-render komponen form YANG SAMA, tapi mengirim data lama
        return Inertia::render('Admin/DataForm', [
            'dataEdit' => $data
        ]);
    }

    /**
     * 5. UPDATE (Step 2): Menyimpan perubahan.
     */
    public function update(Request $request, $id)
    {
        $data = DataDiseminasi::findOrFail($id);
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'deskripsi' => 'nullable|string',
            'nilai' => 'required|numeric',
        ]);
        $data->update($validated);
        return redirect()->route('admin.dashboard')
            ->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * 6. DELETE: Menghapus data.
     */
    public function destroy($id)
    {
        $data = DataDiseminasi::findOrFail($id);
        $data->delete();
        return redirect()->route('admin.dashboard')
            ->with('success', 'Data berhasil dihapus!');
    }
}
