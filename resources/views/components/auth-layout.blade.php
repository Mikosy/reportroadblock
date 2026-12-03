@props(['title' => 'Staff sign in'])
@php($hasLogo = file_exists(public_path('images/jrb-logo.png')))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-white text-gray-900 antialiased dark:bg-ink-800 dark:text-white">
<div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">

    {{-- Brand panel (desktop only) --}}
    <aside class="relative hidden overflow-hidden bg-jrb text-white lg:flex lg:flex-col lg:justify-between lg:p-12">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/10 via-transparent to-black/30"></div>
        <div class="pointer-events-none absolute inset-0 opacity-60 [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)] bg-[linear-gradient(to_right,rgba(255,255,255,.07)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,.07)_1px,transparent_1px)] bg-[length:48px_48px]"></div>
        <div class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -right-24 h-96 w-96 rounded-full bg-jrb-bright/30 blur-3xl"></div>

        <div class="relative flex items-center gap-3">
            @if ($hasLogo)
                <span class="rounded-xl bg-white p-2 shadow-sm"><img src="{{ asset('images/jrb-logo.png') }}" alt="Joint Revenue Board" class="h-9 w-auto"></span>
            @else
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-lg font-bold text-jrb shadow-sm">JRB</span>
            @endif
            <!-- <span class="text-sm font-medium tracking-wide text-white/90">Joint Revenue Board</span> -->
        </div>

        <div class="relative max-w-md">
            <h1 class="text-4xl font-semibold leading-tight tracking-tight">Reports Engine</h1>
            <p class="mt-4 text-base text-white/80">Record reports, triage them, and follow every case through to resolution.</p>
            <ul class="mt-8 space-y-4 text-sm text-white/90">
                @foreach ([
                    'Log reports from every channel: call, SMS, WhatsApp, web or walk-in.',
                    'Cases routed to the right State and LGA office.',
                    'SLA timers and alerts so nothing stalls.',
                ] as $point)
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/15">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        </span>
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="relative text-xs text-white/60">&copy; {{ date('Y') }} Joint Revenue Board</p>
    </aside>

    {{-- Form panel --}}
    <main class="flex min-h-screen flex-col px-6 py-6 sm:px-10">
        <div class="flex items-center">
            <div class="flex items-center gap-2 lg:hidden">
                @if ($hasLogo)
                    <img src="{{ asset('images/jrb-logo.png') }}" alt="Joint Revenue Board" class="h-9 w-auto">
                @else
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-jrb text-xs font-bold text-white">JRB</span>
                @endif
                <span class="text-sm font-semibold">Enforcement Engine</span>
            </div>

            <button type="button" class="ml-auto rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-jrb dark:text-gray-400 dark:hover:bg-ink-600 dark:hover:text-white dark:focus-visible:ring-jrb-bright"
                    x-data="{ dark: document.documentElement.classList.contains('dark') }"
                    @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); try { localStorage.setItem('theme', dark ? 'dark' : 'light') } catch (e) {}"
                    :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'">
                <svg x-show="!dark" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/></svg>
                <svg x-show="dark" style="display:none" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
            </button>
        </div>

        <div class="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-10">
            {{ $slot }}
        </div>

        <p class="text-center text-xs text-gray-400 lg:hidden">&copy; {{ date('Y') }} Joint Revenue Board</p>
    </main>
</div>
</body>
</html>