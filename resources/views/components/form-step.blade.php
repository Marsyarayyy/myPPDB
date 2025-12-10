@props([
  'title' => '',
  'active' => false,
  'icon' => ''   
])

@php
$state = $active
    ? 'text-[#72BF78] font-bold'
    : 'text-black font-semibold';
@endphp

<div class="flex flex-row items-center gap-2">
    <div class="flex items-center gap-2 cursor-pointer">
        {{-- Icon (PNG/JPG dari resources/img/logo-*) --}}
        @if ($icon)
            <div class="w-6 h-6 flex items-center justify-center">
                <img src="{{ Vite::asset($icon) }}" alt="{{ $title }}" class="w-6 h-6 object-contain" />
            </div>
        @endif

        {{-- Label --}}
        <span class="font-inter text-[18px] leading-6 {{ $state }}">
            {{ $title }}
        </span>
    </div>
</div>
