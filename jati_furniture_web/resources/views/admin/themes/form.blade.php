@extends('layouts.admin')

@section('title', isset($theme) ? 'Edit Tema' : 'Tambah Tema')

@section('content')
<div class="space-y-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ isset($theme) ? 'Kustomisasi Warna Tema' : 'Buat Tema Baru' }}</h1>
        <a href="{{ route('admin.themes.index') }}" class="bg-white border border-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-50 transition-colors shadow-sm font-semibold flex items-center gap-2">
            <i class="fas fa-arrow-left text-sm text-gray-400"></i> Batal
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8">
            <form action="{{ isset($theme) ? route('admin.themes.update', $theme) : route('admin.themes.store') }}" method="POST" class="space-y-8">
                @csrf
                @if(isset($theme))
                    @method('PUT')
                @endif

                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Tema <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $theme->name ?? '') }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-jati-red focus:border-jati-red transition-all font-medium text-gray-900" 
                           placeholder="Misal: Tema Kemaharajaan" required>
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4">
                    <!-- Primary Color -->
                    <div class="space-y-4">
                        <label class="block text-sm font-semibold text-gray-700">Warna Primer</label>
                        <p class="text-xs text-gray-400 italic mb-2">Digunakan untuk: Navbar, Button, Icon Aktif, Footer Border.</p>
                        <div class="flex items-center gap-4">
                            <input type="color" name="primary_color" id="primary_color" value="{{ old('primary_color', $theme->primary_color ?? '#801030') }}" 
                                   class="w-16 h-16 rounded-xl border-0 p-0 cursor-pointer overflow-hidden shadow-sm">
                            <input type="text" id="primary_hex" value="{{ old('primary_color', $theme->primary_color ?? '#801030') }}" 
                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-xl font-mono text-gray-600 uppercase text-sm" readonly>
                        </div>
                    </div>

                    <!-- Secondary Color -->
                    <div class="space-y-4">
                        <label class="block text-sm font-semibold text-gray-700">Warna Sekunder</label>
                        <p class="text-xs text-gray-400 italic mb-2">Digunakan untuk: Sidebar, Teks Utama, Latar Footer.</p>
                        <div class="flex items-center gap-4">
                            <input type="color" name="secondary_color" id="secondary_color" value="{{ old('secondary_color', $theme->secondary_color ?? '#1a1a1a') }}" 
                                   class="w-16 h-16 rounded-xl border-0 p-0 cursor-pointer overflow-hidden shadow-sm">
                            <input type="text" id="secondary_hex" value="{{ old('secondary_color', $theme->secondary_color ?? '#1a1a1a') }}" 
                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-xl font-mono text-gray-600 uppercase text-sm" readonly>
                        </div>
                    </div>
                </div>

                <!-- Live Preview Mockup -->
                <div class="pt-8 mt-2 space-y-4">
                    <label class="block text-sm font-semibold text-gray-700">Live Preview Kesan</label>
                    <div class="border border-gray-100 rounded-2xl p-6 bg-gray-50 flex flex-col items-center justify-center">
                        <div class="w-full max-w-sm bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                             <div class="h-4 w-full" id="preview_nav" style="background-color: {{ old('primary_color', $theme->primary_color ?? '#801030') }}"></div>
                             <div class="p-4 space-y-3">
                                 <div class="h-2 w-3/4 rounded bg-gray-100" id="preview_text" style="background-color: {{ old('secondary_color', $theme->secondary_color ?? '#1a1a1a') }}; opacity: 0.1"></div>
                                 <div class="h-2 w-1/2 rounded bg-gray-100"></div>
                                 <div class="h-8 w-24 rounded-lg mt-4" id="preview_btn" style="background-color: {{ old('primary_color', $theme->primary_color ?? '#801030') }}"></div>
                             </div>
                             <div class="h-8 w-full mt-2" id="preview_footer" style="background-color: {{ old('secondary_color', $theme->secondary_color ?? '#1a1a1a') }}"></div>
                        </div>
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('admin.themes.index') }}" class="py-3 px-6 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="py-3 px-8 bg-jati-red text-white font-bold rounded-xl hover:bg-red-900 shadow-md transition-colors flex items-center gap-2">
                        <i class="fas fa-save"></i> {{ isset($theme) ? 'Perbarui Tema' : 'Simpan Tema' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const primaryPicker = document.getElementById('primary_color');
    const primaryHex = document.getElementById('primary_hex');
    const secondaryPicker = document.getElementById('secondary_color');
    const secondaryHex = document.getElementById('secondary_hex');

    const pNav = document.getElementById('preview_nav');
    const pBtn = document.getElementById('preview_btn');
    const pFooter = document.getElementById('preview_footer');
    const pText = document.getElementById('preview_text');

    primaryPicker.addEventListener('input', (e) => {
        primaryHex.value = e.target.value.toUpperCase();
        pNav.style.backgroundColor = e.target.value;
        pBtn.style.backgroundColor = e.target.value;
    });

    secondaryPicker.addEventListener('input', (e) => {
        secondaryHex.value = e.target.value.toUpperCase();
        pFooter.style.backgroundColor = e.target.value;
        pText.style.backgroundColor = e.target.value;
    });
</script>
@endsection
