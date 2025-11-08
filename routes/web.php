<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// 1. READ: Menampilkan semua data
Route::get('/admin/dashboard', [AdminController::class, 'index'])
     ->name('admin.dashboard');

// 2. CREATE (Step 1): Menampilkan form tambah data
Route::get('/admin/data/create', [AdminController::class, 'create'])
     ->name('admin.data.create');

// 3. CREATE (Step 2): Menyimpan data baru dari form
Route::post('/admin/data/store', [AdminController::class, 'store'])
     ->name('admin.data.store');

// 4. UPDATE (Step 1): Menampilkan form untuk edit data
Route::get('/admin/data/{id}/edit', [AdminController::class, 'edit'])
     ->name('admin.data.edit');

// 5. UPDATE (Step 2): Menyimpan perubahan dari form edit
Route::put('/admin/data/{id}/update', [AdminController::class, 'update'])
     ->name('admin.data.update');

// 6. DELETE: Menghapus data
Route::delete('/admin/data/{id}', [AdminController::class, 'destroy'])
     ->name('admin.data.destroy');
