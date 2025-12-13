@extends('layouts.app-admin')

@section('content')
<div class="space-y-6">

    {{-- Judul --}}
    <h1 class="text-2xl font-semibold text-gray-800 mb-6">Dashboard Admin</h1>

    {{-- Wrapper Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 w-full">

        {{-- Card 1: Total Pengguna --}}
        <div
            class="flex items-center justify-between bg-white rounded-[12px] shadow-md w-full h-[193px] px-6 py-5 hover:shadow-lg transition-transform hover:-translate-y-1">
            <div class="flex items-center gap-5">
                {{-- Icon --}}
                <div class="flex-shrink-0">
                    <img src="{{ Vite::asset('resources/img/logo-totaluser.png') }}" alt="Total Pengguna"
                        class="w-[100px] h-[100px] object-contain" />
                </div>
                {{-- Text --}}
                <div class="flex flex-col justify-between h-[120px]">
                    <div>
                        <h2 class="text-[48px] font-semibold text-gray-800 leading-[65px]">{{ $totalPengguna ?? 0 }}</h2>
                        <p class="text-[18px] font-medium text-gray-700 leading-[28px]">Total Pengguna</p>
                    </div>
                    <a href="#" class="text-[#004DDD] text-[15px] font-semibold hover:underline">Lihat</a>
                </div>
            </div>
        </div>

        {{-- Card 2: Siswa Mendaftar --}}
        <div
            class="flex items-center justify-between bg-white rounded-[12px] shadow-md w-full h-[193px] px-6 py-5 hover:shadow-lg transition-transform hover:-translate-y-1">
            <div class="flex items-center gap-5">
                {{-- Icon --}}
                <div class="flex-shrink-0">
                    <img src="{{ Vite::asset('resources/img/logo-pendaftaran.png') }}" alt="Siswa Mendaftar"
                        class="w-[100px] h-[100px] object-contain" />
                </div>
                {{-- Text --}}
                <div class="flex flex-col justify-between h-[120px]">
                    <div>
                        <h2 class="text-[48px] font-semibold text-gray-800 leading-[65px]"> {{ $totalPendaftar ?? 0 }}</h2>
                        <p class="text-[18px] font-medium text-gray-700 leading-[28px]">Siswa Mendaftar</p>
                    </div>
                    <a href="{{ route('admin.dataPendaftar', 'semua') }}" class="text-[#004DDD] text-[15px] font-semibold hover:underline">Lihat</a>
                </div>
            </div>
        </div>

        {{-- Card 3: Siswa Diterima --}}
        <div
            class="flex items-center justify-between bg-white rounded-[12px] shadow-md w-full h-[193px] px-6 py-5 hover:shadow-lg transition-transform hover:-translate-y-1">
            <div class="flex items-center gap-5">
                {{-- Icon --}}
                <div class="flex-shrink-0">
                    <img src="{{ Vite::asset('resources/img/logo-dafulang.png') }}" alt="Siswa Diterima"
                        class="w-[100px] h-[100px] object-contain" />
                </div>
                {{-- Text --}}
                <div class="flex flex-col justify-between h-[120px]">
                    <div>
                        <h2 class="text-[48px] font-semibold text-gray-800 leading-[65px]">{{ $totalDiterima ?? 0 }}</h2>
                        <p class="text-[18px] font-medium text-gray-700 leading-[28px]">Siswa Diterima</p>
                    </div>
                    <a href="{{ route('admin.dataPendaftar', 'diterima') }}" class="text-[#004DDD] text-[15px] font-semibold hover:underline">Lihat</a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
