<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'JRB') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        {{-- Apply saved theme before paint to avoid a flash. --}}
        <script>
            try {
                if (localStorage.getItem('theme') === 'dark' || (! ('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="grid min-h-screen grid-rows-[auto_1fr] lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:grid-rows-1">
            {{-- Brand panel --}}
            <aside class="flex flex-col justify-between bg-jrb px-6 py-6 text-white sm:px-10 lg:py-10">
                <a href="{{ route('report.create') }}" class="w-fit rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <x-brand :on-dark="true" subtitle="Enforcement console" />
                </a>

                <div class="hidden max-w-md lg:block">
                    <h1 class="text-3xl font-semibold leading-tight">Review reports. Route cases. Meet the SLA.</h1>
                    <p class="mt-4 text-white/80">
                        Staff sign in here to triage roadblock reports from the public, turn valid ones into cases, and send them to the right state office.
                    </p>
                </div>

                <p class="hidden text-sm text-white/60 lg:block">Authorised JRB staff only.</p>
            </aside>

            {{-- Form side --}}
            <main class="relative flex items-center justify-center bg-gray-50 px-6 py-10 dark:bg-ink-950 sm:px-10">
                <x-theme-toggle class="absolute right-4 top-4" />

                <div class="w-full max-w-sm">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>