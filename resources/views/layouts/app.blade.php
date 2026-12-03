<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'JRB') }}</title>

        @if (file_exists(public_path('images/jrb-favicon.png')))
            <link rel="icon" type="image/png" href="{{ asset('images/jrb-favicon.png') }}">
        @else
            <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230a6b3a'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Inter,Arial,sans-serif' font-weight='700' font-size='24'%3EJRB%3C/text%3E%3C/svg%3E">
        @endif

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <script>
            try {
                if (localStorage.getItem('theme') === 'dark' || (! ('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-50 text-gray-900 antialiased dark:bg-ink-950 dark:text-gray-100">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:flex">
            {{-- Mobile sidebar backdrop --}}
            <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
                 class="fixed inset-0 z-30 bg-black/40 lg:hidden" aria-hidden="true"></div>

            {{-- Left sidebar --}}
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                   class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col border-r border-gray-200 bg-white transition-transform duration-150 ease-out dark:border-ink-700 dark:bg-ink-900 lg:static lg:translate-x-0">
                <div class="flex h-16 my-3 mx-auto items-center justify-between border-b border-gray-100 px-4 dark:border-ink-700">
                    <a href="{{ route('dashboard') }}" class="rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-jrb dark:focus-visible:ring-jrb-bright">
                        <x-brand />
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="btn-quiet p-2 lg:hidden" aria-label="Close sidebar">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                {{-- Workspace switcher pill --}}
                <div class="px-3 pt-3">
                    <div class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50/70 px-3 py-2 dark:border-ink-700 dark:bg-ink-800">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-jrb text-xs font-semibold text-white">CC</span>
                            <div class="min-w-0 leading-tight">
                                <p class="truncate text-xs font-semibold text-gray-900 dark:text-white">Command &amp; Control</p>
                                <p class="truncate text-[11px] text-gray-500 dark:text-gray-400">Intake · All channels</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" /></svg>
                    </div>
                </div>

                {{-- Sidebar nav --}}
                <div class="flex-1 overflow-y-auto px-3 py-4">
                    @include('layouts.navigation')
                </div>

                <div class="border-t border-gray-100 p-3 dark:border-ink-700">
                    <a href="{{ route('report.create') }}" target="_blank" rel="noopener"
                       class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-ink-800">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>Public report portal</span>
                    </a>
                </div>
            </aside>

            {{-- Right column: top bar + content --}}
            <div class="flex min-w-0 flex-1 flex-col">
                @include('layouts.topbar')

                @isset($header)
                    <header class="border-b border-gray-200 bg-white dark:border-ink-700 dark:bg-ink-900">
                        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>