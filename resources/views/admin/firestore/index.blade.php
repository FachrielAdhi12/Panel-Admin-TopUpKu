<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Firestore Database</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen bg-slate-50 overflow-hidden font-sans antialiased">

   <aside class="w-72 bg-[#0B1320] text-white flex flex-col justify-between hidden md:flex flex-shrink-0 min-h-screen">
        
        <div class="flex flex-col flex-1">
            <div class="p-6 pb-5 mb-4 border-b border-gray-800">
                <h1 class="text-2xl font-bold text-blue-400 tracking-wide">TOPUPKU PANEL</h1>
                <p class="text-sm text-gray-400 mt-1">Sistem Kendali Admin</p>
            </div>

            <nav class="flex-1 px-4 overflow-y-auto">
                <p class="text-xs font-semibold text-gray-500 mb-4 tracking-wider uppercase ml-2">Menu Utama</p>
                <ul class="space-y-1.5">
                    
                    <li>
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/dashboard*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white font-medium' }}">
                            <span class="mr-3 text-lg">📊</span>
                            <span class="text-sm">Dashboard Utama</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.users.index') }}" 
                           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/users*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white font-medium' }}">
                            <span class="mr-3 text-lg">👤</span>
                            <span class="text-sm">Firebase Auth Users</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.firestore.index') }}"
                           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/firestore*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white font-medium' }}">
                            <span class="mr-3 text-lg">🗄️</span>
                            <span class="text-sm">Firestore Database</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.appcheck.index') }}" 
                           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/appcheck*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white font-medium' }}">
                            <span class="mr-3 text-lg">🛡️</span>
                            <span class="text-sm">Firebase App Check</span>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>

        <div class="p-5">
            <div class="flex items-center px-4 py-3.5 bg-[#070C15] rounded-xl border border-gray-800/60 shadow-inner">
                <div class="w-2.5 h-2.5 bg-green-500 rounded-full mr-3 animate-pulse"></div>
                <span class="text-sm font-semibold text-slate-300">Firebase Connected</span>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center z-10">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Manajemen Firestore</h2>
                <p class="text-xs text-gray-500">Kelola database koleksi secara real-time</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-xs bg-blue-100 text-blue-700 font-semibold px-3 py-1.5 rounded-full border border-blue-200">
                    Administrator
                </span>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto bg-gray-50 p-8">
            <div class="max-w-6xl mx-auto">
                
                <div class="flex border-b border-gray-200 mb-6 gap-2 overflow-x-auto pb-1">
                    @foreach($availableCollections as $key => $label)
                        <a href="{{ route('admin.firestore.index', ['collection' => $key]) }}" 
                           class="py-2.5 px-4 font-medium text-sm border-b-2 transition-all whitespace-nowrap {{ $currentCollection == $key ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            📂 {{ $label }} ({{ $key }})
                        </a>
                    @endforeach
                </div>

                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Daftar Dokumen: {{ $availableCollections[$currentCollection] }}</h1>
                        <p class="text-xs text-gray-500 mt-1">Membaca path database <span class="font-mono text-red-600 bg-red-50 px-1 py-0.5 rounded">/{{ $currentCollection }}</span></p>
                    </div>
                    
                    @if($currentCollection != 'transactions')
                    <a href="{{ route('admin.firestore.create', ['collection' => $currentCollection]) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-sm transition flex items-center gap-2">
                            <span>+</span> Tambah Data Baru
                        </a>
                    @endif
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm shadow-sm flex items-center">
                        <span class="mr-2">✅</span> {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-1/4">Document ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Fields (JSON Data)</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider w-1/5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 text-sm text-gray-700">
                            @forelse($dataKonten as $konten)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-blue-600 font-bold align-top">
                                        {{ is_array($konten) && isset($konten['id']) ? $konten['id'] : 'No ID' }}
                                    </td>
                                    
                                    <td class="px-6 py-4 font-mono text-xs text-gray-600">
                                        <div class="bg-slate-800 text-green-400 p-3 rounded-lg border border-slate-700 whitespace-pre-wrap shadow-inner overflow-x-auto">
                                            @php
                                                if (is_array($konten)) {
                                                    $fieldsOnly = $konten;
                                                    unset($fieldsOnly['id']);
                                                    // Mengubah tampilan JSON agar terlihat seperti editor code
                                                    echo json_encode($fieldsOnly, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                                                } else {
                                                    echo $konten;
                                                }
                                            @endphp
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-xs font-medium align-top pt-6">
                                        <button class="text-white bg-amber-500 hover:bg-amber-600 px-3 py-1.5 rounded transition shadow-sm mx-1">Edit</button>
                                        <button class="text-white bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded transition shadow-sm mx-1">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-16 text-center text-gray-400 text-sm flex-col items-center justify-center">
                                        <div class="text-3xl mb-2">📭</div>
                                        Koleksi <span class="font-bold text-gray-600">"{{ $currentCollection }}"</span> ini masih kosong di Firebase Console.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

</body>
</html>