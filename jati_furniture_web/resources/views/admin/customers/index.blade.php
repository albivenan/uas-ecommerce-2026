@extends('layouts.admin')

@section('title', 'Kelola Customer')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center mb-2">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Kelola Customer</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($customers->isEmpty())
            <div class="p-10 text-center flex flex-col items-center">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-users text-2xl text-gray-300"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Customer</h3>
                <p class="text-gray-500 text-sm">Belum ada akun customer yang terdaftar dalam sistem.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Telepon</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Total Pesanan</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Bergabung</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($customers as $customer)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="py-4 px-6 font-semibold text-gray-900">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-jati-red text-white flex items-center justify-center font-bold text-xs">
                                            {{ substr($customer->name, 0, 1) }}
                                        </div>
                                        {{ $customer->name }}
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-gray-500">{{ $customer->email }}</td>
                                <td class="py-4 px-6 text-gray-500 font-medium">{{ $customer->phone ?? 'Belum ada' }}</td>
                                <td class="py-4 px-6 text-center">
                                    <span class="bg-blue-50 text-blue-700 py-1 px-3 rounded-full text-xs font-bold">{{ $customer->orders_count ?? 0 }} pesanan</span>
                                </td>
                                <td class="py-4 px-6 text-gray-500 font-medium">{{ $customer->created_at->format('d M Y') }}</td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 inline-flex items-center justify-center transition-colors" title="Lihat Profil">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($customers->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $customers->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection