<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Console</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">Global search</span>
                </div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                    Search results
                </h1>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    @if ($q !== '')
                        Showing matches for <span class="font-semibold text-gray-800 dark:text-gray-200">"{{ $q }}"</span> across cases and intakes.
                    @else
                        Search by case number, intake reference, vehicle plate, reporter name, or office.
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('staff.cases.index') }}" class="btn-secondary text-xs sm:text-sm">
                    <span>All cases</span>
                </a>
                <a href="{{ route('staff.intakes.index') }}" class="btn-secondary text-xs sm:text-sm">
                    <span>Intake log</span>
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Search bar card --}}
    <form method="GET" action="{{ route('staff.search') }}" class="card mb-6 flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-[220px]">
            <input type="search"
                   name="q"
                   value="{{ $q }}"
                   placeholder="Search case number (RBC-...), reference (JRB-...), plate, reporter..."
                   class="field mt-0 pl-9 text-sm"
                   autofocus>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <button type="submit" class="btn-primary text-xs sm:text-sm">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <span>Search</span>
        </button>
        @if ($q !== '')
            <a href="{{ route('staff.search') }}" class="btn-secondary text-xs sm:text-sm">Clear</a>
        @endif
    </form>

    @if (mb_strlen($q) < 2)
        <div class="card py-12 text-center">
            <div class="mx-auto flex max-w-sm flex-col items-center">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <p class="mt-3 text-sm font-semibold text-gray-900 dark:text-white">
                    {{ $q === '' ? 'Enter a search term to begin' : 'Type at least 2 characters to search' }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Try searching by case number, intake reference, vehicle plate, or reporter name.
                </p>
            </div>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Matching Cases --}}
            <section class="card space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="card-title">Cases</h2>
                            <p class="card-hint">Matching roadblock cases</p>
                        </div>
                    </div>
                    <span class="pill">{{ number_format($cases->count()) }}</span>
                </div>

                <div class="divide-y divide-gray-100 dark:divide-ink-700">
                    @forelse ($cases as $caseItem)
                        <a href="{{ route('staff.cases.show', $caseItem) }}"
                           class="group block py-3 transition hover:bg-gray-50/70 dark:hover:bg-ink-800/50 rounded-lg px-2 -mx-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-gray-900 group-hover:text-jrb dark:text-white dark:group-hover:text-jrb-bright">
                                    {{ $caseItem->case_number }}
                                </span>
                                <span class="pill">{{ ucfirst($caseItem->status->value ?? $caseItem->status) }}</span>
                            </div>
                            <p class="mt-1 text-xs text-gray-600 dark:text-gray-300">
                                {{ Str::headline($caseItem->case_type) }}
                                @if ($caseItem->state)
                                    &middot; {{ $caseItem->state->name }}
                                @endif
                                @if ($caseItem->office)
                                    &middot; {{ $caseItem->office->name }}
                                @endif
                            </p>
                            @if ($caseItem->intake)
                                <p class="mt-0.5 text-[11px] text-gray-400">
                                    Intake: {{ $caseItem->intake->reference }}
                                    @if ($caseItem->intake->vehicle_plate)
                                        &middot; Plate: {{ strtoupper($caseItem->intake->vehicle_plate) }}
                                    @endif
                                </p>
                            @endif
                        </a>
                    @empty
                        <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                            No matching cases found.
                        </p>
                    @endforelse
                </div>
            </section>

            {{-- Matching Intakes --}}
            <section class="card space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="card-title">Intakes</h2>
                            <p class="card-hint">Matching incoming reports</p>
                        </div>
                    </div>
                    <span class="pill">{{ number_format($intakes->count()) }}</span>
                </div>

                <div class="divide-y divide-gray-100 dark:divide-ink-700">
                    @forelse ($intakes as $intakeItem)
                        <a href="{{ route('staff.intakes.show', $intakeItem) }}"
                           class="group block py-3 transition hover:bg-gray-50/70 dark:hover:bg-ink-800/50 rounded-lg px-2 -mx-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-gray-900 group-hover:text-jrb dark:text-white dark:group-hover:text-jrb-bright">
                                    {{ $intakeItem->reference }}
                                </span>
                                <span class="pill">{{ ucfirst($intakeItem->status->value) }}</span>
                            </div>
                            <p class="mt-1 text-xs text-gray-600 dark:text-gray-300">
                                {{ $intakeItem->reporter_name }}
                                @if ($intakeItem->state)
                                    &middot; {{ $intakeItem->state->name }}
                                @endif
                                @if ($intakeItem->vehicle_plate)
                                    &middot; Plate: <span class="uppercase">{{ $intakeItem->vehicle_plate }}</span>
                                @endif
                            </p>
                            <p class="mt-0.5 line-clamp-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $intakeItem->description }}
                            </p>
                        </a>
                    @empty
                        <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                            No matching intakes found.
                        </p>
                    @endforelse
                </div>
            </section>
        </div>
    @endif
</x-app-layout>