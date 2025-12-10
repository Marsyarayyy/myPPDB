<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PPDB Misbahussudur</title>
  @vite('resources/css/app.css')
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="bg-[#72BF78] font-['Inter']">

  <!-- HEADER -->
  <header class="w-full bg-[#72BF78] sticky top-0 z-50 shadow-xl">
    <div class="max-w-screen-2xl mx-auto flex flex-wrap items-center justify-between px-8 py-6">
      <!-- Logo -->
      <div class="flex items-center gap-3">
        <div class="relative w-14 h-14">
          <div class="absolute inset-0 rounded-full bg-white"></div>
          <img src="{{ Vite::asset('resources/img/logo-misbah.png') }}" alt="Logo"
               class="absolute w-[50px] h-[48px] left-[7px] top-[7px]">
        </div>
        <p class="text-white font-extrabold text-xl sm:text-2xl">
          PPDB Misbahussudur
        </p>
      </div>

      <!-- Nav -->
      <nav class="hidden md:flex gap-8">
        @foreach (['Beranda', 'Syarat', 'Panduan', 'Kontak'] as $menu)
          <a href="#"
             class="font-bold text-white text-lg hover:text-[#1F9254] transition transform hover:scale-105">
            {{ $menu }}
          </a>
        @endforeach
      </nav>
    </div>
  </header>

  <!-- HERO SECTION -->
  <section class="w-full flex flex-col-reverse lg:flex-row items-center justify-between max-w-screen-2xl mx-auto px-10 py-16 lg:py-24">
    <div class="flex flex-col gap-6 text-white text-center lg:text-left max-w-2xl">
      <h1 class="font-black text-3xl sm:text-4xl lg:text-5xl leading-snug">
        PPDB ONLINE SDIT & TKIT 2024/2025
      </h1>
      <p class="text-base sm:text-lg">
        Selamat datang, Ayah dan Bunda! <br>
        Yuk, segera daftarkan putra dan putrinya sebagai peserta didik di sekolah kami dengan mengisi formulir pendaftaran.
      </p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center items-center lg:justify-start">
        <a href="/pendaftaran"
           class="bg-white text-[#72BF78] font-bold text-lg px-6 py-3 rounded-lg shadow-md hover:scale-105 transition">
          Daftar Sekarang
        </a>
        <a href="/syarat"
           class="border border-white text-white font-bold text-lg px-6 py-3 rounded-lg hover:bg-white/10 transition">
          Syarat Pendaftaran
        </a>
      </div>
    </div>
    <img src="{{ Vite::asset('resources/img/gambar.png') }}" alt="Gambar Siswa"
         class="w-64 sm:w-80 md:w-[400px] lg:w-[500px] object-contain mb-10 lg:mb-0">
  </section>

  <!-- INFO PENDAFTARAN -->
  <section class="max-w-lg mx-auto text-center bg-white/95 rounded-2xl shadow-xl p-6 mb-12">
    <p class="text-[#929292] font-semibold text-xl">Pendaftaran Dibuka</p>
    <p class="text-[#1F9254] font-bold text-xl sm:text-2xl">1 Agustus - 15 September 2025</p>
  </section>

  <!-- MENU CARDS -->
  <section class="bg-white py-20">
    <div class="max-w-screen-xl mx-auto flex flex-col sm:flex-row justify-center items-center gap-30 px-6">
      
      <!-- Cek Status -->
      <a href="/cek-status"
        class="group flex flex-col items-center justify-center w-64 h-64 sm:w-72 sm:h-72 bg-white rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
        <img src="{{ Vite::asset('resources/img/img-cekstatus.png') }}" alt="Cek Status"
            class="w-38 h-38 object-contain">
        <p class="font-bold text-2xl text-[#72BF78] group-hover:text-[#1F9254] mt-4 text-center">
          Cek Status
        </p>
      </a>

      <!-- Daftar Ulang -->
      <a href="/daftar-ulang"
        class="group flex flex-col items-center justify-center w-64 h-64 sm:w-72 sm:h-72 bg-white rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
        <img src="{{ Vite::asset('resources/img/img-daftarulang.png') }}" alt="Daftar Ulang"
            class="w-28 h-28 object-contain">
        <p class="font-bold text-2xl text-[#72BF78] group-hover:text-[#1F9254] mt-4 text-center">
          Daftar Ulang
        </p>
      </a>

    </div>
  </section>


  <!-- SYARAT PENDAFTARAN -->
  <section class="bg-white py-16 px-6">
    <div class="max-w-screen-2xl mx-auto">
      <h2 class="text-[#1F9254] font-extrabold text-3xl sm:text-4xl mb-8">Syarat Pendaftaran</h2>
      <ul class="space-y-3 text-[#929292] text-base sm:text-lg">
        @php
          $requirements = [
            'Scan Akte Kelahiran',
            'Scan Kartu Keluarga',
            'Scan KTP Ayah & Bunda',
            'Pas Photo Berwarna 3 x 4',
            'Scan Surat Keterangan Berbadan Sehat dari Dokter',
            'Khusus Untuk Siswa Pindahan : Scan Surat Pindah Sekolah',
            'Melunasi Uang DPP Selambatnya Bulan September 2024'
          ];
        @endphp
        @foreach($requirements as $req)
          <li class="flex items-center gap-3">
            <span class="text-[#72BF78] text-xl">&#10003;</span> {{ $req }}
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-[#72BF78] text-white px-6 py-12">
    <div class="max-w-screen-2xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">
      <!-- Logo & Kontak -->
      <div>
        <div class="flex items-center gap-3 mb-4">
          <div class="relative w-16 h-16">
            <div class="absolute inset-0 rounded-full bg-white"></div>
            <img src="{{ Vite::asset('resources/img/logo-misbah2.png') }}" alt="Logo"
                 class="absolute w-[70px] h-[65px] left-[7px] top-[8px]">
          </div>
          <p class="font-bold text-xl">Kontak Kami</p>
        </div>
        <p>Kontak Daycare & PG: <a href="tel:0895704271251" class="underline hover:text-gray-200">0895-7042-71251</a></p>
        <p>Kontak TKIT & SDIT: <a href="tel:089606031234" class="underline hover:text-gray-200">0896-0603-1234</a></p>
      </div>

      <!-- Info Sekolah -->
      <div>
        <p class="font-bold text-xl mb-2">Informasi Sekolah</p>
        <p class="font-bold">Daycare & PG Misbahussudur</p>
        <address class="not-italic text-sm mb-3">
          Perumahan Puri Arsama, Blk. A No.1-2, Jatimulya, Kec. Cilodong, Kota Depok, Jawa Barat
        </address>
        <p class="font-bold">TKIT & SDIT Misbahussudur</p>
        <address class="not-italic text-sm">
          Jl. Perumahan Taman Raya Citayam No.12012 Blok E 4-5/9, Bojonggede, Kabupaten Bogor, Jawa Barat
        </address>
      </div>

      <!-- Sosmed -->
      <div>
        <p class="font-bold text-xl mb-2">Social Media</p>
        <div class="flex gap-3">
          <a href="#"><img src="{{ Vite::asset('resources/img/ig.png') }}" alt="Instagram" class="w-6 h-6 hover:opacity-80"></a>
          <a href="#"><img src="{{ Vite::asset('resources/img/fb.png') }}" alt="Facebook" class="w-6 h-6 hover:opacity-80"></a>
          <a href="#"><img src="{{ Vite::asset('resources/img/yt.png') }}" alt="YouTube" class="w-6 h-6 hover:opacity-80"></a>
        </div>
      </div>
    </div>

    <div class="text-center mt-10 text-sm">
      Dashboard PPDB by Marsyarh ©2025
    </div>
  </footer>

</body>
</html>
