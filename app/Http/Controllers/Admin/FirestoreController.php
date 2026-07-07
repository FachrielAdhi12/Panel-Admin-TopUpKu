<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Google\Cloud\Firestore\FirestoreClient;

class FirestoreController extends Controller
{
    protected $database;

    public function __construct()
    {
        // Mengarah ke: storage/app/private/firebase-auth/firebase-service-account.json
        $jsonPath = storage_path('app/private/firebase-auth/firebase-service-account.json');

        if (!file_exists($jsonPath)) {
            dd("File kredensial tidak ditemukan di: " . $jsonPath);
        }

        $this->database = new FirestoreClient([
            'keyFilePath' => $jsonPath
        ]);
    }

    public function index(Request $request)
    {
        try {
            // Jika tidak ada pilihan di URL, otomatis default ke koleksi 'transactions'
            $currentCollection = $request->query('collection', 'transactions');

            // SINKRONISASI 2 KOLEKSI ASLI ANDA
            $availableCollections = [
                'transactions' => 'Riwayat Transaksi',
                'products'     => 'Katalog Produk'
            ];

            // Validasi keamanan agar tidak menembak nama koleksi di luar daftar
            if (!array_key_exists($currentCollection, $availableCollections)) {
                return redirect()->route('admin.firestore.index', ['collection' => 'transactions']);
            }

            // Ambil data dari Firestore berdasarkan koleksi yang aktif
            $collectionRef = $this->database->collection($currentCollection);
            $documents = $collectionRef->documents();

            $dataKonten = [];
            foreach ($documents as $document) {
                if ($document->exists()) {
                    $dataKonten[] = array_merge(
                        ['id' => $document->id()],
                        $document->data()
                    );
                }
            }

            return view('admin.firestore.index', compact('dataKonten', 'currentCollection', 'availableCollections'));
        } catch (\Exception $e) {
            return back()->withError('Gagal mengambil data Firestore: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // FUNGSI BARU: Menampilkan halaman form untuk menambah data (Mengatasi Error)
    // =========================================================================
    public function create(Request $request)
    {
        // Tangkap nama koleksi dari URL agar form tahu sedang menambah data untuk koleksi apa
        $currentCollection = $request->query('collection', 'transactions');

        // Opsional: Kirim daftar koleksi jika diperlukan di tampilan form
        $availableCollections = [
            'transactions' => 'Riwayat Transaksi',
            'products'     => 'Katalog Produk'
        ];

        // Pastikan Anda membuat file view di: resources/views/admin/firestore/create.blade.php
        return view('admin.firestore.create', compact('currentCollection', 'availableCollections'));
    }

    // =========================================================================
    // FUNGSI BARU: Menyimpan data ke Firestore
    // =========================================================================
    public function store(Request $request)
    {
        // 1. Ambil nama koleksi dari URL
        $collection = $request->query('collection', 'transactions');

        // 2. Validasi format JSON
        $jsonData = $request->input('json_data');
        $dataArray = json_decode($jsonData, true);

        // Jika JSON tidak valid, kembalikan ke form dengan pesan error
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withInput()->with('error', 'Format JSON tidak valid! Pastikan Anda menggunakan tanda kutip ganda. Error: ' . json_last_error_msg());
        }

        try {
            // 3. Tentukan apakah menggunakan Custom ID atau Auto-Generated ID
            $docId = $request->input('document_id');
            $collectionRef = $this->database->collection($collection);
            
            if (!empty($docId)) {
                // Menggunakan ID buatan sendiri (Custom ID)
                $docRef = $collectionRef->document($docId);
            } else {
                // Biarkan Firestore membuatkan ID otomatis yang acak
                $docRef = $collectionRef->newDocument();
            }

            // 4. Simpan data ke Firestore
            $docRef->set($dataArray);

            // 5. Kembalikan ke halaman tabel dengan pesan sukses
            return redirect()->route('admin.firestore.index', ['collection' => $collection])
                             ->with('success', 'Data baru berhasil ditambahkan ke koleksi ' . $collection . '!');
                             
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan ke Firestore: ' . $e->getMessage());
        }
    }
}