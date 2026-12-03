<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('staff.cases.index') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Cases</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">New case</span>
                </div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900 dark:text-white">Create case</h1>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    Open a tracked roadblock case directly or link an unlinked intake.
                </p>
            </div>
            <a href="{{ route('staff.cases.index') }}" class="btn-secondary text-xs sm:text-sm">
                <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Back to cases</span>
            </a>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-6 max-w-4xl rounded-xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-800 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
            <p class="font-semibold">Please fix the following errors:</p>
            <ul class="mt-1.5 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('staff.cases.store') }}" class="max-w-4xl space-y-6">
        @csrf

        <section class="card space-y-4">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Case classification</h2>
                    <p class="card-hint">Optional intake link, case type, and urgency priority.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="intake_id" class="label">Linked intake (optional)</label>
                    <select id="intake_id" name="intake_id" class="field">
                        <option value="">Standalone case</option>
                        @foreach ($availableIntakes as $item)
                            <option value="{{ $item->id }}" @selected((string) old('intake_id', $selectedIntake?->id) === (string) $item->id)>
                                {{ $item->reference }} — {{ $item->reporter_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="case_type" class="label">Case type *</label>
                    <select id="case_type" name="case_type" class="field" required>
                        @foreach ($slaCaseTypes as $typeKey)
                            <option value="{{ $typeKey }}" @selected(old('case_type', $selectedIntake?->reported_case_type ?? 'general') === $typeKey)>
                                {{ Str::headline($typeKey) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priority" class="label">Priority</label>
                    <select id="priority" name="priority" class="field">
                        @foreach ($priorities as $prio)
                            <option value="{{ $prio->value }}" @selected(old('priority', 'normal') === $prio->value)>
                                {{ ucfirst($prio->value) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <section class="card space-y-4">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Routing &amp; assignment</h2>
                    <p class="card-hint">Jurisdiction state, handling office, and assigned officer.</p>
                </div>
            </div>

            <div x-data="{
                    stateId: '{{ old('state_id', $selectedIntake?->state_id ?? '') }}',
                    lgaId: '{{ old('lga_id', $selectedIntake?->lga_id ?? '') }}',
                    lgas: [],
                    loadingLgas: false,
                    async fetchLgas() {
                        if (! this.stateId) { this.lgas = []; this.lgaId = ''; return; }
                        this.loadingLgas = true;
                        try {
                            const res = await fetch(`/states/${this.stateId}/lgas`, {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            if (! res.ok) throw new Error();
                            const data = await res.json();
                            this.lgas = Array.isArray(data) ? data : (data.lgas ?? data.data ?? []);
                            if (! this.lgas.some(item => String(item.id) === String(this.lgaId))) {
                                this.lgaId = '';
                            }
                        } catch (e) { this.lgas = []; } finally { this.loadingLgas = false; }
                    }
                 }"
                 x-init="if (stateId) fetchLgas()"
                 class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="state_id" class="label">State *</label>
                    <select id="state_id" name="state_id" x-model="stateId" @change="lgaId = ''; fetchLgas()" class="field" required>
                        <option value="">Select state</option>
                        @foreach ($states as $st)
                            <option value="{{ $st->id }}">{{ $st->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="lga_id" class="label">LGA (optional)</label>
                    <select id="lga_id" name="lga_id" x-model="lgaId" :disabled="! stateId || loadingLgas" class="field">
                        <option value="" x-text="loadingLgas ? 'Loading LGAs...' : (stateId ? 'Select LGA' : 'Select a state first')"></option>
                        <template x-for="lga in lgas" :key="lga.id">
                            <option :value="lga.id" x-text="lga.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="office_id" class="label">Assigned office (optional)</label>
                    <select id="office_id" name="office_id" class="field">
                        <option value="">Auto-route / Unassigned</option>
                        @foreach ($offices as $off)
                            <option value="{{ $off->id }}" @selected((string) old('office_id') === (string) $off->id)>{{ $off->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="assigned_to" class="label">Assigned staff (optional)</label>
                    <select id="assigned_to" name="assigned_to" class="field">
                        <option value="">Unassigned</option>
                        @foreach ($staffUsers as $staff)
                            <option value="{{ $staff->id }}" @selected((string) old('assigned_to') === (string) $staff->id)>{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="summary" class="label">Case notes / summary (optional)</label>
                <textarea id="summary" name="summary" rows="3" placeholder="Operational notes, routing context, or field instructions..." class="field">{{ old('summary') }}</textarea>
            </div>
        </section>

        <section class="card flex items-center justify-end gap-2">
            <a href="{{ route('staff.cases.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>Create case</span>
            </button>
        </section>
    </form>
</x-app-layout>