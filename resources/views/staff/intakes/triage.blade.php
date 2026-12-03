<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('staff.intakes.index') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Intake</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">Triage queue</span>
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">Triage queue</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        {{ method_exists($intakes, 'total') ? number_format($intakes->total()) : number_format($intakes->count()) }} awaiting review
                    </span>
                </div>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    New intakes ordered oldest first. Convert valid reports into tracked cases or dismiss with a reason.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('staff.intakes.index') }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Intake log</span>
                </a>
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

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-800 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($intakes as $intake)
            <article class="card space-y-4 transition hover:border-gray-300/80 dark:hover:border-ink-600">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-start gap-3 min-w-0 flex-1">
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('staff.intakes.show', $intake) }}"
                                   class="text-base font-semibold text-gray-900 hover:text-jrb dark:text-white dark:hover:text-jrb-bright">
                                    {{ $intake->reference }}
                                </a>
                                <span class="pill">{{ ucfirst($intake->channel->value) }}</span>
                                @if ($intake->reported_case_type)
                                    <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 dark:bg-ink-800 dark:text-gray-300">
                                        {{ Str::headline($intake->reported_case_type) }}
                                    </span>
                                @endif
                                <span class="inline-flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Received {{ $intake->received_at?->diffForHumans() ?? '—' }}</span>
                                </span>
                            </div>

                            <p class="mt-2 text-sm leading-relaxed text-gray-700 dark:text-gray-300">
                                {{ $intake->description }}
                            </p>

                            <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-gray-500 dark:text-gray-400">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>State: <strong class="font-medium text-gray-700 dark:text-gray-200">{{ $intake->state?->name ?? '—' }}</strong></span>
                                </span>

                                @if ($intake->lga)
                                    <span>LGA: <strong class="font-medium text-gray-700 dark:text-gray-200">{{ $intake->lga->name }}</strong></span>
                                @endif

                                @if ($intake->vehicle_plate)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                        </svg>
                                        <span>Plate: <strong class="font-medium uppercase text-gray-700 dark:text-gray-200">{{ $intake->vehicle_plate }}</strong></span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('staff.intakes.show', $intake) }}"
                       class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-100 hover:text-jrb dark:text-gray-300 dark:hover:bg-ink-800 dark:hover:text-jrb-bright">
                        <span>Inspect</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-100 pt-4 dark:border-ink-700">
                    <form method="POST" action="{{ route('staff.intakes.convert', $intake) }}" class="flex items-center gap-2">
                        @csrf
                        <button type="submit" class="btn-primary py-1.5 min-h-[2.25rem] text-xs">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                            </svg>
                            <span>Convert to case</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('staff.intakes.dismiss', $intake) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <select name="no_case_reason" required class="field mt-0 py-1.5 text-xs w-48">
                            <option value="">Dismiss reason...</option>
                            @foreach ($noCaseReasons as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="no_case_note" placeholder="Optional note" class="field mt-0 py-1.5 text-xs w-44">
                        <button type="submit" class="btn-secondary py-1.5 min-h-[2.25rem] text-xs">
                            <svg class="h-3.5 w-3.5 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Dismiss</span>
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="card py-12 text-center">
                <div class="mx-auto flex max-w-sm flex-col items-center">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <p class="mt-3 text-sm font-semibold text-gray-900 dark:text-white">No new intakes waiting in triage</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        All incoming reports have been reviewed, converted into cases, or dismissed.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $intakes->links() }}
    </div>
</x-app-layout>