<aside class="w-[301px] bg-primary text-white min-h-screen fixed left-0 top-0">
<div class="h-[95px] flex items-center gap-3 px-3 border-b border-white">
<div class="w-14 h-12 bg-contain bg-center" 
     style="background-image: url('{{ Vite::asset('resources/img/logo-misbah.png') }}')">
</div>
<div>
<div class="font-semibold text-[20px]">PPDB Misbahussudur</div>
</div>
</div>


<div class="p-4 space-y-2 mt-4">

    <!-- Large -->
    <x-menu-button 
        href="{{ route('admin.dashboard') }}" 
        icon="resources/img/logo-home.png" 
        variant="large"
        :active="request()->routeIs('admin.dashboard')" >
        Dashboard
    </x-menu-button>
    <x-menu-button 
        href="{{ route('admin.dataPendaftar') }}" 
        icon="resources/img/logo-dashboardUser.png" 
        variant="large" 
        :active="request()->routeIs('admin.dataPendaftar')">
        Data Pendaftaran
    </x-menu-button>
    <x-menu-button 
        href="{{ route('admin.daftarUlang') }}" 
        icon="resources/img/logo-papan.png" 
        variant="large" 
        :active="request()->routeIs('admin.daftarUlang')">
        Siswa Daftar Ulang 
    </x-menu-button>
    <x-menu-button 
        href="{{ route('admin.dataMaster') }}" 
        icon="resources/img/logo-task.png" 
        variant="large" 
        :active="request()->routeIs('admin.dataMaster')">
        Data Master
    </x-menu-button>
</div>


</aside>


{{-- spacer to allow content to the right of fixed sidebar --}}
<div class="w-[301px] flex-shrink-0"></div>