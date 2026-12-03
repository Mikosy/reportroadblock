<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Console</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">Cases</span>
                </div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900 dark:text-white">Roadblock cases</h1>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    Track routed cases, SLA deadlines, office assignments, and resolutions.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('staff.intakes.triage') }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Triage queue</span>
                </a>
                <a href="{{ route('staff.cases.create') }}" class="btn-primary text-xs sm:text-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>New case</span>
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

    <form method="GET" action="{{ route('staff.cases.index') }}" class="card mb-6 space-y-4">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-gray-100 text-gray-600 dark:bg-ink-800 dark:text-gray-300">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </span>
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">Filter cases</span>
            </div>
            @if ($hasActiveFilters)
                <span class="rounded-full bg-jrb-light px-2.5 py-0.5 text-xs font-medium text-jrb-dark dark:bg-jrb/20 dark:text-jrb-bright">
                    Filters active
                </span>
            @endif
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6 items-end">
            <div>
                <label for="q" class="label text-xs">Search</label>
                <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Case #, ref or plate" class="field mt-1 py-1.5 text-sm">
            </div>

            <div>
                <label for="status" class="label text-xs">Status</label>
                <select id="status" name="status" class="field mt-1 py-1.5 text-sm">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st->value }}" @selected(($filters['status'] ?? '') === $st->value)>
                            {{ ucfirst($st->value) }}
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
                <label for="office_id" class="label text-xs">Office</label>
                <select id="office_id" name="office_id" class="field mt-1 py-1.5 text-sm">
                    <option value="">All offices</option>
                    @foreach ($offices as $off)
                        <option value="{{ $off->id }}" @selected((string) ($filters['office_id'] ?? '') === (string) $off->id)>
                            {{ $off->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="sla" class="label text-xs">SLA state</label>
                <select id="sla" name="sla" class="field mt-1 py-1.5 text-sm">
                    <option value="">Any SLA</option>
                    <option value="breached" @selected(($filters['sla'] ?? '') === 'breached')>SLA breached</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="btn-primary py-1.5 min-h-[2.25rem] text-xs sm:text-sm flex-1">
                    <span>Filter</span>
                </button>
                <a href="{{ route('staff.cases.index') }}" class="btn-secondary py-1.5 min-h-[2.25rem] text-xs sm:text-sm">
                    <span>Reset</span>
                </a>
            </div>
        </div>
    </form>

    <div class="card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-ink-700 text-sm">
                <thead class="bg-gray-50/90 dark:bg-ink-800/90 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3.5">Case #</th>
                        <th class="px-4 py-3.5">Type</th>
                        <th class="px-4 py-3.5">State / Office</th>
                        <th class="px-4 py-3.5">Priority</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">SLA due</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-ink-700/80">
                    @forelse ($cases as $caseItem)
                        @php
                            $statusVal = $caseItem->status->value ?? $caseItem->status;
                            $isBreached = $caseItem->sla_due_at
                                && $caseItem->sla_due_at->isPast()
                                && in_array($statusVal, \App\Enums\CaseStatus::active(), true);
                        @endphp
                        <tr class="transition hover:bg-gray-50/70 dark:hover:bg-ink-800/50">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <a href="{{ route('staff.cases.show', $caseItem) }}"
                                   class="font-semibold text-gray-900 hover:text-jrb dark:text-white dark:hover:text-jrb-bright">
                                    {{ $caseItem->case_number }}
                                </a>
                                @if ($caseItem->intake)
                                    <span class="block text-[11px] text-gray-500 dark:text-gray-400">
                                        Ref: {{ $caseItem->intake->reference }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-700 dark:text-gray-300">
                                {{ Str::headline($caseItem->case_type) }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-700 dark:text-gray-300">
                                <span>{{ $caseItem->state?->name ?? '—' }}</span>
                                @if ($caseItem->office)
                                    <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $caseItem->office->name }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs font-medium text-gray-700 dark:text-gray-300">
                                {{ ucfirst($caseItem->priority->value ?? $caseItem->priority) }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="pill">{{ ucfirst($caseItem->status->value ?? $caseItem->status) }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs">
                                @if ($caseItem->sla_due_at)
                                    <span class="{{ $isBreached ? 'font-semibold text-red-600 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' }}">
                                        {{ $caseItem->sla_due_at->format('Y-m-d H:i') }}
                                    </span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right text-xs">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('staff.cases.show', $caseItem) }}"
                                       class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 font-medium text-gray-700 transition hover:bg-gray-100 hover:text-jrb dark:text-gray-300 dark:hover:bg-ink-800 dark:hover:text-jrb-bright">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Show</span>
                                    </a>
                                    <a href="{{ route('staff.cases.edit', $caseItem) }}"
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
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                        </svg>
                                    </span>
                                    <p class="mt-3 text-sm font-medium text-gray-900 dark:text-white">No cases match the selected filters</p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        Try clearing filters or create a new case from an intake.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $cases->links() }}
    </div>
</x-app-layout>