<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Peminjaman Ruang Rapat</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-inter">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col">
            <div class="p-6 text-2xl font-bold text-blue-400 border-b border-gray-700">
                App Peminjaman Ruang Rapat
            </div>

            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->is('dashboard') ? 'bg-gray-800' : '' }}">
                    <i class="fa-solid fa-house mr-2"></i> Dashboard
                </a>
                <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-list mr-2"></i> Transaksi
                </a>
                <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-door-open mr-2"></i> Ruangan
                </a>
                <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-user-tie mr-2"></i> Bagian RT Sekretariat
                </a>
                <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-800">
                    <i class="fa-solid fa-users mr-2"></i> Pegawai
                </a>
            </nav>

            <div class="p-4 text-center text-sm border-t border-gray-700">
                © 2025 . All Rights Reserved.
            </div>
        </aside>

        <!-- Konten -->
        <main class="flex-1 p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-700">Daftar Ruangan Rapat</h1>
                <div class="text-gray-500">Bagian RT ▾</div>
            </div>

            @yield('content')
        </main>
    </div>

    <script src="https://kit.fontawesome.com/a2e0e6b6b4.js" crossorigin="anonymous"></script>
</body>
</html>
