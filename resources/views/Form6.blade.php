<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - PPDB SDIT & TKIT Misbahussudur</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 py-10 font-inter">

    <div class="flex flex-col items-center justify-center min-h-screen px-4 sm:px-6 lg:px-8">

        {{-- CARD SUKSES --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-lg p-8 sm:p-10 max-w-md w-full text-center space-y-6">

            {{-- HEADER --}}
            <div class="flex flex-col items-center gap-3">
                <div class="w-16 h-16 rounded-full bg-[#E9F8EA] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#72BF78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-semibold text-[#333]">
                    Selamat! Pendaftaran Berhasil
                </h2>
                <p class="text-gray-600 text-sm sm:text-base max-w-sm">
                    Simpan dan salin nomor registrasi Anda untuk verifikasi lebih lanjut.
                </p>
            </div>

            {{-- NOMOR REGISTRASI --}}
            <div class="relative bg-[#F9FAFB] border border-gray-300 rounded-lg px-6 py-5 flex flex-col items-center gap-2 shadow-sm">
                <span id="unique_key" class="font-mono text-2xl sm:text-3xl text-[#222] select-text">
                    {{ $pendaftaran->unique_code }}
                </span>

                <button 
                    onclick="copyUniqueKey()" 
                    class="flex items-center gap-2 text-sm sm:text-base text-[#72BF78] hover:text-[#5fa566] font-medium transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-2 4h2a2 2 0 012 2v6a2 2 0 01-2 2h-8a2 2 0 01-2-2v-2" />
                    </svg>
                    Salin Nomor
                </button>
            </div>

            {{-- BUTTONS --}}
            <div class="flex flex-col sm:flex-row gap-4 justify-center mt-6">
                <a href="#" 
                   class="flex justify-center items-center w-full sm:w-auto px-6 py-3 bg-[#72BF78] 
                          text-white text-base font-medium rounded-lg hover:bg-[#5fa566] transition">
                    Cetak Registrasi
                </a>
                <x-menu-button 
                    href="{{ route('dashboard') }}" 
                    variant="default" 
                    class="w-full sm:w-auto">
                    Selesai
                </x-menu-button> 
            </div>
        </div>

        {{-- TOAST NOTIFICATION --}}
        <div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-[#72BF78] text-white px-5 py-3 
                             rounded-lg shadow-md text-sm font-medium opacity-0 transition-opacity duration-300">
            ✅ Nomor berhasil disalin
        </div>
    </div>

    {{-- SCRIPT COPY FUNCTION --}}
    <script>
        function copyUniqueKey() {
            const keyText = document.getElementById("unique_key").innerText;
            navigator.clipboard.writeText(keyText);
            
            const toast = document.getElementById("toast");
            toast.classList.remove("opacity-0");
            setTimeout(() => {
                toast.classList.add("opacity-0");
            }, 2000);
        }
    </script>

</body>
</html>
