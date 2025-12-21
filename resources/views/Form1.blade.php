<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Calon Siswa - SDIT & TKIT Misbaahussuduur</title>
    @vite('resources/css/app.css')
    
</head>
<body class="bg-gray-100 py-10 font-inter">

    <div class="space-y-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- STEP NAVIGATION --}}
        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-center font-[Inter]">
            <x-form-step title="Biodata Peserta" :active="true" />
            <x-form-step title="Biodata Orang Tua" icon="resources/img/arrow-right.png" />
            <x-form-step title="Upload Berkas" icon="resources/img/arrow-right.png" />
            <x-form-step title="Upload Biaya Formulir" icon="resources/img/arrow-right.png" />
        </div>

        {{-- FORM WRAPPER --}}
        <div class="flex flex-col items-start gap-6 bg-white border border-gray-200 p-6 sm:p-8 rounded-lg shadow-sm font-inter mx-auto w-full max-w-3xl lg:max-w-4xl">
            <div class="space-y-2">
                {{-- Judul --}}
                <h2 class="text-2xl sm:text-3xl font-semibold leading-tight">
                    Formulir Calon Siswa SDIT & TKIT Misbaahussuduur
                </h2>
                <p class="italic text-sm sm:text-base font-light">
                    *Pastikan mengisi formulir dengan lengkap dan benar.                                                                                     
                </p>
            </div>

            {{-- ALERT GLOBAL --}}
            @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                <strong>Perhatian!</strong> Silakan lengkapi data yang wajib diisi.
            </div>
            @endif

            {{-- FORM --}}
            <form method="POST" action="{{ route('form1.store') }}"  class="flex flex-col gap-6 w-full">
                @csrf
                <input type="hidden" name="id" value="{{ $pendaftaran->id ?? '' }}">
                
                {{-- Nama Lengkap --}}
                <div class="flex flex-col gap-2">
                    <label for="nama_lengkap" class="font-medium text-base sm:text-[16px]">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $pendaftaran->nama_lengkap ?? '') }}" 
                        class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6] 
                               border border-transparent focus:outline-none 
                               focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] transition">
                    @error('nama_lengkap')
                        <p class="text-red-500 text-sm mt-1 error-text">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tempat Lahir --}}
                <div class="flex flex-col gap-2">
                    <label for="tempat_lahir" class="font-medium text-base sm:text-[16px]">
                        Tempat Lahir <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir ?? '') }}" 
                        class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6] 
                               border border-transparent focus:outline-none 
                               focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] transition">
                    @error('tempat_lahir')
                        <p class="text-red-500 text-sm mt-1 error-text">{{ $message }}</p>
                    @enderror

                    </div>

                {{-- Tanggal Lahir --}}
                <div class="flex flex-col gap-2">
                    <label for="tanggal_lahir" class="font-medium text-base sm:text-[16px]">
                        Tanggal Lahir <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                        id="tanggal_lahir"
                        name="tanggal_lahir"
                        value="{{ old(
                            'tanggal_lahir',
                            isset($pendaftaran->tanggal_lahir)
                                ? \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('Y-m-d')
                                : ''
                        ) }}"
                        class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6] 
                                border border-transparent focus:outline-none 
                                focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] transition">

                    @error('tanggal_lahir')
                        <p class="text-red-500 text-sm mt-1 error-text">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenis Kelamin --}}
                <div class="flex flex-col gap-2">
                    <label for="jenis_kelamin" class="font-medium text-base sm:text-[16px]">
                        Jenis Kelamin <span class="text-red-500">*</span>
                    </label>

                    <select id="jenis_kelamin" name="jenis_kelamin" 
                            class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6] 
                                border border-transparent focus:outline-none 
                                focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] transition">

                        @php
                            $jk = old('jenis_kelamin', $pendaftaran->jenis_kelamin ?? '');
                        @endphp

                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki" {{ $jk == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $jk == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                    <p class="text-red-500 text-sm error-text">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Jenjang --}}
                <div class="flex flex-col gap-2">
                    <label for="jenjang" class="font-medium text-base sm:text-[16px]">
                        Pilih Jenjang <span class="text-red-500">*</span>
                    </label>

                    <select id="jenjang" name="jenjang" 
                            class="w-full h-[48px] sm:h-[52px] px-4 rounded-lg bg-[#F6F6F6] 
                                border border-transparent focus:outline-none 
                                focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] transition">

                        @php
                            $jenjang = old('jenjang', $pendaftaran->jenjang ?? '');
                        @endphp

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
                    @error('jenjang')
                    <p class="text-red-500 text-sm error-text">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="flex flex-col gap-2">
                    <label for="alamat" class="font-medium text-base sm:text-[16px]">
                        Alamat <span class="text-red-500">*</span>
                    </label>

                    <textarea id="alamat" name="alamat" 
                        class="w-full h-[120px] sm:h-[150px] px-4 py-3 rounded-lg bg-[#F6F6F6] 
                            border border-transparent focus:outline-none 
                            focus:border-[#72BF78] focus:ring-2 focus:ring-[#72BF78] transition">{{ old('alamat', $pendaftaran->alamat ?? '') }}</textarea>
                    @error('alamat')
                    <p class="text-red-500 text-sm error-text">{{ $message }}</p>
                    @enderror        
                </div>


                {{-- BUTTONS --}}
                <div class="flex flex-col sm:flex-row gap-4 mt-6 justify-end">
                    <x-menu-button 
                    href="{{ route('landing') }}" 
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
            if (errorText) {
                errorText.remove();
            }
        }
    });
    </script>

</body>
</html>
