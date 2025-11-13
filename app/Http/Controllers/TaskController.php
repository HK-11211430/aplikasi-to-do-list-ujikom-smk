<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

/**
 * TaskController mengelola operasi CRUD untuk tugas.
 * Ini termasuk menampilkan daftar tugas, membuat, mengedit, memperbarui,
 * menghapus, dan menandai tugas sebagai selesai.
 */
class TaskController extends Controller
{
    /**
     * Menampilkan daftar semua tugas.
     */
    public function index()
    {
        // Ambil semua tugas dari database, diurutkan dari yang terbaru.
        $tasks = Task::latest()->get();

        // Kirim data tugas ke view 'tasks.index'.
        return view('tasks.index', ['tasks' => $tasks]);
    }

    /**
     * Menampilkan form untuk membuat tugas baru.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Menyimpan tugas baru ke dalam database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form.
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'due_date' => 'nullable|date',
        ]);

        // Buat tugas baru menggunakan data yang sudah divalidasi.
        Task::create($validatedData);

        // Arahkan kembali ke halaman daftar tugas dengan pesan sukses.
        return redirect()->route('tasks.index')->with('success', 'Tugas baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit tugas.
     */
    public function edit(Task $task)
    {
        // Kirim data tugas yang akan diedit ke view 'tasks.edit'.
        return view('tasks.edit', ['task' => $task]);
    }

    /**
     * Memperbarui tugas yang ada di database.
     */
    public function update(Request $request, Task $task)
    {
        // Validasi input dari form.
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'due_date' => 'nullable|date',
        ]);

        // Update data tugas.
        $task->update($validatedData);

        // Arahkan kembali ke halaman daftar tugas dengan pesan sukses.
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Menghapus tugas dari database.
     */
    public function destroy(Task $task)
    {
        // Hapus tugas.
        $task->delete();

        // Arahkan kembali ke halaman daftar tugas dengan pesan sukses.
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus!');
    }

    /**
     * Menandai tugas sebagai selesai.
     */
    public function complete(Task $task)
    {
        // Update kolom 'is_completed' menjadi true.
        $task->update(['is_completed' => true]);

        // Arahkan kembali ke halaman sebelumnya dengan pesan sukses.
        return back()->with('success', 'Tugas ditandai sebagai selesai!');
    }
}
