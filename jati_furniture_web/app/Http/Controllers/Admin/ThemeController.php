<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        $themes = Theme::all();
        return view('admin.themes.index', compact('themes'));
    }

    public function create()
    {
        return view('admin.themes.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'primary_color' => 'required',
            'secondary_color' => 'required',
        ]);

        Theme::create($request->all());

        return redirect()->route('admin.themes.index')->with('success', 'Tema berhasil ditambahkan.');
    }

    public function edit(Theme $theme)
    {
        return view('admin.themes.form', compact('theme'));
    }

    public function update(Request $request, Theme $theme)
    {
        $request->validate([
            'name' => 'required',
            'primary_color' => 'required',
            'secondary_color' => 'required',
        ]);

        $theme->update($request->all());

        return redirect()->route('admin.themes.index')->with('success', 'Tema berhasil diperbarui.');
    }

    public function activate(Theme $theme)
    {
        Theme::where('is_active', true)->update(['is_active' => false]);
        $theme->update(['is_active' => true]);

        return redirect()->route('admin.themes.index')->with('success', "Tema '{$theme->name}' berhasil diaktifkan.");
    }

    public function destroy(Theme $theme)
    {
        if ($theme->is_active) {
            return redirect()->route('admin.themes.index')->with('error', 'Tema aktif tidak dapat dihapus.');
        }

        $theme->delete();
        return redirect()->route('admin.themes.index')->with('success', 'Tema berhasil dihapus.');
    }
}
