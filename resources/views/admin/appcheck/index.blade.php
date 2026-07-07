<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Check Protection - TOPUPKU</title>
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
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <span>📊</span> Dashboard Utama
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <span>👤</span> Firebase Auth Users
                        </a>
                        <a href="{{ route('admin.firestore.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <span>🗄️</span> Firestore Database
                        </a>
                        <a href="{{ route('admin.appcheck.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold bg-blue-600 text-white shadow-md shadow-blue-900/30 transition">
                            <span>🛡️</span> Firebase App Check
                        </a>
                    </nav>
                </div>
            </div>
            <div class="bg-slate-950 p-4 rounded-xl border border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-xs text-slate-300 font-medium">Firebase Connected</span>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center sticky top-0 z-40">
                <div>
                    <h2 class="text-sm font-medium text-gray-500">Keamanan Aplikasi,</h2>
                    <p class="text-base font-bold text-gray-800">Firebase App Check Monitor</p>
                </div>
            </header>

            <main class="p-8 max-w-5xl w-full mx-auto flex-1">
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-xs mb-6">
                    <h1 class="text-xl font-bold text-gray-900 mb-1">Status Proteksi API & Database</h1>
                    <p class="text-sm text-gray-500">App Check memastikan hanya aplikasi Android resmi Anda (yang tervalidasi Play Integrity) yang bisa mengakses resource Firestore.</p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden p-6 space-y-4">
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Konfigurasi Saat Ini</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <span class="block text-xs text-gray-400">Attestation Provider</span>
                            <span class="text-sm font-bold text-gray-800">{{ $appCheckStatus['provider'] }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <span class="block text-xs text-gray-400">Status App Check</span>
                            @if($appCheckStatus['is_enabled'])
                                <span class="text-xs bg-green-100 text-green-700 px-2.5 py-0.5 rounded-full font-semibold inline-block mt-1">ACTIVE</span>
                            @else
                                <span class="text-xs bg-gray-100 text-gray-700 px-2.5 py-0.5 rounded-full font-semibold inline-block mt-1">INACTIVE</span>
                            @endif
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <span class="block text-xs text-gray-400">Token Time-To-Live (TTL)</span>
                            <span class="text-sm font-mono font-bold text-gray-800">{{ $appCheckStatus['token_ttl'] }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <span class="block text-xs text-gray-400">Cloud Firestore Enforcement</span>
                            <span class="text-xs bg-red-100 text-red-700 px-2.5 py-0.5 rounded-full font-semibold inline-block mt-1">
                                {{ strtoupper($appCheckStatus['enforcement_firestore']) }}
                            </span>
                        </div>
                    </div>
                </div>
            </main>
        </div>

    </div>

</body>
</html>