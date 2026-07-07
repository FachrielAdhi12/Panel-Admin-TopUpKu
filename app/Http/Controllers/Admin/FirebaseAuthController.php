<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Auth;

class FirebaseAuthController extends Controller
{
    protected $auth;

    // Menggunakan Dependency Injection untuk memanggil Firebase Auth
    public function __construct(Auth $auth)
    {
        $this->auth = $auth;
    }

    public function index()
    {
        try {
            // Mengambil maksimal 100 user terdaftar dari Firebase Auth
            $users = $this->auth->listUsers($maxResults = 100);
            
            // Mengirim data user ke view admin (silakan buat view-nya nanti)
            return view('admin.auth.index', compact('users'));
        } catch (\Exception $e) {
            return back()->withError('Gagal mengambil data dari Firebase: ' . $e->getMessage());
        }
    }
}