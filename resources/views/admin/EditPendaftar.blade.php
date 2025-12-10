@extends('layouts.app-admin')

@section('content')

<form action="{{ route('admin.updatePendaftar', $pendaftaran->id) }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="flex flex-col gap-10 bg-white border border-gray-200 p-8 rounded-lg shadow-sm font-inter">

    @csrf
    @method('PUT')

    {{-- ===== BIODATA SISWA ===== --}}
    <div class="flex flex-col gap-6 pb-8">
        <div class="flex items-center justify-between border-b border-gray-300 pb-3">
            <h2 class="font-semibold text-[20px] text-black">Biodata Siswa</h2>

            <div class="flex gap-2">
                <x-menu-button href="{{ url()->previous() }}" variant="default">
                    Kembali
                </x-menu-button>
                  
                <x-menu-button 
                    type="submit"
                    variant="default" 
                    active="true"
                    class="w-full sm:w-auto">
                    Simpan
                </x-menu-button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 px-3">
            <div class="flex flex-col gap-6">
                {{-- Nama Lengkap --}}
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required
                        value="{{ old('nama_lengkap', $pendaftaran->nama_lengkap) }}"
                        class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                </div>

                {{-- Tempat Lahir --}}
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" required
                        value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}"
                        class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                </div>

                {{-- Alamat --}}
                <div class="flex flex-col gap-2 col-span-2">
                    <label class="font-medium text-[16px] text-black">Alamat</label>
                    <textarea name="alamat" rows="4"
                        class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">{{ old('alamat', $pendaftaran->alamat) }}</textarea>
                </div>
            </div>

            <div class="flex flex-col gap-6">
                {{-- Tanggal Lahir --}}
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" required
                        value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir) }}"
                        class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                </div>

                {{-- Jenis Kelamin --}}
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                        <option {{ $pendaftaran->jenis_kelamin=='Laki-laki'?'selected':'' }}>Laki-laki</option>
                        <option {{ $pendaftaran->jenis_kelamin=='Perempuan'?'selected':'' }}>Perempuan</option>
                    </select>
                </div>
                
                {{-- Jenjang --}}
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-[16px] text-black">Jenjang</label>

                    @php
                        $jenjang = old('jenjang', $pendaftaran->jenjang ?? '');
                    @endphp

                    <select name="jenjang"
                        class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
                        <option value="">Pilih Jenjang</option>
                        <option value="TK-A" {{ $jenjang == 'TK-A' ? 'selected' : '' }}>TK-A</option>
                        <option value="TK-B" {{ $jenjang == 'TK-B' ? 'selected' : '' }}>TK-B</option>
                        <option value="SD-1" {{ $jenjang == 'SD-1' ? 'selected' : '' }}>SD-1</option>
                        <option value="SD-2" {{ $jenjang == 'SD-2' ? 'selected' : '' }}>SD-2</option>
                        <option value="SD-3" {{ $jenjang == 'SD-3' ? 'selected' : '' }}>SD-3</option>
                        <option value="SD-4" {{ $jenjang == 'SD-4' ? 'selected' : '' }}>SD-4</option>
                        <option value="SD-5" {{ $jenjang == 'SD-5' ? 'selected' : '' }}>SD-5</option>
                        <option value="SD-6" {{ $jenjang == 'SD-6' ? 'selected' : '' }}>SD-6</option>
                    </select>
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
                <input type="text" name="no_kartu_keluarga"
                    value="{{ $pendaftaran->no_kartu_keluarga }}"
                    class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-medium text-[16px] text-black">Nama Ayah</label>
                <input type="text" name="nama_ayah"
                    value="{{ $pendaftaran->nama_ayah }}"
                    class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-medium text-[16px] text-black">Nama Bunda</label>
                <input type="text" name="nama_ibu"
                    value="{{ $pendaftaran->nama_ibu }}"
                    class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
            </div>

            <div class="flex flex-col gap-2">
                <label class="font-medium text-[16px] text-black">No Telepon</label>
                <input type="text" name="no_tlp"
                    value="{{ $pendaftaran->no_tlp }}"
                    class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700">
            </div>
        </div>
    </div>

    {{-- ===== DOKUMEN SISWA ===== --}}
    <div class="flex flex-col gap-6 pb-8">
        <div class="flex items-center justify-start border-b border-gray-300 pb-3">
            <h2 class="font-semibold text-[20px] text-black">Dokumen Siswa</h2>
        </div>

        <div class="grid grid-cols-2 gap-6 px-3">

            @foreach([
                'akte_kelahiran' => 'Akta Kelahiran',
                'kartu_keluarga' => 'Kartu Keluarga',
                'ktp_ayah' => 'KTP Ayah',
                'ktp_bunda' => 'KTP Bunda',
                'pas_photo' => 'Pas Photo 3x4',
                'surat_sehat' => 'Surat Keterangan Sehat',
                'surat_pindah' => 'Surat Pindah',
                'bukti_pembayaran' => 'Bukti Pembayaran'
            ] as $field => $label)

            <div class="flex flex-col gap-2">
                <label class="font-medium text-[16px] text-black">{{ $label }}</label>

                <div class="flex items-center gap-3">

                    {{-- Nama file lama --}}
                    <div class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700 flex-grow filename-display">
                        <span>{{ $pendaftaran->$field ? basename($pendaftaran->$field) : 'Belum Upload' }}</span>
                    </div>

                    {{-- Eye icon --}}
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

                    {{-- Tombol Upload File Baru --}}
                    <label class="bg-blue-600 text-white px-3 py-2 rounded-lg cursor-pointer hover:bg-blue-700 transition text-sm whitespace-nowrap">
                        Upload
                        <input type="file"
                            name="{{ $field }}"
                            class="hidden file-input"
                            data-target="filename-display-{{ $field }}">
                    </label>

                </div>
            </div>


            @endforeach
        </div>
    </div>

    {{-- ===== STATUS VERIFIKASI ===== --}}
    <div class="flex flex-col gap-3 px-3 mt-6 w-1/2">
        <label class="font-medium text-[16px] text-black">Status Verifikasi</label>

        @php
        $status = old('status', $pendaftaran->status ?? 'Diproses');
        @endphp

        <select name="status" class="bg-[#F6F6F6] rounded-lg px-4 py-3 text-gray-700 border border-gray-300 focus:ring-2 focus:ring-[#72BF78] focus:outline-none">
            <option value="Diproses" {{ $status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="Diterima" {{ $status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
            <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
    </div>

</form>
{{-- Script untuk update nama file --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function () {
            const fileName = this.files[0]?.name || 'Belum Upload';

            // Cari container nama file di elemen terdekat
            const filenameDisplay = this.closest('div')
                .querySelector('.filename-display span');

            if (filenameDisplay) {
                filenameDisplay.textContent = fileName;
            }
        });
    });
});
</script>
@endsection
