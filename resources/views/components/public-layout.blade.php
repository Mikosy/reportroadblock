@props(['title' => 'Report an illegal roadblock'])
@php
    $phone = config('jrb.contact.phone');
    $email = config('jrb.contact.email');
    $hasHero = isset($hero) && ! $hero->isEmpty();
    $navLink = 'rounded-lg px-2.5 py-2 text-sm font-medium transition sm:px-3';
    $onReport = request()->routeIs('report.*');
    $onStatus = request()->routeIs('status.*');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }} | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Public portal is light only: no theme script here on purpose. --}}
<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
    <header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4">
            <a href="{{ route('report.create') }}" class="min-w-0 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-jrb" aria-label="Joint Revenue Board, home">
                <x-brand subtitle="" />
            </a>

            <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                <nav class="flex items-center gap-0.5" aria-label="Main">
                    <a href="{{ route('report.create') }}" @class([$navLink, 'bg-jrb-light text-jrb-dark' => $onReport, 'text-gray-600 hover:bg-gray-100' => ! $onReport]) @if($onReport) aria-current="page" @endif>Report</a>
                    <a href="{{ route('status.form') }}" @class([$navLink, 'bg-jrb-light text-jrb-dark' => $onStatus, 'text-gray-600 hover:bg-gray-100' => ! $onStatus]) @if($onStatus) aria-current="page" @endif>
                        <span class="sm:hidden">Status</span><span class="hidden sm:inline">Check status</span>
                    </a>
                </nav>

                @if ($phone)
                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn-secondary !min-h-[2.5rem] hidden md:inline-flex">
                        <svg class="h-4 w-4 text-jrb" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        {{ $phone }}
                    </a>
                @endif
            </div>
        </div>
    </header>

    @if ($hasHero)
        <section class="bg-jrb text-white">
            <div class="mx-auto max-w-6xl px-4 pb-16 pt-10 sm:pb-20 sm:pt-14">
                {{ $hero }}
            </div>
        </section>
    @endif

    <main @class([
        'mx-auto w-full max-w-6xl flex-1 px-4 pb-12',
        'relative z-10 -mt-10 sm:-mt-12' => $hasHero,
        'pt-8 sm:pt-12' => ! $hasHero,
    ])>
        {{ $slot }}
    </main>

    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 text-sm text-gray-600 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr]">
            <div class="max-w-sm">
                <x-brand />
                <p class="mt-4">Report illegal roadblocks and unauthorised collections. Every report is reviewed by JRB staff.</p>
            </div>

            <div>
                <p class="font-semibold text-gray-900">JRB Contact Centre</p>
                <ul class="mt-3 space-y-2">
                    @if ($phone)
                        <li><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex min-h-[2rem] items-center hover:text-jrb hover:underline">{{ $phone }}</a></li>
                    @endif
                    @if ($email)
                        <li><a href="mailto:{{ $email }}" class="inline-flex min-h-[2rem] items-center break-all hover:text-jrb hover:underline">{{ $email }}</a></li>
                    @endif
                    @if (! $phone && ! $email)
                        <li class="text-gray-400">Contact details coming soon.</li>
                    @endif
                </ul>
            </div>

            <div>
                <p class="font-semibold text-gray-900">Links</p>
                <ul class="mt-3 space-y-2">
                    <li><a href="{{ route('report.create') }}" class="inline-flex min-h-[2rem] items-center hover:text-jrb hover:underline">Report a roadblock</a></li>
                    <li><a href="{{ route('status.form') }}" class="inline-flex min-h-[2rem] items-center hover:text-jrb hover:underline">Check report status</a></li>
                    <li><a href="{{ route('login') }}" class="inline-flex min-h-[2rem] items-center hover:text-jrb hover:underline">Staff login</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-100">
            <p class="mx-auto max-w-6xl px-4 py-4 text-xs text-gray-500">&copy; {{ now()->year }} Joint Revenue Board</p>
        </div>
    </footer>
</body>
</html>