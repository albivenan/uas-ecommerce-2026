<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use Illuminate\Http\Request;

class CustomerThemeController extends Controller
{
    /**
     * Menyimpan preferensi tema kustomer ke dalam session
     */
    public function switchTheme(Request $request)
    {
        $request->validate([
            'theme_id' => 'required|exists:themes,id'
        ]);

        // Simpan tema ke session
        session()->put('customer_theme_id', $request->theme_id);

        return redirect()->back()->with('success', 'Tema berhasil diubah untuk sesi Anda.');
    }
}
