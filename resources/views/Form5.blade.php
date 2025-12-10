@extends('layouts.app')

@section('content')
<div class="space-y-10">

    {{-- FORM WRAPPER --}}
    <div class="flex flex-col items-start gap-[30px] h-auto bg-white border border-gray-200 p-8 rounded-lg shadow-sm font-inter">
        <div class="gap-[10px]"> 
            {{-- Judul --}}
            <h2 class="text-[30px] font-semibold leading-[48px]">
               Upload Biaya Daftar Ulang
            </h2>
        </div>
        
        {{-- FORM --}}
        <div class="w-full flex justify-center">
            <form action="#" method="POST">
                @csrf

                <div class="flex flex-col items-center gap-10 w-[577px] h-[491px] font-inter">

                    {{-- Deskripsi Pembayaran --}}
                    <p class="w-[577px] h-[48px] text-center text-[20px] font-semibold text-black">
                        Silahkan Melakukan Pembayaran Daftar Ulang Sejumlah <span class="text-[#72BF78]">Rp.xxx.xxx</span> 
                        dan Mengunggah Bukti Transfer dibawah ini:
                    </p>

                    {{-- Frame Upload --}}
                    <div class="flex flex-col items-start gap-[15px] w-[450px] h-[403px]">

                        {{-- Label --}}
                        <div class="flex flex-col items-start gap-[10px] w-[450px]">

                            {{-- Upload Box --}}
                            <div class="relative w-[450px] h-[250px] bg-white border-2 border-dashed border-gray-300 rounded-[5px] 
                                        flex flex-col justify-center items-center gap-3 hover:border-[#72BF78] transition"
                                onclick="document.getElementById('bukti_pembayaran').click()">

                                {{-- Icon Upload --}}
                                <div 
                                    class="w-[32px] h-[32px] flex justify-center items-center rounded-full bg-[#F6F6F6] 
                                        bg-center bg-no-repeat bg-contain" 
                                    style="background-image: url('{{ Vite::asset('resources/img/logo-upload.png') }}');">
                                </div>

                                <p class="text-[16px] text-center text-black">Unggah Bukti Pembayaran Biaya Pendaftaran</p>
                                <p class="text-[12px] text-center text-gray-500">Klik atau letakkan file disini</p>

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
                        </div>

                        {{-- Tombol Upload --}}
                        <button type="submit"
                            class="flex items-center justify-center w-[450px] h-[42px] bg-[#72BF78] 
                                text-white font-medium text-[16px] rounded-[10px] hover:bg-[#5fa566] transition">
                            Unggah
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection