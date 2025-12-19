<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Orangtua Calon Siswa - SDIT & TKIT Misbaahussuduur</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 py-10 font-inter">

    <div class="space-y-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- STEP NAVIGATION --}}
        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-center font-[Inter]">
            <x-form-step title="Biodata Peserta"  />
            <x-form-step title="Biodata Orang Tua" :active="true" icon="resources/img/arrow-right.png" />
            <x-form-step title="Upload Berkas" icon="resources/img/arrow-right.png" />
            <x-form-step title="Upload Biaya Formulir" icon="resources/img/arrow-right.png" />
        </div>

        {{-- FORM WRAPPER --}}
        <div class="flex flex-col items-start gap-6 bg-white border border-gray-200 p-6 sm:p-8 rounded-lg shadow-sm font-inter mx-auto w-full max-w-3xl lg:max-w-4xl">
            <div class="space-y-2">
                {{-- Judul --}}
                <h2 class="text-2xl sm:text-3xl font-semibold leading-tight">
                    Biodata Orangtua Calon Siswa
                </h2>
                <p class="italic text-sm sm:text-base font-light">
                    *Pastikan mengisi formulir dengan lengkap dan benar.
                </p>
            </div>
            
            {{-- ALERT GLOBAL --}}
            @if ($errors->any())
                <div class="w-full bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                    <strong>Perhatian!</strong> Silakan lengkapi data yang wajib diisi.
                </div>
            @endif

            {{-- FORM --}}
            <form method="POST" action="{{ route('form2.store', $pendaftaran->id) }}" class="flex flex-col gap-6 w-full">
                @csrf
                
                <input type="hidden" name="id" value="{{ $pendaftaran->id ?? '' }}">
                
                {{-- Nomor Kartu Keluarga --}}
                <div class="flex flex-col gap-2">
                    <label for="no_kartu_keluarga" class="font-medium text-base sm:text-[16px]">
                        Nomor Kartu Keluarga <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="no_kartu_keluarga"
                        name="no_kartu_keluarga"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="16"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        placeholder="Masukkan 16 digit nomor KK"
                        value="{{ old('no_kartu_keluarga', $pendaftaran->no_kartu_keluarga ?? '') }}"
                        class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6]
                            border border-transparent focus:outline-none 
                            focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78]
                            transition placeholder:text-gray-400"
                    >
                    @error('no_kartu_keluarga')
                        <p class="text-red-500 text-sm error-text">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Ayah --}}
                <div class="flex flex-col gap-2">
                    <label for="nama_ayah" class="font-medium text-base sm:text-[16px]">
                        Nama Ayah <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah', $pendaftaran->nama_ayah ?? '') }}"
                        class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6] 
                               border border-transparent focus:outline-none 
                               focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] transition">
                    @error('nama_ayah')
                        <p class="text-red-500 text-sm error-text">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Ibu --}}
                <div class="flex flex-col gap-2">
                    <label for="nama_ibu" class="font-medium text-base sm:text-[16px]">
                        Nama Bunda <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $pendaftaran->nama_ibu ?? '') }}"
                        class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6] 
                               border border-transparent focus:outline-none 
                               focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] transition">
                    @error('nama_ibu')
                        <p class="text-red-500 text-sm error-text">{{ $message }}</p>
                    @enderror
                </div>

                {{-- No Telepon (Support WA) --}}
                <div class="flex flex-col gap-2">
                    <label for="no_tlp" class="font-medium text-base sm:text-[16px]">
                        No Telepon <span class="text-gray-400 italic">(Support WA)</span> <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="no_tlp"
                        name="no_tlp"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="15"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        placeholder="Contoh: 081234567890"
                        value="{{ old('no_tlp', $pendaftaran->no_tlp ?? '') }}"
                        class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6]
                            border border-transparent focus:outline-none 
                            focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78]
                            transition placeholder:text-gray-400"
                    >
                    @error('no_tlp')
                        <p class="text-red-500 text-sm error-text">{{ $message }}</p>
                    @enderror
                </div>

                {{-- BUTTONS --}}
                <div class="flex flex-col sm:flex-row gap-4 mt-6 justify-end">
                    <x-menu-button 
                        href="{{  route('form1', $pendaftaran->id)  }}" 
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
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const fields = document.querySelectorAll('input, textarea, select');

        fields.forEach(field => {
            field.addEventListener('input', removeError);
            field.addEventListener('change', removeError);
        });

        function removeError(e) {
            const field = e.target;
            field.classList.remove('border-red-500', 'ring-2', 'ring-red-300');

            const errorText = field.parentElement.querySelector('.error-text');
            if (errorText) errorText.remove();
        }
    });
    </script>
</body>
</html>
