{{--
    JRB lockup. Uses public/images/jrb-logo.png (or jrb-logo-white.png when $onDark) if present,
    otherwise draws a green "JRB" tile.
    Props: subtitle (second line), onDark (white text/logo for the green login panel).
--}}
@props(['subtitle' => null, 'onDark' => false])
@php
    $logoFile = $onDark ? 'images/jrb-logo-white.png' : 'images/jrb-logo.png';
    $hasLogo = file_exists(public_path($logoFile));
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex min-w-0 items-center gap-3 my-10']) }}>
    @if ($hasLogo)
        <img src="{{ asset($logoFile) }}" alt="" class="h-10 w-auto ">
    @else
        <!-- <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-sm font-bold tracking-tight {{ $onDark ? 'bg-white text-jrb' : 'bg-jrb text-white' }}">JRB</span> -->
    @endif
    <span class="min-w-0 leading-tight">
        <span class="block text-sm font-semibold {{ $onDark ? 'text-white' : 'text-gray-900 dark:text-white' }}"></span>
        @if ($subtitle)
            <span class="hidden text-xs sm:block {{ $onDark ? 'text-white/70' : 'text-gray-500 dark:text-gray-400' }}">{{ $subtitle }}</span>
        @endif
    </span>
</span>