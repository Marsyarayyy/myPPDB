<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pendaftaran - PPDB Misbahussudur</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 font-inter min-h-screen flex items-center justify-center">

    {{-- WRAPPER --}}
    <div
        class="flex flex-col gap-6 bg-white border border-gray-200
               p-6 sm:p-8 rounded-lg shadow-sm
               w-full max-w-3xl">

        {{-- JUDUL --}}
        <div class="space-y-2 w-full">
            <h2 class="text-2xl sm:text-3xl font-semibold leading-tight">
                Cek Status Pendaftaran PPDB
            </h2>
            <p class="italic text-sm sm:text-base font-light">
                Masukkan nomor pendaftaran yang telah diberikan saat mendaftar.
            </p>
        </div>

        {{-- ALERT ERROR --}}
        @if(session('error'))
            <div class="w-full bg-red-100 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- FORM --}}
        <form action="{{ route('hasil') }}" method="POST"
              class="flex flex-col gap-6 w-full">
            @csrf

            {{-- NO PENDAFTARAN --}}
            <div class="flex flex-col gap-2">
                <label class="font-medium text-base">
                    No Pendaftaran <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="unique_code"
                       placeholder="contoh: sd1-2526-001"
                       required
                       class="w-full h-[48px] px-4 rounded-lg bg-[#F6F6F6]
                              border border-transparent focus:outline-none
                              focus:border-[#72BF78] focus:ring-2
                              focus:ring-[#72BF78] transition">
            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col sm:flex-row gap-4 justify-end w-full mt-4">
                <x-menu-button href="{{ route('dashboard') }}" variant="default">
                    Kembali
                </x-menu-button>
                <button type="submit"
                        class="bg-[#72BF78] text-white font-semibold
                               px-8 py-3 rounded-lg
                               hover:bg-[#1F9254] transition">
                    Cek Status
                </button>
                
            </div>
        </form>
    </div>

</body>
</html>
