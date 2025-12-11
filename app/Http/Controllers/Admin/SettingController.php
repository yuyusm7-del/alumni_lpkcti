<?php

// app/Http/Controllers/Admin/SettingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        // Logika untuk mengambil pengaturan dari database di sini
        $settings = []; // Contoh data
        return view('admin.settings.index', compact('settings','user'));
    }
}
