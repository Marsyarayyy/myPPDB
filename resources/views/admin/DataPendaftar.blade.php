@extends('layouts.app-admin')

@section('content')
@php
    $currentStatus = $status ?? 'semua';
@endphp

<div class="space-y-6 font-inter">

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }} 
        </div>
    @endif

    {{-- HEADER --}}
    <div class="flex justify-between items-center">
        <h1 class="text-[24px] font-semibold text-gray-800">Data Pendaftar</h1>
    </div>

    {{-- FILTER BAR --}}
    <div class="flex justify-between items-center bg-white border border-gray-200 rounded-lg shadow-sm p-4">

        {{-- STATUS FILTER BUTTON --}}
        <div class="flex gap-3">

            <x-menu-button 
                href="{{ route('admin.dataPendaftar', 'semua') }}" 
                variant="default"
                :active="$currentStatus === 'semua'">
                Semua
            </x-menu-button>

            <x-menu-button 
                href="{{ route('admin.dataPendaftar', 'diproses') }}" 
                variant="default"
                :active="$currentStatus === 'diproses'">
                Diproses
            </x-menu-button>

            <x-menu-button 
                href="{{ route('admin.dataPendaftar', 'diterima') }}" 
                variant="default"
                :active="$currentStatus === 'diterima'">
                Diterima
            </x-menu-button>

            <x-menu-button 
                href="{{ route('admin.dataPendaftar', 'ditolak') }}" 
                variant="default"
                :active="$currentStatus === 'ditolak'">
                Ditolak
            </x-menu-button>

        </div>

        {{-- SEARCH BAR --}}
        <form method="GET" action="{{ route('admin.dataPendaftar') }}">
            <div class="relative">
                <input 
                    type="text" 
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama atau kode unik..."
                    class="border border-gray-300 rounded-lg pl-10 pr-3 py-2 text-sm w-64
                        focus:ring-1 focus:ring-[#449EB5] focus:border-[#449EB5]" />

                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" 
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </form>

    </div>


    {{-- TABLE CARD --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        {{-- Button Tambah --}}
        <div class="flex flex-row justify-end gap-4 items-center mb-4 pb-3"> 
            <x-menu-button 
                href="{{ route('form1') }}" 
                icon="resources/img/logo-plus.png" 
                variant="default"
                :active="true">
                Tambah Data
            </x-menu-button>

            <button class="flex flex-row items-center justify-center gap-2 px-4 py-[3px] w-[108px] h-[42px]
                bg-white border-[2px] border-[#72BF78] rounded-[10px]
                text-[#72BF78] text-[16px] font-medium leading-[36px] 
                transition-all duration-200 hover:bg-gray-100 hover:shadow-sm active:scale-[0.98]">
                Export
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg text-sm text-gray-700">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-left">
                        <th class="px-4 py-3 border-b border-gray-200">No</th>
                        <th class="px-4 py-3 border-b border-gray-200">Unique Code</th>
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
                    @php
                        $statusMap = [
                            'Diterima' => 'bg-green-100 text-green-700',
                            'Diproses' => 'bg-yellow-100 text-yellow-700',
                            'Ditolak'  => 'bg-red-100 text-red-700',
                        ];
                    @endphp

                    @forelse($pendaftaran as $index => $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 border-b border-gray-100 text-[16px]">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 border-b border-gray-100 text-[16px]">{{ $row->unique_code }}</td>
                            <td class="px-4 py-3 border-b border-gray-100 text-[16px]">{{ $row->nama_lengkap }}</td>
                            <td class="px-4 py-3 border-b border-gray-100 text-[16px]">{{ $row->jenis_kelamin }}</td>
                            <td class="px-4 py-3 border-b border-gray-100 text-[16px]">{{ $row->jenjang }}</td>
                            <td class="px-4 py-3 border-b border-gray-100 text-[16px]">{{ $row->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 border-b border-gray-100">
                                @if($row->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $row->bukti_pembayaran) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $row->bukti_pembayaran) }}" class="w-[60px] h-[60px] object-cover rounded-md border" />
                                    </a>
                                @else
                                    <span class="text-gray-400">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 border-b border-gray-100">
                                @php
                                    $status = $row->status ?? 'Diproses';
                                @endphp
                                <span class="px-3 py-1 text-[14px] rounded-full {{ $statusMap[$status] }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 border-b border-gray-100">
                                <div class="flex items-center gap-2">
                                    {{-- Lihat --}}
                                    <a href="{{ route('admin.lihatDetail', $row->id) }}" 
                                    class="flex items-center gap-2 px-3 py-2 bg-[#187498] text-white rounded hover:bg-[#125A79]">
                                        
                                        Lihat
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.editPendaftar', $row->id) }}" 
                                    class="flex items-center gap-2 px-3 py-2 bg-[#36AE7C] text-white rounded hover:bg-[#2E8D65]">
                                        
                                        Edit
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('admin.destroyPendaftar', $row->id) }}" method="POST" onsubmit="return confirm('Hapus?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="flex items-center gap-2 px-3 py-2 bg-[#EB5353] text-white rounded hover:bg-[#C54444]">
                                        
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-gray-500">Belum ada data pendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FOOTER --}}
        <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-200 text-sm text-gray-500">
            <div>Total: {{ $pendaftaran->count() }} data</div>
        </div>

    </div>

</div>
@endsection
