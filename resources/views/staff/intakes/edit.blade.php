<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('staff.intakes.index') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Intake</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('staff.intakes.show', $intake) }}" class="hover:text-jrb dark:hover:text-jrb-bright">{{ $intake->reference }}</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">Edit</span>
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                        Edit intake {{ $intake->reference }}
                    </h1>
                    <span class="pill">{{ ucfirst($intake->status->value) }}</span>
                </div>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    Update report details, location, or reporter information. Status changes remain handled by explicit triage and case actions.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('staff.intakes.show', $intake) }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span>View intake</span>
                </a>
                <a href="{{ route('staff.intakes.index') }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Intake log</span>
                </a>
            </div>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-6 max-w-4xl rounded-xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-800 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
            <div class="flex items-start gap-2.5">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <p class="font-semibold">Please fix the following errors:</p>
                    <ul class="mt-1.5 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('staff.intakes.update', $intake) }}" class="max-w-4xl space-y-6">
        @csrf
        @method('PATCH')

        {{-- Channel & Location --}}
        <section class="card space-y-4">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Channel and location</h2>
                    <p class="card-hint">Intake channel and incident jurisdiction.</p>
                </div>
            </div>

            <div x-data="{
                    stateId: '{{ old('state_id', $intake->state_id ?? '') }}',
                    lgaId: '{{ old('lga_id', $intake->lga_id ?? '') }}',
                    lgas: [],
                    loadingLgas: false,
                    async fetchLgas() {
                        if (! this.stateId) {
                            this.lgas = [];
                            this.lgaId = '';
                            return;
                        }
                        this.loadingLgas = true;
                        try {
                            const res = await fetch(`/states/${this.stateId}/lgas`, {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            if (! res.ok) throw new Error('Failed to fetch LGAs');
                            const data = await res.json();
                            this.lgas = Array.isArray(data) ? data : (data.lgas ?? data.data ?? []);
                            if (! this.lgas.some(item => String(item.id) === String(this.lgaId))) {
                                this.lgaId = '';
                            }
                        } catch (e) {
                            this.lgas = [];
                        } finally {
                            this.loadingLgas = false;
                        }
                    }
                 }"
                 x-init="if (stateId) fetchLgas()"
                 class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="channel" class="label">Channel *</label>
                    <select id="channel" name="channel" class="field" required>
                        @foreach ($channels as $ch)
                            <option value="{{ $ch->value }}" @selected(old('channel', $intake->channel->value) === $ch->value)>
                                {{ ucfirst($ch->value) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="state_id" class="label">State *</label>
                    <select id="state_id"
                            name="state_id"
                            x-model="stateId"
                            @change="lgaId = ''; fetchLgas()"
                            class="field"
                            required>
                        <option value="">Select state</option>
                        @foreach ($states as $st)
                            <option value="{{ $st->id }}">{{ $st->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="lga_id" class="label">LGA (optional)</label>
                    <select id="lga_id"
                            name="lga_id"
                            x-model="lgaId"
                            :disabled="! stateId || loadingLgas"
                            class="field">
                        <option value="" x-text="loadingLgas ? 'Loading LGAs...' : (stateId ? 'Select LGA' : 'Select a state first')"></option>
                        <template x-for="lga in lgas" :key="lga.id">
                            <option :value="lga.id" x-text="lga.name"></option>
                        </template>
                    </select>
                </div>
            </div>
        </section>

        {{-- Reporter --}}
        <section class="card space-y-4">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Reporter</h2>
                    <p class="card-hint">Contact identity and category of the person reporting.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="reporter_name" class="label">Reporter name *</label>
                    <input id="reporter_name"
                           name="reporter_name"
                           type="text"
                           value="{{ old('reporter_name', $intake->reporter_name) }}"
                           class="field"
                           required>
                </div>

                <div>
                    <label for="reporter_type" class="label">Reporter type *</label>
                    <select id="reporter_type" name="reporter_type" class="field" required>
                        @foreach ($reporterTypes as $rt)
                            <option value="{{ $rt->value }}" @selected(old('reporter_type', $intake->reporter_type->value) === $rt->value)>
                                {{ ucfirst($rt->value) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        {{-- Vehicle & Incident Details --}}
        <section class="card space-y-4">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Vehicle and description</h2>
                    <p class="card-hint">Vehicle registration and summary of what happened.</p>
                </div>
            </div>

            <div>
                <label for="vehicle_plate" class="label">Vehicle plate</label>
                <input id="vehicle_plate"
                       name="vehicle_plate"
                       type="text"
                       value="{{ old('vehicle_plate', $intake->vehicle_plate) }}"
                       placeholder="e.g. LND-244-AKA"
                       class="field uppercase">
            </div>

            <div>
                <label for="description" class="label">Description *</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          class="field"
                          required>{{ old('description', $intake->description) }}</textarea>
            </div>
        </section>

        {{-- Action bar --}}
        <section class="card flex flex-wrap items-center justify-between gap-4">
            <p class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Reference <strong class="font-medium text-gray-700 dark:text-gray-200">{{ $intake->reference }}</strong> will remain unchanged.</span>
            </p>

            <div class="flex items-center gap-2">
                <a href="{{ route('staff.intakes.show', $intake) }}" class="btn-secondary">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Save changes</span>
                </button>
            </div>
        </section>
    </form>
</x-app-layout>