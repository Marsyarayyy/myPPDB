@props([
    'href' => '#',
    'icon' => null,
    'active' => false,
    'variant' => 'default',  {{-- default | large --}}
    'type' => 'link',        {{-- link | submit --}}
])

@php
    // Ukuran & posisi
    $classes = match($variant) {
        'large' => "flex items-center gap-2.5 px-4 py-1 rounded-[10px] transition-colors duration-200",
        default => "inline-flex items-center justify-center gap-2.5 px-5 py-1 rounded-[10px] transition-colors duration-200",
    };

    // Warna tombol
    if ($variant === 'large') {
        // Large variant --> tetap seperti sebelumnya
        $activeClass = $active
            ? "bg-[#a0d683]"
            : "bg-[#72BF78] hover:bg-[#5fa566]";
    } else {
        // Default variant --> warna khusus yang kamu minta
        $activeClass = $active
            ? "bg-[#72BF78] hover:bg-[#5fa566]"
            : "border border-gray-200 hover:bg-gray-100";
    }

    // Warna teks (HANYA default nonaktif yang abu)
    if ($variant === 'default' && !$active) {
        $textClass = "font-inter font-semibold text-[#929292] leading-9";
    } else {
        $textClass = "font-inter font-semibold text-white leading-9";
    }
@endphp



{{-- MODE SUBMIT --}}
@if($type === 'submit')
<button type="submit" class="{{ $classes }} {{ $activeClass }}">
    @if($icon)
        <img src="{{ Vite::asset($icon) }}" class="w-6 h-6" alt="icon">
    @endif
    <span class="{{ $textClass }}">{{ $slot }}</span>
</button>

{{-- MODE LINK --}}
@else
<a href="{{ $href }}" class="{{ $classes }} {{ $activeClass }}">
    @if($icon)
        <img src="{{ Vite::asset($icon) }}" class="w-6 h-6" alt="icon">
    @endif
    <span class="{{ $textClass }}">{{ $slot }}</span>
</a>
@endif
