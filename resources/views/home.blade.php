<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage Disposisi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow-md border-b border-gray-200">
        <div class="container mx-auto flex justify-between items-center px-6 py-3">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <img src="https://img.icons8.com/fluency/48/letter.png" alt="Logo" class="h-10 w-10">
                <span class="text-xl font-bold text-blue-700">Sistem Disposisi</span>
            </div>

            <!-- Menu -->
            <ul class="hidden md:flex space-x-6 text-gray-700 font-medium">
                <li><a href="#" class="hover:text-blue-600">Dashboard</a></li>
                <li><a href="#" class="hover:text-blue-600">Surat Masuk</a></li>
                <li><a href="#" class="hover:text-blue-600">Surat Keluar</a></li>
                <li><a href="#" class="hover:text-blue-600">Disposisi</a></li>
            </ul>

            <!-- Profile User -->
            <div class="flex items-center space-x-3">
                <span class="text-gray-600 font-medium">{{ Auth::user()->name ?? 'Guest' }}</span>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'G') }}&background=2563eb&color=fff&size=50" 
                     class="w-10 h-10 rounded-full shadow">
            </div>
        </div>
    </nav>

    <!-- Dashboard Section -->
    <div class="container mx-auto mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Statistik Box -->
        <div class="lg:col-span-2">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Surat Masuk -->
                <div class="bg-white shadow-md rounded-xl p-5 flex items-center space-x-4">
                    <img src="https://img.icons8.com/color/48/inbox.png" class="h-10 w-10" alt="Surat Masuk">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-600">Surat Masuk</h2>
                        <p class="text-2xl font-bold text-blue-600">{{ $totalSuratMasuk }}</p>
                    </div>
                </div>
                <!-- Surat Keluar -->
                <div class="bg-white shadow-md rounded-xl p-5 flex items-center space-x-4">
                    <img src="https://img.icons8.com/color/48/sent.png" class="h-10 w-10" alt="Surat Keluar">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-600">Surat Keluar</h2>
                        <p class="text-2xl font-bold text-green-600">{{ $totalSuratKeluar }}</p>
                    </div>
                </div>
                <!-- Disposisi -->
                <div class="bg-white shadow-md rounded-xl p-5 flex items-center space-x-4">
                    <img src="https://img.icons8.com/color/48/task.png" class="h-10 w-10" alt="Disposisi">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-600">Disposisi</h2>
                        <p class="text-2xl font-bold text-purple-600">{{ $totalDisposisi }}</p>
                    </div>
                </div>
            </div>

            <!-- Grafik -->
            <div class="bg-white shadow-md rounded-xl mt-6 p-5">
                <h2 class="text-lg font-semibold mb-3 text-gray-700">Statistik Surat</h2>
                <canvas id="suratChart" height="100"></canvas>
            </div>
        </div>

        <!-- Sidebar / Komponen Lain -->
        <div class="space-y-6">
            <!-- Quick Action -->
            <div class="bg-white shadow-md rounded-xl p-5">
                <h2 class="text-lg font-semibold mb-3 text-gray-700">Quick Action</h2>
                <div class="flex flex-col space-y-3">
                    <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 text-center">+ Buat Surat Masuk</a>
                    <a href="#" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 text-center">+ Buat Surat Keluar</a>
                    <a href="#" class="bg-purple-600 text-white px-4 py-2 rounded-lg shadow hover:bg-purple-700 text-center">+ Disposisi Baru</a>
                </div>
            </div>

            <!-- Info Panel -->
            <div class="bg-white shadow-md rounded-xl p-5">
                <h2 class="text-lg font-semibold mb-3 text-gray-700">Informasi</h2>
                <p class="text-sm text-gray-600">Last Login: {{ $lastLogin }}</p>
                <p class="text-sm text-gray-600 mt-1">Login sebagai: <b>{{ Auth::user()->name ?? 'Guest' }}</b></p>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('suratChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Surat Masuk', 'Surat Keluar', 'Disposisi'],
                datasets: [{
                    label: 'Jumlah Surat',
                    data: [{{ $totalSuratMasuk }}, {{ $totalSuratKeluar }}, {{ $totalDisposisi }}],
                    backgroundColor: ['#2563eb', '#16a34a', '#9333ea'],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { ticks: { stepSize: 20 } }
                }
            }
        });
    </script>
</body>
</html>
