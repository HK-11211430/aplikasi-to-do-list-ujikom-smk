<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute web untuk aplikasi Anda. Rute-rute
| ini dimuat oleh RouteServiceProvider dan semuanya akan
| ditetapkan ke grup middleware "web".
|
*/

// Route untuk halaman utama, langsung arahkan ke daftar tugas.
Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// Route untuk menandai tugas sebagai selesai.
// Menggunakan method PATCH karena kita hanya mengubah sebagian data.
Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');

// Route Resource untuk Task.
// Ini secara otomatis akan membuat semua route yang dibutuhkan untuk CRUD:
// index, create, store, show, edit, update, destroy.
Route::resource('tasks', TaskController::class);

