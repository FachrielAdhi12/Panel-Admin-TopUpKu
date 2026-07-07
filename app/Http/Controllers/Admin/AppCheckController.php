<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AppCheckController extends Controller
{
    public function index()
    {
        // Status replika konfigurasi Play Integrity / App Attest untuk Android Anda
        $appCheckStatus = [
            'provider' => 'Play Integrity (Android)',
            'is_enabled' => true,
            'token_ttl' => '1 Hour',
            'enforcement_firestore' => 'Enforced (Protected)',
        ];

        return view('admin.appcheck.index', compact('appCheckStatus'));
    }
}