@extends('layouts.app-admin')

@section('content')

<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-lg mt-10">

    <h2 class="text-3xl font-bold text-[#1F9254] mb-6">Edit Landing Page</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-5">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.dataMaster.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Judul -->
        <div class="flex flex-col gap-2">
            <label class="font-semibold text-gray-700">Judul</label>
            <input type="text" name="judul" class="w-full p-3 border rounded-lg"
                   value="{{ old('judul', $setting->judul ?? '') }}">
        </div>

        <!-- Deskripsi -->
        <div class="flex flex-col gap-2">
            <label class="font-semibold text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full p-3 border rounded-lg">{{ old('deskripsi', $setting->deskripsi ?? '') }}</textarea>
        </div>

        <!-- Tanggal Pembukaan -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="font-medium">Dari Tanggal</label>
                <input type="date" name="pendaftaran_dibuka_dari"
                    value="{{ old('pendaftaran_dibuka_dari', $setting->pendaftaran_dibuka_dari) }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="font-medium">Sampai Tanggal</label>
                <input type="date" name="pendaftaran_dibuka_sampai"
                    value="{{ old('pendaftaran_dibuka_sampai', $setting->pendaftaran_dibuka_sampai) }}"
                    class="border rounded px-3 py-2 w-full">
            </div>
        </div>

        <!-- Syarat Pendaftaran (Array) -->
        <div class="flex flex-col gap-2">
            <label class="font-semibold text-gray-700">Syarat Pendaftaran</label>

            @php
                $syarat = old('syarat_pendaftaran', $setting->syarat_pendaftaran ?? []);
                if (!is_array($syarat)) {
                    $syarat = json_decode($syarat, true) ?? [];
                }
            @endphp

            <div id="syaratWrapper" class="space-y-2">
                @if(count($syarat) === 0)
                    <div class="flex gap-2">
                        <input type="text" name="syarat_pendaftaran[]" class="w-full p-3 border rounded-lg" placeholder="Syarat...">
                        <button type="button" onclick="removeThis(this)" class="px-3 rounded bg-red-100 text-red-600">×</button>
                    </div>
                @else
                    @foreach ($syarat as $index => $item)
                        <div class="flex gap-2">
                            <input type="text" name="syarat_pendaftaran[]" class="w-full p-3 border rounded-lg"
                                   value="{{ $item }}">
                            <button type="button" onclick="removeThis(this)" class="px-3 rounded bg-red-100 text-red-600">×</button>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="flex gap-2 mt-2">
                <button type="button" onclick="addSyarat()"
                    class="px-4 py-2 bg-[#1F9254] text-white rounded-lg">
                    + Tambah Syarat
                </button>
                
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 bg-[#72BF78] font-bold text-white rounded-lg hover:opacity-80">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
function addSyarat() {
    const wrapper = document.getElementById('syaratWrapper');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `<input type="text" name="syarat_pendaftaran[]" class="w-full p-3 border rounded-lg" placeholder="Syarat baru...">
                     <button type="button" onclick="removeThis(this)" class="px-3 rounded bg-red-100 text-red-600">×</button>`;
    wrapper.appendChild(div);
}

function removeThis(btn) {
    const parent = btn.closest('div');
    parent.remove();
}

function clearSyarat() {
    const wrapper = document.getElementById('syaratWrapper');
    wrapper.innerHTML = '';
    addSyarat(); // add empty one
}
</script>
@endsection