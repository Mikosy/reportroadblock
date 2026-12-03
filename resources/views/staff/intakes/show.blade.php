<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('staff.intakes.index') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Intake</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">{{ $intake->reference }}</span>
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                        Intake {{ $intake->reference }}
                    </h1>
                    <span class="pill">{{ ucfirst($intake->status->value) }}</span>
                </div>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    Received {{ $intake->received_at?->format('M j, Y \a\t H:i') ?? '—' }} via {{ ucfirst($intake->channel->value) }}.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('staff.intakes.index') }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Intake log</span>
                </a>

                @if (! $intake->case)
                    <form method="POST" action="{{ route('staff.intakes.convert', $intake) }}">
                        @csrf
                        <button type="submit" class="btn-primary text-xs sm:text-sm">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                            </svg>
                            <span>Convert to case</span>
                        </button>
                    </form>
                @endif

                <a href="{{ route('staff.intakes.edit', $intake) }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Edit</span>
                </a>

                @if (Auth::user()->isAdmin())
                    <form method="POST" action="{{ route('staff.intakes.destroy', $intake) }}" onsubmit="return confirm('Delete this intake permanently?');">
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

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Primary column --}}
        <div class="space-y-6 lg:col-span-8">
            {{-- Report summary & metadata --}}
            <section class="card space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="card-title">Report details</h2>
                            <p class="card-hint">
                                @if ($intake->reported_case_type)
                                    Reported category: {{ Str::headline($intake->reported_case_type) }}
                                @else
                                    Incoming roadblock / tax collection report
                                @endif
                            </p>
                        </div>
                    </div>
                    <span class="pill">{{ ucfirst($intake->status->value) }}</span>
                </div>

                <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 text-sm leading-relaxed text-gray-800 whitespace-pre-line dark:border-ink-700 dark:bg-ink-800/60 dark:text-gray-200">
                    {{ $intake->description }}
                </div>

                <dl class="grid gap-4 border-t border-gray-100 pt-5 text-sm dark:border-ink-700 sm:grid-cols-2">
                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            <span>Channel</span>
                        </dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ ucfirst($intake->channel->value) }}</dd>
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Received at</span>
                        </dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white">
                            {{ $intake->received_at?->format('Y-m-d H:i') ?? '—' }}
                        </dd>
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Reporter</span>
                        </dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white">
                            {{ $intake->reporter_name }}
                            <span class="ml-1 text-xs font-normal text-gray-500 dark:text-gray-400">({{ ucfirst($intake->reporter_type->value) }})</span>
                        </dd>
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>Phone</span>
                        </dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $intake->reporter_phone }}</dd>
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>State / LGA</span>
                        </dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white">
                            {{ $intake->state?->name ?? '—' }}
                            @if ($intake->lga)
                                <span class="text-gray-500 dark:text-gray-400">/ {{ $intake->lga->name }}</span>
                            @endif
                        </dd>
                        @if ($intake->area || $intake->road_name || $intake->landmark)
                            <dd class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                {{ collect([$intake->area, $intake->road_name, $intake->landmark])->filter()->implode(' · ') }}
                            </dd>
                        @endif
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3 dark:border-ink-700/80">
                        <dt class="flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                            </svg>
                            <span>Vehicle plate</span>
                        </dt>
                        <dd class="mt-1 font-semibold uppercase text-gray-900 dark:text-white">{{ $intake->vehicle_plate ?? '—' }}</dd>
                    </div>
                </dl>

                {{-- Actors --}}
                @if ($intake->actors->isNotEmpty())
                    <div class="border-t border-gray-100 pt-5 dark:border-ink-700">
                        <h3 class="flex items-center gap-1.5 text-sm font-semibold text-gray-900 dark:text-white">
                            <svg class="h-4 w-4 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Involved actors</span>
                        </h3>
                        <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                            @foreach ($intake->actors as $actor)
                                <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-3 text-sm dark:border-ink-700 dark:bg-ink-800/60">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            {{ Str::headline(is_object($actor->type) ? $actor->type->value : (string) $actor->type) }}
                                        </span>
                                        @if ($actor->armed_status)
                                            <span class="pill text-[11px]">
                                                {{ ucfirst(is_object($actor->armed_status) ? $actor->armed_status->value : (string) $actor->armed_status) }}
                                            </span>
                                        @endif
                                    </div>
                                    @if ($actor->description)
                                        <p class="mt-1 text-xs text-gray-600 dark:text-gray-300">{{ $actor->description }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Evidence attachments --}}
                @if ($intake->attachments->isNotEmpty())
                    <div class="border-t border-gray-100 pt-5 dark:border-ink-700">
                        <div class="flex items-center justify-between">
                            <h3 class="flex items-center gap-1.5 text-sm font-semibold text-gray-900 dark:text-white">
                                <svg class="h-4 w-4 text-jrb dark:text-jrb-bright" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                </svg>
                                <span>Evidence attachments</span>
                            </h3>
                            <span class="text-xs text-gray-400">Temporary signed links (15 min)</span>
                        </div>

                        <ul class="mt-3 grid gap-2.5 sm:grid-cols-2">
                            @foreach ($intake->attachments as $att)
                                <li>
                                    <a href="{{ $signedUrls[$att->id] }}"
                                       class="group flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm transition hover:border-jrb/50 hover:bg-jrb-light/30 dark:border-ink-700 dark:bg-ink-800 dark:hover:border-jrb-bright/40">
                                        <div class="flex min-w-0 items-center gap-2.5">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate font-medium text-gray-900 group-hover:text-jrb dark:text-white dark:group-hover:text-jrb-bright">
                                                    {{ $att->original_name }}
                                                </p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ number_format(($att->size ?? 0) / 1024, 1) }} KB
                                                </p>
                                            </div>
                                        </div>
                                        <svg class="h-4 w-4 shrink-0 text-gray-400 group-hover:text-jrb dark:group-hover:text-jrb-bright" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3" />
                                        </svg>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        </div>

        {{-- Right sidebar --}}
        <div class="space-y-6 lg:col-span-4">
            <section class="card space-y-4">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="card-title">Case &amp; triage</h2>
                        <p class="card-hint">Linked case status and routing state.</p>
                    </div>
                </div>

                @if ($intake->case)
                    <div class="rounded-xl border border-jrb/30 bg-jrb-light/60 p-4 space-y-2.5 dark:border-jrb/30 dark:bg-jrb/15">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-medium text-jrb-dark dark:text-jrb-bright">Linked case</span>
                            <span class="pill">{{ ucfirst($intake->case->status->value) }}</span>
                        </div>
                        <p class="text-lg font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ $intake->case->case_number }}
                        </p>
                        @if ($intake->case->office)
                            <p class="text-xs text-gray-600 dark:text-gray-300">
                                Assigned office: <span class="font-medium">{{ $intake->case->office->name }}</span>
                            </p>
                        @endif
                        @if (Route::has('staff.cases.show'))
                            <div class="pt-1">
                                <a href="{{ route('staff.cases.show', $intake->case) }}" class="link inline-flex items-center gap-1 text-xs font-semibold">
                                    <span>Open case record</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 space-y-2 dark:border-ink-700 dark:bg-ink-800/60">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">No case linked yet</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Convert this intake into a tracked roadblock case using the button in the header.
                        </p>
                        @if ($intake->no_case_reason)
                            <div class="mt-2 border-t border-gray-200 pt-2 text-xs dark:border-ink-700">
                                <p class="text-gray-500 dark:text-gray-400">
                                    Reason: <span class="font-medium text-gray-800 dark:text-gray-200">{{ Str::headline($intake->no_case_reason) }}</span>
                                </p>
                                @if ($intake->no_case_note)
                                    <p class="mt-1 text-gray-500 dark:text-gray-400">Note: {{ $intake->no_case_note }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                @if ($intake->creator)
                    <div class="border-t border-gray-100 pt-3 text-xs text-gray-500 dark:border-ink-700 dark:text-gray-400">
                        Logged by <span class="font-medium text-gray-700 dark:text-gray-200">{{ $intake->creator->name }}</span>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>