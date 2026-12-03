<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('staff.cases.index') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Cases</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">{{ $case->case_number }}</span>
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                        Case {{ $case->case_number }}
                    </h1>
                    <span class="pill">{{ ucfirst($case->status->value ?? $case->status) }}</span>
                </div>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    {{ Str::headline($case->case_type) }} &middot; Opened {{ $case->opened_at?->format('M j, Y \a\t H:i') ?? '—' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('staff.cases.index') }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>All cases</span>
                </a>
                <a href="{{ route('staff.cases.edit', $case) }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Edit</span>
                </a>
                @if (Auth::user()->isAdmin())
                    <form method="POST" action="{{ route('staff.cases.destroy', $case) }}" onsubmit="return confirm('Delete case {{ $case->case_number }} permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-quiet inline-flex items-center gap-1.5 text-xs sm:text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Delete</span>
                        </button>
                    </form>
                @endif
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

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-800 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $statusVal = $case->status->value ?? $case->status;
        $isBreached = $case->sla_due_at
            && $case->sla_due_at->isPast()
            && ! in_array($statusVal, ['resolved', 'closed'], true);
    @endphp

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <section class="card space-y-5">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="card-title">Case overview</h2>
                        <p class="card-hint">Routing, priority, SLA deadline, and source report.</p>
                    </div>
                </div>

                @if ($case->summary)
                    <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 text-sm text-gray-800 whitespace-pre-line dark:border-ink-700 dark:bg-ink-800/60 dark:text-gray-200">
                        {{ $case->summary }}
                    </div>
                @elseif ($case->intake?->description)
                    <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 text-sm text-gray-800 whitespace-pre-line dark:border-ink-700 dark:bg-ink-800/60 dark:text-gray-200">
                        {{ $case->intake->description }}
                    </div>
                @endif

                <dl class="grid gap-4 border-t border-gray-100 pt-5 text-sm dark:border-ink-700 sm:grid-cols-2">
                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Priority</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ ucfirst($case->priority->value ?? $case->priority) }}</dd>
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">SLA due</dt>
                        <dd class="mt-1 font-semibold {{ $isBreached ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white' }}">
                            {{ $case->sla_due_at?->format('Y-m-d H:i') ?? '—' }}
                            @if ($isBreached)
                                <span class="ml-1.5 rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-600 dark:bg-red-950/60 dark:text-red-400">Breached</span>
                            @endif
                        </dd>
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">State / LGA</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white">
                            {{ $case->state?->name ?? '—' }}
                            @if ($case->lga)
                                <span class="text-gray-500 dark:text-gray-400">/ {{ $case->lga->name }}</span>
                            @endif
                        </dd>
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Office / Assignee</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white">
                            {{ $case->office?->name ?? 'Unassigned' }}
                            <span class="block text-xs font-normal text-gray-500 dark:text-gray-400">
                                Officer: {{ $case->assignee?->name ?? 'Unassigned' }}
                            </span>
                        </dd>
                    </div>
                </dl>

                @if ($case->resolution_note)
                    <div class="border-t border-gray-100 pt-4 dark:border-ink-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Resolution note</h3>
                        <p class="mt-1.5 rounded-xl border border-jrb/20 bg-jrb-light/40 p-3.5 text-sm text-gray-800 whitespace-pre-line dark:bg-jrb/10 dark:text-gray-200">
                            {{ $case->resolution_note }}
                        </p>
                    </div>
                @endif
            </section>
        </div>

        <div class="space-y-6 lg:col-span-4">
            {{-- Workflow actions --}}
            <section class="card space-y-4">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="card-title">Case actions</h2>
                        <p class="card-hint">Explicit status transitions.</p>
                    </div>
                </div>

                @if (! in_array($statusVal, ['resolved', 'closed'], true))
                    <form method="POST" action="{{ route('staff.cases.resolve', $case) }}" class="space-y-3 border-t border-gray-100 pt-4 dark:border-ink-700">
                        @csrf
                        <div>
                            <label for="resolve_note" class="label text-xs">Resolution note *</label>
                            <textarea id="resolve_note" name="resolution_note" rows="2" required placeholder="Describe how this case was resolved..." class="field mt-1 text-sm">{{ old('resolution_note', $case->resolution_note) }}</textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full justify-center text-xs sm:text-sm">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Resolve case</span>
                        </button>
                    </form>
                @endif

                <div class="flex flex-wrap gap-2 border-t border-gray-100 pt-4 dark:border-ink-700">
                    @if ($statusVal !== 'closed')
                        <form method="POST" action="{{ route('staff.cases.close', $case) }}" class="flex-1">
                            @csrf
                            <button type="submit" class="btn-secondary w-full justify-center text-xs">Close case</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('staff.cases.reopen', $case) }}" class="flex-1">
                            @csrf
                            <button type="submit" class="btn-primary w-full justify-center text-xs">Reopen case</button>
                        </form>
                    @endif
                </div>
            </section>

            {{-- Source intake card --}}
            @if ($case->intake)
                <section class="card space-y-3">
                    <h2 class="card-title">Source intake</h2>
                    <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-3.5 text-sm space-y-1.5 dark:border-ink-700 dark:bg-ink-800/60">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $case->intake->reference }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Reporter: {{ $case->intake->reporter_name }} ({{ $case->intake->reporter_phone }})
                        </p>
                        @if ($case->intake->vehicle_plate)
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Plate: <span class="font-medium uppercase text-gray-700 dark:text-gray-200">{{ $case->intake->vehicle_plate }}</span>
                            </p>
                        @endif
                        <div class="pt-1">
                            <a href="{{ route('staff.intakes.show', $case->intake) }}" class="link inline-flex items-center gap-1 text-xs font-semibold">
                                <span>Inspect intake</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>