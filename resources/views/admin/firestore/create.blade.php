<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Firestore - TOPUPKU PANEL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen bg-slate-50 font-sans antialiased text-gray-900">

    <aside class="w-72 bg-[#0B1320] text-white flex flex-col justify-between hidden md:flex flex-shrink-0">
        <div class="flex flex-col flex-1">
            <div class="p-6 pb-5 border-b border-gray-800">
                <h1 class="text-2xl font-bold text-blue-400 tracking-wide">TOPUPKU PANEL</h1>
                <p class="text-sm text-gray-400 mt-1">Sistem Kendali Admin</p>
            </div>
            <nav class="flex-1 px-4 py-6">
                <p class="text-xs font-semibold text-gray-500 mb-4 tracking-wider uppercase ml-2">Menu Utama</p>
                <ul class="space-y-1.5">
                    <li><a href="{{ url('/admin/dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->is('admin/dashboard*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"><span class="mr-3 text-lg">📊</span> Dashboard Utama</a></li>
                    <li><a href="{{ url('/admin/users') }}" class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->is('admin/users*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"><span class="mr-3 text-lg">👤</span> Firebase Auth Users</a></li>
                    <li><a href="{{ url('/admin/firestore') }}" class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->is('admin/firestore*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"><span class="mr-3 text-lg">🗄️</span> Firestore Database</a></li>
                    <li><a href="{{ url('/admin/appcheck') }}" class="flex items-center px-4 py-3 rounded-xl transition-all {{ request()->is('admin/appcheck*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"><span class="mr-3 text-lg">🛡️</span> Firebase App Check</a></li>
                </ul>
            </nav>
        </div>
        <div class="p-5 border-t border-gray-800">
            <div class="flex items-center px-4 py-3 bg-[#070C15] rounded-xl border border-gray-800 shadow-inner">
                <div class="w-2 h-2 bg-green-500 rounded-full mr-3 animate-pulse"></div>
                <span class="text-sm font-medium text-slate-300">Firebase Connected</span>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold">Tambah Data Baru</h2>
                <p class="text-xs text-gray-500">Koleksi: <span class="font-bold text-blue-600">{{ $availableCollections[$currentCollection] ?? $currentCollection }}</span></p>
            </div>
            <a href="{{ route('admin.firestore.index', ['collection' => $currentCollection]) }}" class="text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg transition">⬅️ Kembali</a>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <div class="max-w-3xl mx-auto">
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm flex items-center">⚠️ {{ session('error') }}</div>
                @endif

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <form action="{{ route('admin.firestore.store', ['collection' => $currentCollection]) }}" method="POST">
                        @csrf
                        <div class="p-6 border-b border-gray-100">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Document ID (Opsional)</label>
                            <input type="text" name="document_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Kosongkan untuk ID otomatis">
                        </div>

                        <div class="p-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Data Fields (JSON Format)</label>
                            <textarea name="json_data" rows="12" required class="w-full px-4 py-3 bg-slate-900 text-green-400 font-mono text-sm rounded-xl outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder='{
  "key": "value",
  "number": 123
}'></textarea>
                            <p class="text-xs text-gray-400 mt-3 font-medium italic">Pastikan menggunakan tanda kutip ganda ("") untuk setiap key dan string.</p>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 flex justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-blue-200 transition-all">💾 Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>