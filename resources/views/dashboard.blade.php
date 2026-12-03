<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">Dashboard</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-jrb-light px-2.5 py-0.5 text-xs font-medium text-jrb-dark dark:bg-jrb/20 dark:text-jrb-bright">
                        <span class="h-1.5 w-1.5 rounded-full bg-jrb dark:bg-jrb-bright"></span>
                        Command &amp; Control
                    </span>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Welcome back, <span class="font-medium text-gray-700 dark:text-gray-200">{{ Auth::user()->name }}</span>. Here is the live operational overview.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (Route::has('staff.intakes.create'))
                    <a href="{{ route('staff.intakes.create') }}" class="btn-primary text-xs sm:text-sm">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Record intake</span>
                    </a>
                @endif
                <a href="{{ route('report.create') }}" class="btn-secondary text-xs sm:text-sm" target="_blank" rel="noopener">
                    Public form
                </a>
                <a href="{{ route('status.form') }}" class="btn-secondary text-xs sm:text-sm" target="_blank" rel="noopener">
                    Status lookup
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Top KPI strip --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
        {{-- Triage queue --}}
        <a href="{{ Route::has('staff.intakes.triage') ? route('staff.intakes.triage') : '#' }}"
           class="card group relative flex flex-col justify-between transition hover:border-jrb/50 hover:shadow-sm dark:hover:border-jrb-bright/40">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Triage queue</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                    {{ number_format($triageCount ?? 0) }}
                </p>
                <p class="mt-1 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                    <span>New intakes awaiting review</span>
                    <span class="font-medium text-jrb opacity-0 transition group-hover:opacity-100 dark:text-jrb-bright">&rarr;</span>
                </p>
            </div>
        </a>

        {{-- Open cases --}}
        <a href="{{ Route::has('staff.cases.index') ? route('staff.cases.index') : '#' }}"
           class="card group relative flex flex-col justify-between transition hover:border-jrb/50 hover:shadow-sm dark:hover:border-jrb-bright/40">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Open cases</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                    {{ number_format($openCasesCount ?? 0) }}
                </p>
                <p class="mt-1 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                    <span>Active cases across offices</span>
                    <span class="font-medium text-jrb opacity-0 transition group-hover:opacity-100 dark:text-jrb-bright">&rarr;</span>
                </p>
            </div>
        </a>

        {{-- SLA breached --}}
        <a href="{{ Route::has('staff.cases.index') ? route('staff.cases.index', ['sla' => 'breached']) : '#' }}"
           class="card group relative flex flex-col justify-between transition {{ ($breachedCasesCount ?? 0) > 0 ? 'border-red-200/80 dark:border-red-900/50' : '' }} hover:border-red-300 hover:shadow-sm dark:hover:border-red-800">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">SLA breached</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ ($breachedCasesCount ?? 0) > 0 ? 'bg-red-50 text-red-600 dark:bg-red-950/60 dark:text-red-400' : 'bg-gray-100 text-gray-500 dark:bg-ink-800 dark:text-gray-400' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold tracking-tight {{ ($breachedCasesCount ?? 0) > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white' }}">
                    {{ number_format($breachedCasesCount ?? 0) }}
                </p>
                <p class="mt-1 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                    <span>Active cases past due time</span>
                    <span class="font-medium text-red-600 opacity-0 transition group-hover:opacity-100 dark:text-red-400">&rarr;</span>
                </p>
            </div>
        </a>

        {{-- Opened (last 7 days) --}}
        <div class="card flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Opened (7 days)</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                    {{ number_format($openedLast7DaysCount ?? 0) }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">New cases logged this week</p>
            </div>
        </div>

        {{-- Total intakes --}}
        <a href="{{ Route::has('staff.intakes.index') ? route('staff.intakes.index') : '#' }}"
           class="card group relative flex flex-col justify-between transition hover:border-jrb/50 hover:shadow-sm dark:hover:border-jrb-bright/40">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total intakes</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-600 dark:bg-ink-800 dark:text-gray-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                    {{ number_format($totalIntakesCount ?? 0) }}
                </p>
                <p class="mt-1 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                    <span>All reports received</span>
                    <span class="font-medium text-jrb opacity-0 transition group-hover:opacity-100 dark:text-jrb-bright">&rarr;</span>
                </p>
            </div>
        </a>
    </div>

    {{-- Lower two-column section --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Top 5 states by open cases --}}
        <section class="card lg:col-span-2 flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="card-title">Top 5 states by open cases</h2>
                        <p class="card-hint">Active roadblock cases distributed by state.</p>
                    </div>
                    @if (($unroutedCount ?? 0) > 0)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                            {{ number_format($unroutedCount) }} unrouted
                        </span>
                    @endif
                </div>

                @php
                    $statesCollection = collect($topStates ?? []);
                    $maxOpenCases = max(1, (int) $statesCollection->max('open_cases_count'));
                @endphp

                <div class="mt-5 space-y-4">
                    @forelse ($statesCollection as $index => $row)
                        @php
                            $pct = min(100, round(($row->open_cases_count / $maxOpenCases) * 100));
                        @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-5 w-5 items-center justify-center rounded-md bg-gray-100 text-[11px] font-semibold text-gray-600 dark:bg-ink-800 dark:text-gray-300">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $row->name }}</span>
                                </div>
                                <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                                    {{ number_format($row->open_cases_count) }} {{ Str::plural('open case', $row->open_cases_count) }}
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-ink-800">
                                <div class="h-full rounded-full bg-jrb transition-all duration-300 dark:bg-jrb-bright"
                                     style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-200 py-10 text-center dark:border-ink-700">
                            <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No active cases recorded yet</p>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Open cases will automatically rank by state here.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Console workspace shortcuts --}}
        <section class="card flex flex-col justify-between">
            <div>
                <h2 class="card-title">Console workspace</h2>
                <p class="card-hint">Jump straight into daily intake and case operations.</p>

                <div class="mt-4 divide-y divide-gray-100 text-sm dark:divide-ink-700">
                    @if (Route::has('staff.intakes.create'))
                        <a href="{{ route('staff.intakes.create') }}"
                           class="group flex items-center justify-between py-3 transition hover:text-jrb dark:hover:text-jrb-bright">
                            <div>
                                <p class="font-medium text-gray-900 group-hover:text-jrb dark:text-white dark:group-hover:text-jrb-bright">Record intake</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Log call, SMS, WhatsApp or walk-in</p>
                            </div>
                            <span class="pill">Live</span>
                        </a>
                    @endif

                    @if (Route::has('staff.intakes.triage'))
                        <a href="{{ route('staff.intakes.triage') }}"
                           class="group flex items-center justify-between py-3 transition hover:text-jrb dark:hover:text-jrb-bright">
                            <div>
                                <p class="font-medium text-gray-900 group-hover:text-jrb dark:text-white dark:group-hover:text-jrb-bright">Triage queue</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Review &amp; convert incoming reports</p>
                            </div>
                            <span class="pill">{{ number_format($triageCount ?? 0) }}</span>
                        </a>
                    @endif

                    @if (Route::has('staff.intakes.index'))
                        <a href="{{ route('staff.intakes.index') }}"
                           class="group flex items-center justify-between py-3 transition hover:text-jrb dark:hover:text-jrb-bright">
                            <div>
                                <p class="font-medium text-gray-900 group-hover:text-jrb dark:text-white dark:group-hover:text-jrb-bright">Intake log</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Filter and inspect all recorded intakes</p>
                            </div>
                            <span class="text-xs font-medium text-gray-400 group-hover:text-jrb dark:group-hover:text-jrb-bright">&rarr;</span>
                        </a>
                    @endif

                    <div class="flex items-center justify-between py-3">
                        <div>
                            @if (Route::has('staff.cases.index'))
                                <a href="{{ route('staff.cases.index') }}" class="font-medium text-gray-900 hover:text-jrb dark:text-white dark:hover:text-jrb-bright">Cases &amp; routing</a>
                            @else
                                <p class="font-medium text-gray-900 dark:text-white">Cases &amp; routing</p>
                            @endif
                            <p class="text-xs text-gray-500 dark:text-gray-400">Track SLA timers and office assignments</p>
                        </div>
                        @if (Route::has('staff.cases.index'))
                            <span class="pill">Live</span>
                        @else
                            <span class="text-xs text-gray-400">Next</span>
                        @endif
                    </div>

                    @if (Route::has('staff.offices.index'))
                        <a href="{{ route('staff.offices.index') }}"
                           class="group flex items-center justify-between py-3 transition hover:text-jrb dark:hover:text-jrb-bright">
                            <div>
                                <p class="font-medium text-gray-900 group-hover:text-jrb dark:text-white dark:group-hover:text-jrb-bright">Offices &amp; users</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">State/LGA routing offices &amp; staff roles</p>
                            </div>
                            <span class="text-xs font-medium text-gray-400 group-hover:text-jrb dark:group-hover:text-jrb-bright">&rarr;</span>
                        </a>
                    @endif
                </div>
            </div>
        </section>
    </div>
</x-app-layout>