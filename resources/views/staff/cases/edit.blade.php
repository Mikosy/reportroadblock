<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('staff.cases.index') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Cases</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('staff.cases.show', $case) }}" class="hover:text-jrb dark:hover:text-jrb-bright">{{ $case->case_number }}</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">Edit</span>
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                        Edit case {{ $case->case_number }}
                    </h1>
                    <span class="pill">{{ ucfirst($case->status->value ?? $case->status) }}</span>
                </div>
            </div>

            <a href="{{ route('staff.cases.show', $case) }}" class="btn-secondary text-xs sm:text-sm">
                <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>View case</span>
            </a>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-6 max-w-4xl rounded-xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-800 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('staff.cases.update', $case) }}" class="max-w-4xl space-y-6">
        @csrf
        @method('PATCH')

        <section class="card space-y-4">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Case details &amp; assignment</h2>
                    <p class="card-hint">Status transitions (resolve, close, reopen) are handled via dedicated workflow actions.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="case_type" class="label">Case type *</label>
                    <select id="case_type" name="case_type" class="field" required>
                        @foreach ($slaCaseTypes as $typeKey)
                            <option value="{{ $typeKey }}" @selected(old('case_type', $case->case_type) === $typeKey)>
                                {{ Str::headline($typeKey) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priority" class="label">Priority *</label>
                    <select id="priority" name="priority" class="field" required>
                        @foreach ($priorities as $prio)
                            <option value="{{ $prio->value }}" @selected(old('priority', $case->priority->value ?? $case->priority) === $prio->value)>
                                {{ ucfirst($prio->value) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div x-data="{
                    stateId: '{{ old('state_id', $case->state_id ?? '') }}',
                    lgaId: '{{ old('lga_id', $case->lga_id ?? '') }}',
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
                    <label for="office_id" class="label">Office</label>
                    <select id="office_id" name="office_id" class="field">
                        <option value="">Unassigned</option>
                        @foreach ($offices as $off)
                            <option value="{{ $off->id }}" @selected((string) old('office_id', $case->office_id) === (string) $off->id)>{{ $off->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="assigned_to" class="label">Assigned staff</label>
                    <select id="assigned_to" name="assigned_to" class="field">
                        <option value="">Unassigned</option>
                        @foreach ($staffUsers as $staff)
                            <option value="{{ $staff->id }}" @selected((string) old('assigned_to', $case->assigned_to) === (string) $staff->id)>{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="summary" class="label">Case summary / notes</label>
                <textarea id="summary" name="summary" rows="3" class="field">{{ old('summary', $case->summary) }}</textarea>
            </div>

            <div>
                <label for="resolution_note" class="label">Resolution note</label>
                <textarea id="resolution_note" name="resolution_note" rows="3" placeholder="Outcome, enforcement action taken, or resolution notes..." class="field">{{ old('resolution_note', $case->resolution_note) }}</textarea>
            </div>
        </section>

        <section class="card flex items-center justify-end gap-2">
            <a href="{{ route('staff.cases.show', $case) }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span>Save changes</span>
            </button>
        </section>
    </form>
</x-app-layout>