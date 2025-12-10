@extends('layouts.app-admin')

@section('content')

<div class="flex flex-col gap-10 bg-white border border-gray-200 p-8 rounded-lg shadow-sm font-inter">

    {{-- ===== BIODATA SISWA ===== --}}
    <div class="flex flex-col gap-6 pb-8">
        <div class="flex items-center justify-between border-b border-gray-300 pb-3">
            <h2 class="font-semibold text-[20px] text-black">Biodata Siswa</h2>
            <div class="flex gap-2">
                <x-menu-button href="{{ url()->previous() }}" variant="default">
                    Kembali
                </x-menu-button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 px-3">
            {{-- Kolom Kiri --}}
            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Nama Lengkap</label>
                    <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                        {{ $pendaftaran->nama_lengkap }}
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Tanggal Lahir</label>
                    <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                        {{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d F Y') }}
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Alamat</label>
                    <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700 h-[100px]">
                        {{ $pendaftaran->alamat }}
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Tempat Lahir</label>
                    <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                        {{ $pendaftaran->tempat_lahir }}
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Jenis Kelamin</label>
                    <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                        {{ $pendaftaran->jenis_kelamin }}
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Jenjang</label>
                    <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                        {{ $pendaftaran->jenjang }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== BIODATA ORANGTUA ===== --}}
    <div class="flex flex-col gap-6 pb-8">
        <div class="flex items-center justify-start border-b border-gray-300 pb-3">
            <h2 class="font-semibold text-[20px] text-black">Biodata Orangtua</h2>
        </div>

        <div class="grid grid-cols-2 gap-6 px-3">
            <div class="flex flex-col gap-2">
                <label class="font-medium text-[16px] text-black">Nomor Kartu Keluarga</label>
                <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                    {{ $pendaftaran->no_kartu_keluarga }}
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-medium text-[16px] text-black">Nama Ayah</label>
                <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                    {{ $pendaftaran->nama_ayah }}
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-medium text-[16px] text-black">Nama Bunda</label>
                <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                    {{ $pendaftaran->nama_ibu }}
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-medium text-[16px] text-black">No Telepon</label>
                <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                   {{ $pendaftaran->no_tlp }}
                </div>
            </div>
        </div>
    </div>

    {{-- ===== DOKUMEN SISWA ===== --}}
    <div class="flex flex-col gap-6 pb-8">
        <div class="flex items-center justify-start border-b border-gray-300 pb-3">
            <h2 class="font-semibold text-[20px] text-black">Dokumen Siswa</h2>
        </div>

        <div class="grid grid-cols-2 gap-6 px-3">
            @foreach ([
                'akte_kelahiran' => 'Akta Kelahiran',
                'kartu_keluarga' => 'Kartu Keluarga',
                'ktp_ayah' => 'KTP Ayah',
                'ktp_bunda' => 'KTP Bunda',
                'pas_photo' => 'Pas Photo 3x4',
                'surat_sehat' => 'Surat Keterangan Sehat Dokter',
                'surat_pindah' => 'Surat Pindah Sekolah',
                'bukti_pembayaran' => 'Bukti Pembayaran Biaya Pendaftaran'
            ] as $field => $label)

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">{{ $label }}</label>
                    
                    <div class="flex items-center gap-3">
                        {{-- Kotak nama file --}}
                        <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700 flex-grow">
                            <span>{{ $pendaftaran->$field ? basename($pendaftaran->$field) : 'Belum Upload' }}</span>
                        </div>

                        {{-- Eye icon diluar kotak --}}
                        @if($pendaftaran->$field)
                        <a href="{{ asset('storage/' . $pendaftaran->$field) }}"
                            target="_blank"
                            title="Lihat Dokumen"
                            class="flex items-center justify-center p-2 rounded-full hover:bg-gray-200 transition">

                            <img src="{{ Vite::asset('resources/img/eye.png') }}"
                                alt="Lihat"
                                class="w-6 h-6 hover:opacity-80">
                        </a>
                        @endif
                    </div>
                </div>

            @endforeach

        </div>
    </div>
</div>

@endsection
