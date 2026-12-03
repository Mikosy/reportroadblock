<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Console</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">Intake log</span>
                </div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900 dark:text-white">Intake log</h1>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    Browse, filter, and inspect all incoming roadblock and tax collection intakes across channels.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (Route::has('staff.intakes.triage'))
                    <a href="{{ route('staff.intakes.triage') }}" class="btn-secondary text-xs sm:text-sm">
                        <svg class="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Triage queue</span>
                    </a>
                @endif
                <a href="{{ route('staff.intakes.create') }}" class="btn-primary text-xs sm:text-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Record intake</span>
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 flex items-center gap-2.5 rounded-xl border border-jrb/30 bg-jrb-light px-4 py-3 text-sm text-jrb-dark dark:bg-jrb/20 dark:text-jrb-bright">
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @php
        $hasActiveFilters = collect($filters ?? [])->filter(fn ($v) => filled($v))->isNotEmpty();
    @endphp

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('staff.intakes.index') }}" class="card mb-6 space-y-4">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-gray-100 text-gray-600 dark:bg-ink-800 dark:text-gray-300">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </span>
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">Filter intakes</span>
            </div>
            @if ($hasActiveFilters)
                <span class="inline-flex items-center gap-1 rounded-full bg-jrb-light px-2.5 py-0.5 text-xs font-medium text-jrb-dark dark:bg-jrb/20 dark:text-jrb-bright">
                    Filters active
                </span>
            @endif
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5 items-end">
            <div>
                <label for="channel" class="label text-xs">Channel</label>
                <select id="channel" name="channel" class="field mt-1 py-1.5 text-sm">
                    <option value="">All channels</option>
                    @foreach ($channels as $ch)
                        <option value="{{ $ch->value }}" @selected(($filters['channel'] ?? '') === $ch->value)>
                            {{ ucfirst($ch->value) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="state_id" class="label text-xs">State</label>
                <select id="state_id" name="state_id" class="field mt-1 py-1.5 text-sm">
                    <option value="">All states</option>
                    @foreach ($states as $st)
                        <option value="{{ $st->id }}" @selected((string) ($filters['state_id'] ?? '') === (string) $st->id)>
                            {{ $st->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="from" class="label text-xs">From date</label>
                <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}" class="field mt-1 py-1.5 text-sm">
            </div>

            <div>
                <label for="to" class="label text-xs">To date</label>
                <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}" class="field mt-1 py-1.5 text-sm">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="btn-primary py-1.5 min-h-[2.25rem] text-xs sm:text-sm flex-1">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Filter</span>
                </button>
                <a href="{{ route('staff.intakes.index') }}" class="btn-secondary py-1.5 min-h-[2.25rem] text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Reset</span>
                </a>
            </div>
        </div>
    </form>

    {{-- Intakes table --}}
    <div class="card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-ink-700 text-sm">
                <thead class="bg-gray-50/90 dark:bg-ink-800/90 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3.5">Reference</th>
                        <th class="px-4 py-3.5">Channel</th>
                        <th class="px-4 py-3.5">State</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Case</th>
                        <th class="px-4 py-3.5">Received</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-ink-700/80">
                    @forelse ($intakes as $intake)
                        <tr class="transition hover:bg-gray-50/70 dark:hover:bg-ink-800/50">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <a href="{{ route('staff.intakes.show', $intake) }}"
                                   class="font-semibold text-gray-900 hover:text-jrb dark:text-white dark:hover:text-jrb-bright">
                                    {{ $intake->reference }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-700 dark:text-gray-300">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-jrb dark:bg-jrb-bright"></span>
                                    {{ ucfirst($intake->channel->value) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-700 dark:text-gray-300">
                                {{ $intake->state?->name ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="pill">{{ ucfirst($intake->status->value) }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs">
                                @if ($intake->case)
                                    @if (Route::has('staff.cases.show'))
                                        <a href="{{ route('staff.cases.show', $intake->case) }}"
                                           class="inline-flex items-center gap-1 rounded-md bg-gray-100 px-2 py-1 font-medium text-gray-800 hover:bg-jrb-light hover:text-jrb-dark dark:bg-ink-800 dark:text-gray-200 dark:hover:bg-jrb/20 dark:hover:text-jrb-bright">
                                            <span>{{ $intake->case->case_number }}</span>
                                            <span>&rarr;</span>
                                        </a>
                                    @else
                                        <span class="rounded-md bg-gray-100 px-2 py-1 font-medium text-gray-800 dark:bg-ink-800 dark:text-gray-200">
                                            {{ $intake->case->case_number }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-gray-400 dark:text-gray-500">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">
                                {{ $intake->received_at?->format('Y-m-d H:i') ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right text-xs">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('staff.intakes.show', $intake) }}"
                                       class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 font-medium text-gray-700 transition hover:bg-gray-100 hover:text-jrb dark:text-gray-300 dark:hover:bg-ink-800 dark:hover:text-jrb-bright">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Show</span>
                                    </a>
                                    <a href="{{ route('staff.intakes.edit', $intake) }}"
                                       class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 font-medium text-gray-700 transition hover:bg-gray-100 hover:text-jrb dark:text-gray-300 dark:hover:bg-ink-800 dark:hover:text-jrb-bright">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-100 text-gray-400 dark:bg-ink-800 dark:text-gray-500">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                    </span>
                                    <p class="mt-3 text-sm font-medium text-gray-900 dark:text-white">No intakes match the selected filters</p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        Try clearing or adjusting your channel, state, or date filters.
                                    </p>
                                    @if ($hasActiveFilters)
                                        <a href="{{ route('staff.intakes.index') }}" class="btn-secondary mt-4 py-1.5 text-xs">
                                            Reset filters
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $intakes->links() }}
    </div>
</x-app-layout>