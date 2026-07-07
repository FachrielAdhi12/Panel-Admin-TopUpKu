<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Users - TOPUPKU</title>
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
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <span>📊</span> Dashboard Utama
                        </a>

                        <a href="{{ route('admin.users.index') }}" 
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold bg-blue-600 text-white shadow-md shadow-blue-900/30 transition">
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
            
            <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center sticky top-0 z-40">
                <div>
                    <h2 class="text-sm font-medium text-gray-500">Manajemen Pengguna Android,</h2>
                    <p class="text-base font-bold text-gray-800">Firebase Authentication Records</p>
                </div>
            </header>

            <main class="p-8 max-w-5xl w-full mx-auto flex-1">
                
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs mb-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">Daftar Pengguna Terdaftar</h1>
                        <p class="text-xs text-gray-500 mt-0.5">Menampilkan seluruh riwayat akun user aplikasi mobile yang masuk melalui modul otentikasi Firebase.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xs border border-gray-200 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">UID Pengguna</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email Akun</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 text-sm text-gray-700">
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-blue-600 font-bold">
                                        {{ $user->uid }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 font-medium">
                                        {{ $user->email ?? $user->phoneNumber ?? 'Tanpa Email / No.HP' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-xs font-medium">
                                        <button class="text-red-600 hover:bg-red-50 px-3 py-1.5 rounded-lg border border-red-200 transition">
                                            Ban / Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-16 text-center text-gray-400 text-xs">
                                        <div class="text-2xl mb-1">👥</div>
                                        Tidak ada akun pengguna yang terdaftar di Firebase Auth.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</body>
</html>