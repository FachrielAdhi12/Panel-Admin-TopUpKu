<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TOPUPKU</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="flex min-h-screen">
        
        <aside class="w-64 bg-slate-900 text-white p-5 flex flex-col justify-between flex-shrink-0 shadow-xl">
            <div class="space-y-6">
                <div class="px-2 py-1">
                    <h2 class="text-xl font-bold tracking-wider text-blue-400 uppercase">TOPUPKU PANEL</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Sistem Kendali Admin</p>
                </div>
                
                <hr class="border-slate-800">

                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-3 px-2">Menu Utama</p>
                    <nav class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold bg-blue-600 text-white shadow-md shadow-blue-900/30 transition">
                            <span>📊</span> Dashboard Utama
                        </a>

                        <a href="{{ route('admin.users.index') }}" 
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <span>👤</span> Firebase Auth Users
                        </a>

                        <a href="{{ route('admin.firestore.index') }}" 
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <span>🗄️</span> Firestore Database
                        </a>
                        <a href="{{ route('admin.appcheck.index') }}" 
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <span>🛡️</span> Firebase App Check
                        </a>
                    </nav>
                </div>
            </div>

            <div class="bg-slate-950 p-4 rounded-xl border border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-xs text-slate-300 font-medium tracking-wide">Firebase Connected</span>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-y-auto">
            
            <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center sticky top-0 z-40 shadow-xs">
                <div>
                    <h2 class="text-sm font-medium text-gray-500">Selamat Datang Kembali,</h2>
                    <p class="text-base font-bold text-gray-800">Administrator Project</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-xs bg-blue-50 text-blue-700 px-3 py-1 rounded-full font-medium">Server Lokal (Active)</span>
                </div>
            </header>

            <main class="p-8 max-w-5xl w-full mx-auto flex-1">
                
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Pusat Kendali Aplikasi Android 👋</h1>
                    <p class="text-sm text-gray-500">Gunakan bilah menu di sebelah kiri untuk berpindah modul manajemen otentikasi user atau memantau koleksi transaksi dan produk secara langsung.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="text-3xl bg-blue-50 w-12 h-12 flex items-center justify-center rounded-xl mb-4">👤</div>
                            <h3 class="text-lg font-bold text-gray-900">Firebase Auth Users</h3>
                            <p class="text-xs text-gray-500 mt-1 mb-6 leading-relaxed">Melihat daftar seluruh akun pengguna Android yang terdaftar via Firebase Auth. Pantau data login email, nomor ponsel, dan hak akses.</p>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="w-full text-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl transition">
                            Buka Manajemen Users &rarr;
                        </a>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs hover:border-slate-400 hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="text-3xl bg-slate-100 w-12 h-12 flex items-center justify-center rounded-xl mb-4">🗄️</div>
                            <h3 class="text-lg font-bold text-gray-900">Firestore Database</h3>
                            <p class="text-xs text-gray-500 mt-1 mb-6 leading-relaxed">Mengakses data koleksi NoSQL cloud. Beralih cepat menggunakan tab terintegrasi untuk melihat riwayat data transaksi (`transactions`) dan katalog produk (`products`).</p>
                        </div>
                        <a href="{{ route('admin.firestore.index') }}" class="w-full text-center bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold py-2.5 rounded-xl transition">
                            Buka Cloud Firestore &rarr;
                        </a>
                    </div>

                </div>

            </main>
        </div>

    </div>

</body>
</html>