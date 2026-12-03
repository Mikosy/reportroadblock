@php
    $user = Auth::user();
    $initials = \Illuminate\Support\Str::upper(
        collect(preg_split('/\s+/', trim($user->name)))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('')
    );
@endphp
<header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-gray-200 bg-white px-4 dark:border-ink-700 dark:bg-ink-900 sm:px-6 lg:px-8">
    <div class="flex flex-1 items-center gap-3">
        <button type="button" @click="sidebarOpen = true" class="btn-quiet p-2 lg:hidden" aria-label="Open menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>

        <div class="relative hidden w-full max-w-md sm:block"
             x-data
             @keydown.window.ctrl.k.prevent="$refs.globalSearch.focus()"
             @keydown.window.meta.k.prevent="$refs.globalSearch.focus()">
            <form method="GET" action="{{ route('staff.search') }}">
                <input x-ref="globalSearch"
                       type="search"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Search cases, plates, agents..."
                       aria-label="Global search"
                       class="field mt-0 py-1.5 pl-9 pr-14 text-sm transition focus:ring-2 focus:ring-jrb dark:focus:ring-jrb-bright" />
            </form>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <kbd class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 rounded border border-gray-200 bg-gray-50 px-1.5 py-0.5 text-[11px] font-medium text-gray-500 dark:border-ink-600 dark:bg-ink-800 dark:text-gray-400">
                Ctrl K
            </kbd>
        </div>
    </div>

    <div class="flex items-center gap-1.5">
        <x-theme-toggle />

        {{-- User menu --}}
        <div class="relative ml-1" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
            <button type="button" @click="open = ! open" :aria-expanded="open"
                    class="flex items-center gap-2.5 rounded-lg py-1.5 pl-1.5 pr-2 transition hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-jrb dark:hover:bg-ink-800 dark:focus-visible:ring-jrb-bright">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-jrb-light text-xs font-semibold text-jrb-dark dark:bg-jrb/25 dark:text-jrb-bright">{{ $initials }}</span>
                <span class="hidden text-left leading-tight sm:block">
                    <span class="block text-sm font-medium text-gray-900 dark:text-white">{{ $user->name }}</span>
                    <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</span>
                </span>
                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
            </button>

            <div x-show="open" x-cloak x-transition.opacity.duration.100ms
                 class="absolute right-0 z-30 mt-2 w-56 rounded-xl border border-gray-200 bg-white p-1.5 shadow-lg dark:border-ink-700 dark:bg-ink-800">
                <div class="border-b border-gray-100 px-3 py-2 sm:hidden dark:border-ink-700">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                    <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-ink-700">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-ink-700">Sign out</button>
                </form>
            </div>
        </div>
    </div>
</header>