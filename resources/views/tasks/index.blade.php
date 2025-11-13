@extends('layout')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-semibold text-gray-800">Daftar Tugas</h2>
    <a href="{{ route('tasks.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
        + Tambah Tugas Baru
    </a>
</div>

<div class="space-y-4">
    @forelse ($tasks as $task)
        <div class="flex items-center p-4 rounded-lg shadow-sm transition-all
            {{ $task->is_completed ? 'bg-green-50 text-gray-500' : 'bg-white border' }}">
            
            <div class="flex-grow">
                <p class="font-semibold text-lg {{ $task->is_completed ? 'line-through' : '' }}">
                    {{ $task->name }}
                </p>
                <div class="flex items-center space-x-4 text-sm mt-1">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                        @if($task->priority == 'tinggi') bg-red-100 text-red-800
                        @elseif($task->priority == 'sedang') bg-yellow-100 text-yellow-800
                        @else bg-blue-100 text-blue-800 @endif">
                        Prioritas: {{ ucfirst($task->priority) }}
                    </span>
                    @if($task->due_date)
                    <span class="text-gray-500">
                        Jatuh Tempo: {{ $task->due_date->format('d M Y') }}
                    </span>
                    @endif
                </div>
            </div>

            <div class="flex items-center space-x-2">
                @if (!$task->is_completed)
                    <form action="{{ route('tasks.complete', $task->id) }}" method="POST" class="m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-green-500 hover:text-green-700 font-semibold py-1 px-3 rounded-lg" title="Tandai Selesai">
                            Selesai
                        </button>
                    </form>
                    <a href="{{ route('tasks.edit', $task->id) }}" class="text-yellow-500 hover:text-yellow-700 font-semibold py-1 px-3 rounded-lg" title="Edit Tugas">Edit</a>
                @endif
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="m-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold py-1 px-3 rounded-lg" title="Hapus Tugas">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center py-10 px-6 bg-gray-50 rounded-lg">
            <h3 class="text-xl font-medium text-gray-700">Tidak Ada Tugas!</h3>
            <p class="text-gray-500 mt-2">Sepertinya Anda belum memiliki tugas apapun. Silakan tambahkan tugas baru.</p>
        </div>
    @endforelse
</div>
@endsection

