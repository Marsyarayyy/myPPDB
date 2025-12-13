<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran - PPDB Misbahussudur</title>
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
                Hasil Pendaftaran PPDB
            </h2>
            <p class="italic text-sm sm:text-base font-light">
                Berikut adalah informasi status pendaftaran calon siswa.
            </p>
        </div>

        {{-- DATA --}}
        <div class="w-full border rounded-lg overflow-hidden">
            <table class="w-full text-sm sm:text-base">
                <tbody>
                    <tr class="border-b">
                        <td class="px-4 py-3 font-medium bg-gray-50 w-1/3">
                            No Pendaftaran
                        </td>
                        <td class="px-4 py-3">
                            {{ $pendaftaran->unique_code }}
                        </td>
                    </tr>
                    <tr class="border-b">
                        <td class="px-4 py-3 font-medium bg-gray-50">
                            Nama Lengkap
                        </td>
                        <td class="px-4 py-3">
                            {{ $pendaftaran->nama_lengkap }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-medium bg-gray-50">
                            Status Pendaftaran
                        </td>
                        <td class="px-4 py-3 font-bold
                            {{ $pendaftaran->status == 'Diterima' ? 'text-green-600' :
                               ($pendaftaran->status == 'Ditolak' ? 'text-red-600' : 'text-yellow-600') }}">
                            {{ $pendaftaran->status }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- ACTION --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-end w-full mt-4">

            <x-menu-button  
                href="{{ route('dashboard') }}" 
                variant="default">
                Kembali
            </x-menu-button>


            @if($pendaftaran->status === 'Diterima')
                <a href="{{ route('bukti', $pendaftaran->id) }}"
                   class="px-6 py-3 rounded-lg bg-[#72BF78] text-white font-semibold
                          hover:bg-[#1F9254] transition text-center">
                    Cetak Bukti Pendaftaran
                </a>
            @endif
        </div>

        {{-- INFO --}}
        @if($pendaftaran->status === 'Diproses')
            <p class="text-sm italic text-yellow-600 bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                Bukti pendaftaran hanya dapat dicetak apabila status pendaftaran
                <b>Diterima</b>. Silakan menunggu proses verifikasi dari panitia.
            </p>

        @elseif($pendaftaran->status === 'Ditolak')
            <p class="text-sm italic text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
                Pendaftaran Anda <b>Ditolak</b>.  
                Silakan hubungi admin untuk proses verifikasi lebih lanjut.<br>
                <b>Admin:</b> 0813-7878-6690
            </p>
        @endif

    </div>

</body>
</html>
