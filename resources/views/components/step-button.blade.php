@props([
    'title' => '',
    'active' => false,
    'icon' => ''
])

@php
    // Layout dasar
    $wrapW    = 'w-[160px] h-10'; 
    $labelW   = 'flex-1'; 
    $iconSize = 'w-8 h-8'; 
    $base     = 'flex items-center gap-3 justify-center rounded-md';

    // Warna teks & icon sesuai status active
    $state = $active
        ? 'text-[#72BF78] font-bold'
        : 'text-gray-500 font-semibold';

    $iconColor = $active
        ? 'text-[#72BF78]'
        : 'text-[#929292]';
@endphp

<div class="flex flex-row items-center">
    <div class="relative {{ $wrapW }} {{ $base }}">
        {{-- ICON --}}
        <div class="flex items-center justify-center {{ $iconSize }} shrink-0 rounded {{ $iconColor }}">
            {!! file_get_contents(resource_path('svg/' . $icon . '.svg')) !!}
        </div>

        {{-- LABEL --}}
        <div class="{{ $labelW }} flex items-center justify-center">
            <span class="font-inter text-[18px] leading-6 text-center {{ $state }}">
                {{ $title }}
            </span>
        </div>
    </div>
</div>
