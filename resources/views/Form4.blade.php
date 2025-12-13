<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Biaya Pendaftaran - PPDB SDIT & TKIT Misbahussudur</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 py-10 font-inter">

    <div class="space-y-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- STEP NAVIGATION --}}
        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-center font-[Inter]">
            <x-form-step title="Biodata Peserta" />
            <x-form-step title="Biodata Orang Tua" icon="resources/img/arrow-right.png" />
            <x-form-step title="Upload Berkas" icon="resources/img/arrow-right.png" />
            <x-form-step title="Upload Biaya Formulir" :active="true" icon="resources/img/arrow-right.png" />
        </div>

        {{-- FORM WRAPPER --}}
        <div class="flex flex-col items-start gap-6 bg-white border border-gray-200 
                    p-6 sm:p-8 rounded-lg shadow-sm font-inter mx-auto 
                    w-full max-w-3xl lg:max-w-4xl">

            {{-- Judul --}}
            <div class="space-y-2">
                <h2 class="text-2xl sm:text-3xl font-semibold leading-tight">
                    Upload Bukti Biaya Pendaftaran
                </h2>
                <p class="italic text-sm sm:text-base font-light">
                    *Untuk melanjutkan pendaftaran, Anda dikenakan biaya sebesar Rp.350.000.
                </p>
            </div>

            {{-- FORM --}}
            <form method="POST" action="{{ route('form4.store', $pendaftaran->id) }}" enctype="multipart/form-data" class="flex flex-col gap-8 w-full items-center">
                @csrf

                {{-- Deskripsi Pembayaran --}}
                <p class="text-center text-base sm:text-lg font-semibold text-black leading-relaxed">
                    Silakan melakukan pembayaran sejumlah 
                    <span class="text-[#72BF78]">Rp.350.000</span> 
                    dan unggah bukti transfer di bawah ini:
                </p>

                {{-- FRAME UPLOAD --}}
                <div class="w-full max-w-md flex flex-col items-center gap-6">

                    <div 
                        id="upload_frame"
                        class="relative w-full h-56 sm:h-64 bg-white border-2 border-dashed border-gray-300 
                            rounded-lg flex flex-col justify-center items-center gap-3 px-4
                            hover:border-[#72BF78] transition cursor-pointer text-center"
                        onclick="document.getElementById('bukti_pembayaran').click()">

                        {{-- ICON --}}
                        <div id="upload_icon"
                            class="w-10 h-10 flex justify-center items-center rounded-full bg-[#F6F6F6] 
                                bg-center bg-no-repeat bg-contain" 
                            style="background-image: url('{{ Vite::asset('resources/img/logo-upload.png') }}');">
                        </div>

                        {{-- TEKS DEFAULT --}}
                        <p id="upload_text_main" class="text-sm sm:text-base text-black font-medium">
                            Unggah Bukti Pembayaran Biaya Pendaftaran
                        </p>
                        <p id="upload_text_sub" class="text-xs text-gray-500">
                            Klik atau letakkan file di sini
                        </p>

                        {{-- NAMA FILE (HANYA MUNCUL SETELAH MEMILIH FILE) --}}
                        <p id="file_name_display" 
                        class="hidden text-sm text-gray-700 font-medium mt-2 truncate w-4/5">
                        </p>

                        {{-- Hidden Input --}}
                        <input 
                            type="file" 
                            id="bukti_pembayaran" 
                            name="bukti_pembayaran" 
                            accept=".jpg,.jpeg,.png"
                            class="hidden"
                            onchange="updateFileName('bukti_pembayaran')"
                            required
                        >
                    </div>

                    {{-- Nama File --}}
                    <span id="bukti_pembayaran_text" class="text-sm text-gray-400 text-center truncate w-full px-2">
                        Pilih file (JPG/PNG, max 2MB)
                    </span>

                    {{-- Tombol Upload --}}
                    <x-menu-button href="{{ route('form3', $pendaftaran->id) }}" variant="default" class="w-full sm:w-auto">
                        Kembali
                    </x-menu-button>
                    <button type="submit"
                        class="flex items-center justify-center w-full sm:w-[450px] h-11 
                               bg-[#72BF78] text-white font-medium text-base rounded-lg 
                               hover:bg-[#5fa566] transition">
                        Unggah
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script Update File Name --}}
    <script>
        function updateFileName(id) {
            const input = document.getElementById(id);
            const fileDisplay = document.getElementById("file_name_display");

            const defaultMain = document.getElementById("upload_text_main");
            const defaultSub = document.getElementById("upload_text_sub");
            const icon = document.getElementById("upload_icon");

            if (input.files.length > 0) {
                const filename = input.files[0].name;

                // Hide default UI
                defaultMain.classList.add("hidden");
                defaultSub.classList.add("hidden");
                icon.classList.add("hidden");

                // Show filename
                fileDisplay.textContent = filename;
                fileDisplay.classList.remove("hidden");
            } else {
                // Reset ke default
                defaultMain.classList.remove("hidden");
                defaultSub.classList.remove("hidden");
                icon.classList.remove("hidden");

                fileDisplay.classList.add("hidden");
                fileDisplay.textContent = "";
            }
        }
    </script>


</body>
</html>
