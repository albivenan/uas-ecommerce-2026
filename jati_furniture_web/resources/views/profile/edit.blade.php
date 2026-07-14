@extends('layouts.app')

@section('title', 'Edit Profil')

@section('styles')
<style>
    /* Profile Container */
    .profile-container {
        max-width: 56rem !important;
        margin-left: auto !important;
        margin-right: auto !important;
        padding-top: 2rem !important;
        padding-bottom: 2rem !important;
    }

    /* Page Header Card */
    .profile-header-card {
        background: linear-gradient(135deg, var(--color-secondary, #1a1a1a) 0%, #2d2d2d 100%) !important;
        color: #ffffff !important;
        border-radius: 1.5rem !important;
        padding: 1.5rem !important;
        margin-bottom: 2rem !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        position: relative !important;
        overflow: hidden !important;
    }
    .profile-avatar-circle {
        width: 4rem !important;
        height: 4rem !important;
        border-radius: 9999px !important;
        background-color: #ffffff !important;
        color: var(--color-primary, #801030) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-weight: 700 !important;
        font-size: 1.5rem !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
        flex-shrink: 0 !important;
    }

    /* Profile Grid Layout */
    .profile-grid-layout {
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
    }
    .profile-card-left {
        width: 100% !important;
    }
    .profile-card-right {
        width: 100% !important;
    }
    
    @media (min-width: 992px) {
        .profile-grid-layout {
            flex-direction: row !important;
            gap: 2rem !important;
            align-items: flex-start !important;
        }
        .profile-card-left {
            width: 33.333% !important;
            flex-shrink: 0 !important;
        }
        .profile-card-right {
            flex-grow: 1 !important;
            width: 66.666% !important;
        }
    }

    /* Left Sidebar Card */
    .sidebar-card {
        background-color: #ffffff !important;
        border-radius: 1.5rem !important;
        padding: 1.5rem !important;
        border: 1px solid #f3f4f6 !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05) !important;
        text-align: center !important;
        position: relative !important;
        overflow: hidden !important;
    }
    .sidebar-card-top-bar {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        height: 6px !important;
        background-color: var(--color-primary, #801030) !important;
    }
    .sidebar-avatar {
        width: 5rem !important;
        height: 5rem !important;
        border-radius: 9999px !important;
        background-color: #fef2f2 !important;
        color: var(--color-primary, #801030) !important;
        border: 1px solid #fee2e2 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-weight: 700 !important;
        font-size: 1.875rem !important;
        margin: 0 auto 1rem auto !important;
        box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06) !important;
    }
    .sidebar-name {
        font-size: 1.125rem !important;
        font-weight: 700 !important;
        color: #111827 !important;
        margin: 0 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    .sidebar-role {
        font-size: 0.75rem !important;
        color: #9ca3af !important;
        text-transform: capitalize !important;
        margin-top: 0.125rem !important;
    }
    .sidebar-divider {
        width: 100% !important;
        height: 1px !important;
        background-color: #f3f4f6 !important;
        margin: 1rem 0 !important;
    }
    .sidebar-info-row {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        font-size: 0.875rem !important;
        color: #4b5563 !important;
        margin-bottom: 0.75rem !important;
    }
    .sidebar-info-row i {
        color: #9ca3af !important;
        width: 1.25rem !important;
        text-align: center !important;
    }

    /* Right Form Card */
    .form-card {
        background-color: #ffffff !important;
        border-radius: 1.5rem !important;
        padding: 1.5rem !important;
        border: 1px solid #f3f4f6 !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05) !important;
    }
    @media (min-width: 768px) {
        .form-card {
            padding: 2rem !important;
        }
    }
    .form-section-title {
        font-size: 1.125rem !important;
        font-weight: 700 !important;
        color: #111827 !important;
        border-bottom: 1px solid #f3f4f6 !important;
        padding-bottom: 0.75rem !important;
        margin-bottom: 1.25rem !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
    }
    .form-section-title i {
        color: var(--color-primary, #801030) !important;
    }

    /* Inner Fields Grid */
    .edit-form-grid {
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 1.25rem !important;
    }
    @media (min-width: 640px) {
        .edit-form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
        .span-2-cols {
            grid-column: span 2 / span 2 !important;
        }
    }

    /* Form Fields Styling */
    .form-group-custom {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.5rem !important;
    }
    .form-group-custom label {
        display: block !important;
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        color: #374151 !important;
        margin: 0 !important;
    }
    .form-input-custom {
        width: 100% !important;
        display: block !important;
        box-sizing: border-box !important;
        border: 1px solid #d1d5db !important;
        border-radius: 0.75rem !important;
        padding: 0.75rem 1rem !important;
        font-size: 0.875rem !important;
        line-height: 1.25rem !important;
        color: #1f2937 !important;
        background-color: #ffffff !important;
        outline: none !important;
        transition: all 0.2s ease-in-out !important;
    }
    .form-input-custom:focus {
        border-color: var(--color-primary, #801030) !important;
        box-shadow: 0 0 0 3px rgba(128, 16, 48, 0.15) !important;
    }
    .form-textarea-custom {
        resize: vertical !important;
        min-height: 100px !important;
    }

    /* Action Buttons */
    .button-custom {
        background-color: var(--color-primary, #801030) !important;
        color: #ffffff !important;
        border: none !important;
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.5rem !important;
        font-weight: 700 !important;
        border-radius: 0.75rem !important;
        padding: 0.75rem 2rem !important;
        font-size: 0.875rem !important;
        transition: all 0.2s ease-in-out !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
    }
    .button-custom:hover {
        background-color: #600c24 !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
    }
</style>
@endsection

@section('content')
<div class="max-w-4xl mx-auto py-8 profile-container">
    
    <!-- Header Page Description -->
    <div class="bg-gradient-to-r from-jati-charcoal to-jati-charcoal/90 rounded-3xl p-6 md:p-8 text-white shadow-lg relative overflow-hidden mb-8 profile-header-card">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/5 rounded-full blur-xl"></div>
        <div class="relative z-10 flex items-center gap-4" style="display: flex; align-items: center; gap: 1rem; width: 100%;">
            <div class="w-16 h-16 rounded-full bg-white text-jati-red flex items-center justify-center font-bold text-2xl shadow-md shrink-0 profile-avatar-circle">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold" style="font-size: 1.5rem; font-weight: 700; margin: 0;">Profil Saya</h1>
                <p class="text-white/70 text-sm md:text-base mt-1" style="font-size: 0.875rem; color: rgba(255,255,255,0.7); margin: 0.25rem 0 0 0;">
                    Kelola informasi pribadi, kontak, dan keamanan akun Anda.
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 profile-grid-layout">
        
        <!-- Left Side: Profile Summary Card -->
        <div class="lg:col-span-4 space-y-6 profile-card-left">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 text-center relative overflow-hidden sidebar-card">
                <div class="absolute top-0 left-0 right-0 h-2 bg-jati-red sidebar-card-top-bar"></div>
                <div class="w-20 h-20 rounded-full bg-red-50 text-jati-red flex items-center justify-center font-bold text-3xl mx-auto mb-4 border border-red-100 shadow-inner sidebar-avatar">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <h3 class="text-lg font-bold text-gray-900 truncate sidebar-name">{{ $user->name }}</h3>
                <p class="text-xs text-gray-400 capitalize mt-0.5 sidebar-role">{{ $user->role === 'admin' ? 'Administrator' : 'Pelanggan' }}</p>
                <div class="w-full bg-gray-100 h-px my-4 sidebar-divider"></div>
                <div class="text-left space-y-3 text-sm text-gray-600" style="text-align: left;">
                    <div class="flex items-center gap-2 sidebar-info-row">
                        <i class="far fa-envelope text-gray-400 w-5"></i>
                        <span class="truncate" style="text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center gap-2 sidebar-info-row" style="margin-bottom: 0;">
                        <i class="fas fa-phone-alt text-gray-400 w-5"></i>
                        <span>{{ $user->phone }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Edit Form Card -->
        <div class="lg:col-span-8 profile-card-right">
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100 form-card">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @csrf
                    @method('PUT')

                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-50 pb-3 form-section-title"><i class="far fa-user mr-2 text-jati-red"></i>Informasi Pribadi</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 edit-form-grid">
                        <!-- Nama -->
                        <div class="space-y-2 form-group-custom">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full rounded-xl border border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm p-3 @error('name') border-red-500 @enderror form-input-custom">
                            @error('name')
                                <p class="text-xs text-red-500 mt-1" style="font-size: 0.75rem; color: #ef4444; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="space-y-2 form-group-custom">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full rounded-xl border border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm p-3 @error('email') border-red-500 @enderror form-input-custom">
                            @error('email')
                                <p class="text-xs text-red-500 mt-1" style="font-size: 0.75rem; color: #ef4444; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="space-y-2 sm:col-span-2 form-group-custom span-2-cols">
                            <label for="phone">Nomor Telepon / WhatsApp</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                                class="w-full rounded-xl border border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm p-3 @error('phone') border-red-500 @enderror form-input-custom">
                            @error('phone')
                                <p class="text-xs text-red-500 mt-1" style="font-size: 0.75rem; color: #ef4444; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="space-y-2 sm:col-span-2 form-group-custom span-2-cols">
                            <label for="address">Alamat Lengkap Pengiriman</label>
                            <textarea id="address" name="address" rows="3" required
                                class="w-full rounded-xl border border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm p-3 @error('address') border-red-500 @enderror form-input-custom form-textarea-custom">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <p class="text-xs text-red-500 mt-1" style="font-size: 0.75rem; color: #ef4444; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-50 pb-3 pt-4 form-section-title" style="margin-top: 1rem;"><i class="fas fa-lock mr-2 text-jati-red"></i>Keamanan Akun</h3>

                    <div class="space-y-6" style="display: flex; flex-direction: column; gap: 1.25rem;">
                        <!-- Password Saat Ini -->
                        <div class="space-y-2 form-group-custom">
                            <label for="current_password">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password"
                                class="w-full rounded-xl border border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm p-3 @error('current_password') border-red-500 @enderror form-input-custom">
                            <p class="text-[11px] text-gray-400 italic mt-1" style="font-size: 11px; color: #9ca3af; font-style: italic; margin: 0.25rem 0 0 0;">*Kosongkan jika tidak ingin mengubah password</p>
                            @error('current_password')
                                <p class="text-xs text-red-500 mt-1" style="font-size: 0.75rem; color: #ef4444; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 edit-form-grid">
                            <!-- Password Baru -->
                            <div class="space-y-2 form-group-custom">
                                <label for="new_password">Password Baru</label>
                                <input type="password" id="new_password" name="new_password"
                                    class="w-full rounded-xl border border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm p-3 @error('new_password') border-red-500 @enderror form-input-custom">
                                @error('new_password')
                                    <p class="text-xs text-red-500 mt-1" style="font-size: 0.75rem; color: #ef4444; margin-top: 0.25rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Konfirmasi Password Baru -->
                            <div class="space-y-2 form-group-custom">
                                <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                    class="w-full rounded-xl border border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm p-3 form-input-custom">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-50 flex justify-end" style="border-top: 1px solid #f3f4f6; padding-top: 1.25rem; display: flex; justify-content: flex-end;">
                        <button type="submit" class="w-full sm:w-auto text-white font-bold py-3 px-8 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 text-sm button-custom">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection