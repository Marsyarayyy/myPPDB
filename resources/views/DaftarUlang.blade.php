{{-- resources/views/DaftarUlang.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Ulang')

@section('content')
<div class="space-y-10">
    @php
        // Mapping status ke class Tailwind
        $statusMap = [
            'Diterima' => 'bg-green-100 text-green-700',
            'Diproses' => 'bg-yellow-100 text-yellow-700',
            'Ditolak'  => 'bg-red-100 text-red-700',
        ];
    @endphp

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h1 class="font-inter font-semibold text-[20px] leading-6 text-black">
            Daftar Ulang
        </h1>
    </div>

    <!-- Card utama -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        {{-- Button Daftar Ulang --}}
         <div class="flex justify-end items-center mb-4 pb-3">
            <x-menu-button 
                href="{{ route('daftarUlang') }}" 
                icon="resources/img/logo-plus.png" 
                variant="default">
                Daftar Ulang
            </x-menu-button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg text-sm text-gray-700">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-left">
                        <th class="px-4 py-3 border-b border-gray-200">No</th>
                        <th class="px-4 py-3 border-b border-gray-200">Nama Lengkap</th>
                        <th class="px-4 py-3 border-b border-gray-200">Jenis Kelamin</th>
                        <th class="px-4 py-3 border-b border-gray-200">Jenjang</th>
                        <th class="px-4 py-3 border-b border-gray-200">Created Date</th>
                        <th class="px-4 py-3 border-b border-gray-200">Bukti Pembayaran</th>
                        <th class="px-4 py-3 border-b border-gray-200">Status</th>
                        <th class="px-4 py-3 border-b border-gray-200">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @for ($i = 1; $i <= 6; $i++)
                        @php
                            $status = $i % 3 == 0 ? 'Diterima' : ($i % 3 == 1 ? 'Diproses' : 'Ditolak');
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 border-b border-gray-100 font-inter text-[16px]">{{ $i }}</td>
                            <td class="px-4 py-3 border-b border-gray-100 font-inter text-[16px]">Nama Lengkap {{ $i }}</td>
                            <td class="px-4 py-3 border-b border-gray-100 font-inter text-[16px]">{{ $i % 2 == 0 ? 'Perempuan' : 'Laki-laki' }}</td>
                            <td class="px-4 py-3 border-b border-gray-100 font-inter text-[16px]">SMP</td>
                            <td class="px-4 py-3 border-b border-gray-100 font-inter text-[16px]">2025-09-29</td>
                            
                            {{-- Bukti Pembayaran --}}
                            <td class="px-4 py-3 border-b border-gray-100">
                                {{-- 
                                <a href="{{ $buktiPembayaran }}" target="_blank">
                                    <img 
                                        src="{{ $buktiPembayaran }}" 
                                        alt="Bukti Pembayaran {{ $i }}" 
                                        class="w-[60px] h-[60px] object-cover rounded-md border" 
                                    />
                                </a> 
                                --}}
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-3 border-b border-gray-100">
                                <span class="px-3 py-1 font-inter text-[16px] rounded-full {{ $statusMap[$status] }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="px-4 py-3 border-b border-gray-100">
                                <div class="flex items-center gap-2">
                                    <!-- Lihat -->
                                    <a href="#" class="w-[50px] h-[40px] rounded-[5px] bg-[#449EB5] flex items-center justify-center" title="Lihat">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    
                                </div>
                            </td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-200">
            <div class="text-sm text-gray-500">Tampilkan 1–6 dari 100</div>
            <div class="flex gap-2">
                <button class="px-3 py-1 rounded border border-gray-200 text-sm">Prev</button>
                <button class="px-3 py-1 rounded border border-gray-200 text-sm">1</button>
                <button class="px-3 py-1 rounded border border-gray-200 text-sm">2</button>
                <button class="px-3 py-1 rounded border border-gray-200 text-sm">Next</button>
            </div>
        </div>

    </div>
</div>
@endsection
