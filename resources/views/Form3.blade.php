<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Dokumen Persyaratan - PPDB SDIT & TKIT Misbahussudur</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 py-10 font-inter">

    <div class="space-y-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- STEP NAVIGATION --}}
        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-center font-[Inter]">
            <x-form-step title="Biodata Peserta" />
            <x-form-step title="Biodata Orang Tua" icon="resources/img/arrow-right.png" />
            <x-form-step title="Upload Berkas" :active="true" icon="resources/img/arrow-right.png" />
            <x-form-step title="Upload Biaya Formulir" icon="resources/img/arrow-right.png" />
        </div>

        {{-- FORM WRAPPER --}}
        <div class="flex flex-col items-start gap-6 bg-white border border-gray-200 
                    p-6 sm:p-8 rounded-lg shadow-sm font-inter mx-auto 
                    w-full max-w-3xl lg:max-w-4xl">

            {{-- Judul --}}
            <div class="space-y-2">
                <h2 class="text-2xl sm:text-3xl font-semibold leading-tight">
                    Unggah Dokumen Persyaratan
                </h2>
                <p class="italic text-sm sm:text-base font-light">
                    *Unggah dokumen yang sudah di-scan terlebih dahulu.
                </p>
            </div>

            {{-- ALERT GLOBAL --}}
            @if ($errors->any())
                <div class="w-full bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                    <strong>Perhatian!</strong> Silakan unggah dokumen yang wajib diisi.
                </div>
            @endif

            {{-- FORM --}}
            <form method="POST" action="{{ route('form3.store', $pendaftaran->id) }}" enctype="multipart/form-data" class="flex flex-col gap-6 w-full">
                @csrf

                <input type="hidden" name="id" value="{{ $pendaftaran->id ?? '' }}">
                
                @php
                    $uploads = [
                        ['id' => 'akte_kelahiran', 'label' => 'Scan Akte Kelahiran', 'required' => true],
                        ['id' => 'kartu_keluarga', 'label' => 'Scan Kartu Keluarga', 'required' => true],
                        ['id' => 'ktp_ayah', 'label' => 'Scan KTP Ayah', 'required' => true],
                        ['id' => 'ktp_bunda', 'label' => 'Scan KTP Bunda', 'required' => true],
                        ['id' => 'pas_photo', 'label' => 'Pas Photo 3x4 (berwarna)', 'required' => true],
                        ['id' => 'surat_sehat', 'label' => 'Scan Surat Keterangan Sehat dari Dokter', 'required' => true],
                        ['id' => 'surat_pindah', 'label' => 'Scan Surat Pindah Sekolah', 'required' => false],
                    ];
                @endphp

                {{-- File Upload Loop --}}
                @foreach ($uploads as $file)
                    <div class="flex flex-col gap-2">
                        <label for="{{ $file['id'] }}" class="font-medium text-base sm:text-[16px]">
                            {{ $file['label'] }}
                            @if ($file['required'])
                                <span class="text-red-500">*</span>
                            @else
                                <span class="text-gray-400 italic">(opsional)</span>
                            @endif
                        </label>

                        <div 
                            class="relative flex items-center justify-between w-full h-[48px] sm:h-[52px] 
                                   px-3 sm:px-4 rounded-lg bg-[#F6F6F6] border-2 border-transparent 
                                   focus-within:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] 
                                   hover:border-[#72BF78] transition cursor-pointer group"
                            onclick="document.getElementById('{{ $file['id'] }}').click()">

                            <span id="{{ $file['id'] }}_text" class="pl-2 sm:pl-4 text-gray-400 text-sm truncate">
                                Pilih file (JPG/PNG/PDF, max 2MB)
                            </span>

                            <span class="bg-[#72BF78] text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 rounded-r-lg group-hover:bg-[#5da866] transition">
                                Choose File
                            </span>

                            <input 
                                type="file" 
                                id="{{ $file['id'] }}" 
                                name="{{ $file['id'] }}" 
                                accept=".jpg,.jpeg,.png,.pdf"
                                class="hidden"
                                onchange="updateFileName('{{ $file['id'] }}')"
                            >
                        </div>

                        {{-- ERROR MESSAGE --}}
                        @error($file['id'])
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                @endforeach

                {{-- BUTTONS --}}
                <div class="flex flex-col sm:flex-row gap-4 mt-6 justify-end">
                    <x-menu-button 
                        href="{{ route('form2', $pendaftaran->id) }}" 
                        variant="default" 
                        class="w-full sm:w-auto">
                        Kembali
                    </x-menu-button>
                    
                    <x-menu-button type="submit" :active="true">
                        Submit
                    </x-menu-button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script Update File Name --}}
    <script>
        function updateFileName(id) {
            const input = document.getElementById(id);
            const text = document.getElementById(id + "_text");
            if (input.files.length > 0) {
                text.textContent = input.files[0].name;
                text.classList.remove('text-gray-400');
                text.classList.add('text-gray-700');
            } else {
                text.textContent = "Pilih file (JPG/PNG, max 2MB)";
                text.classList.add('text-gray-400');
                text.classList.remove('text-gray-700');
            }
        }
    </script>

</body>
</html>
