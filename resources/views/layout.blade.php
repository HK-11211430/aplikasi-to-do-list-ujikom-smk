<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi To-Do List</title>
    <!-- Memuat Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="container mx-auto mt-10 p-4 max-w-4xl">
        
        <h1 class="text-3xl font-bold text-center text-gray-700 mb-8">Aplikasi To-Do List</h1>

        <!-- Area untuk menampilkan pesan sukses -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Konten utama dari setiap halaman akan dimuat di sini -->
        <main class="bg-white p-6 md:p-8 rounded-2xl shadow-lg">
            @yield('content')
        </main>

        <footer class="text-center text-gray-500 mt-8 text-sm">
            Pemograman Web - Aplikasi To-Do List SMKAKNB<br>
            &copy; {{ date('Y') }} - Hak Cipta Dilindungi
        </footer>
    </div>
</body>
</html>
