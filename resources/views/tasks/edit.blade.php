@extends('layout')

@section('content')

<h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Tugas</h2>

<!-- Menampilkan error validasi -->
@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
        <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
        <ul class="mt-2 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="space-y-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Tugas</label>
            <input type="text" name="name" id="name" value="{{ old('name', $task->name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div>
            <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
            <select name="priority" id="priority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="rendah" {{ old('priority', $task->priority) == 'rendah' ? 'selected' : '' }}>Rendah</option>
                <option value="sedang" {{ old('priority', $task->priority) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="tinggi" {{ old('priority', $task->priority) == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
            </select>
        </div>
        <div>
            <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Jatuh Tempo (Opsional)</label>
            <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>
    </div>

    <div class="mt-8 flex justify-end space-x-4">
        <a href="{{ route('tasks.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-300">Batal</a>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">Update Tugas</button>
    </div>
</form>

@endsection
