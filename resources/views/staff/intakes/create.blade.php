<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('staff.intakes.index') }}" class="hover:text-jrb dark:hover:text-jrb-bright">Intake</a>
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-700 dark:text-gray-200">Record intake</span>
                </div>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-gray-900 dark:text-white">Record intake</h1>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                    Record a report that came in by call, SMS, USSD, WhatsApp, web or walk-in. Every intake becomes a case unless you untick Create case.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('staff.intakes.index') }}" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Intake log</span>
                </a>
                <a href="{{ route('status.form') }}" target="_blank" rel="noopener" class="btn-secondary text-xs sm:text-sm">
                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Status lookup</span>
                </a>
            </div>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-800 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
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

    <form method="POST"
          action="{{ route('staff.intakes.store') }}"
          enctype="multipart/form-data"
          x-data="{ createCase: {{ old('create_case', '1') === '1' || old('create_case') === true ? 'true' : 'false' }} }"
          class="space-y-6">
        @csrf

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Left column --}}
            <div class="space-y-6 lg:col-span-7">
                {{-- Channel and time --}}
                <section class="card space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-jrb-light text-jrb dark:bg-jrb/20 dark:text-jrb-bright">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="card-title">Channel and time</h2>
                            <p class="card-hint">How and when the report reached us.</p>
                        </div>
                    </div>

                    <div>
                        <span class="label">Channel *</span>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($channels as $channel)
                                @php $val = strtolower($channel->value); @endphp
                                <label class="cursor-pointer">
                                    <input type="radio"
                                           name="channel"
                                           value="{{ $channel->value }}"
                                           class="peer sr-only"
                                           @checked(old('channel', $channels[0]->value) === $channel->value)>
                                    <span class="choice inline-flex items-center gap-1.5 px-3 py-1.5 min-h-[2.25rem] text-xs sm:text-sm">
                                        @if (str_contains($val, 'call') || str_contains($val, 'phone') || str_contains($val, 'voice'))
                                            <svg class="h-3.5 w-3.5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                        @elseif (str_contains($val, 'whatsapp') || str_contains($val, 'sms') || str_contains($val, 'ussd'))
                                            <svg class="h-3.5 w-3.5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                            </svg>
                                        @elseif (str_contains($val, 'walk'))
                                            <svg class="h-3.5 w-3.5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        @else
                                            <svg class="h-3.5 w-3.5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9" />
                                            </svg>
                                        @endif
                                        <span>{{ ucfirst($channel->value) }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="received_at" class="label">Date and time received *</label>
                        <input id="received_at"
                               name="received_at"
                               type="datetime-local"
                               value="{{ old('received_at', now()->format('Y-m-d\TH:i')) }}"
                               class="field"
                               required>
                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                            <svg class="h-3.5 w-3.5 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Defaults to now. Change it if the report came in earlier.</span>
                        </p>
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
                            <p class="card-hint">The person who reported it.</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="reporter_name" class="label">Full name *</label>
                            <input id="reporter_name" name="reporter_name" type="text" value="{{ old('reporter_name') }}" placeholder="e.g. Chinedu Okafor" class="field" required>
                        </div>
                        <div>
                            <label for="reporter_phone" class="label">Phone number *</label>
                            <input id="reporter_phone" name="reporter_phone" type="text" value="{{ old('reporter_phone') }}" placeholder="e.g. 0803 000 0000" class="field" required>
                        </div>
                    </div>

                    <div>
                        <span class="label">Reporter type *</span>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($reporterTypes as $type)
                                <label class="cursor-pointer">
                                    <input type="radio"
                                           name="reporter_type"
                                           value="{{ $type->value }}"
                                           class="peer sr-only"
                                           @checked(old('reporter_type', $reporterTypes[0]->value) === $type->value)>
                                    <span class="choice inline-flex items-center gap-1.5 px-3 py-1.5 min-h-[2.25rem] text-xs sm:text-sm">
                                        <svg class="h-3.5 w-3.5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>{{ ucfirst($type->value) }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- Vehicle and location --}}
                <section class="card space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="card-title">Vehicle and location</h2>
                            <p class="card-hint">Where it happened. State and LGA decide which office can receive the case.</p>
                        </div>
                    </div>

                    <div>
                        <label for="vehicle_plate" class="label">Vehicle plate number</label>
                        <input id="vehicle_plate" name="vehicle_plate" type="text" value="{{ old('vehicle_plate') }}" placeholder="e.g. LND-244-AKA" class="field uppercase">
                    </div>

                    <div x-data="{
                            stateId: '{{ old('state_id', '') }}',
                            lgaId: '{{ old('lga_id', '') }}',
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
                         class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="state_id" class="label">State *</label>
                            <select id="state_id"
                                    name="state_id"
                                    x-model="stateId"
                                    @change="lgaId = ''; fetchLgas()"
                                    class="field"
                                    required>
                                <option value="">Select state</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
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

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="area" class="label">Area</label>
                            <input id="area" name="area" type="text" value="{{ old('area') }}" placeholder="e.g. Ojota" class="field">
                        </div>
                        <div>
                            <label for="landmark" class="label">Bus stop / Landmark</label>
                            <input id="landmark" name="landmark" type="text" value="{{ old('landmark') }}" placeholder="e.g. Ojota bus stop" class="field">
                        </div>
                    </div>

                    <div>
                        <label for="road_name" class="label">Road / Corridor</label>
                        <input id="road_name" name="road_name" type="text" value="{{ old('road_name') }}" placeholder="e.g. Ikorodu Road" class="field">
                    </div>
                </section>
            </div>

            {{-- Right column --}}
            <div class="space-y-6 lg:col-span-5">
                {{-- What happened + Drag-and-drop Evidence --}}
                <section class="card space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="card-title">What happened</h2>
                            <p class="card-hint">The case type sets who the case can be routed to.</p>
                        </div>
                    </div>

                    <div>
                        <label for="reported_case_type" class="label">Case type</label>
                        <select id="reported_case_type" name="reported_case_type" class="field">
                            <option value="">Choose case type</option>
                            @foreach ($slaCaseTypes as $typeKey)
                                <option value="{{ $typeKey }}" @selected(old('reported_case_type') === $typeKey)>
                                    {{ Str::headline($typeKey) }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Optional when no case is created.</p>
                    </div>

                    <div>
                        <label for="description" class="label">Description *</label>
                        <textarea id="description" name="description" rows="4" placeholder="Describe the roadblock, collection demand, or incident details..." class="field" required>{{ old('description') }}</textarea>
                    </div>

                    {{-- Drag-and-drop Evidence Uploader --}}
                    <div x-data="{
                            dragging: false,
                            files: [],
                            syncInput() {
                                const dt = new DataTransfer();
                                this.files.forEach(f => dt.items.add(f));
                                this.$refs.fileInput.files = dt.files;
                            },
                            addFiles(fileList) {
                                for (const f of Array.from(fileList)) {
                                    if (this.files.length >= 5) break;
                                    this.files.push(f);
                                }
                                this.syncInput();
                            },
                            removeFile(idx) {
                                this.files.splice(idx, 1);
                                this.syncInput();
                            },
                            formatSize(bytes) {
                                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(0) + ' KB';
                                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
                            }
                         }">
                        <div class="flex items-center justify-between">
                            <span class="label">Evidence (optional)</span>
                            <span class="text-xs text-gray-400" x-show="files.length > 0" x-text="`${files.length}/5 attached`"></span>
                        </div>

                        <label for="attachments"
                               @dragover.prevent="dragging = true"
                               @dragleave.prevent="dragging = false"
                               @drop.prevent="dragging = false; addFiles($event.dataTransfer.files)"
                               :class="dragging ? 'border-jrb bg-jrb-light/60 dark:border-jrb-bright dark:bg-ink-700' : ''"
                               class="dropzone mt-1.5 transition">
                            <input x-ref="fileInput"
                                   id="attachments"
                                   name="attachments[]"
                                   type="file"
                                   multiple
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   @change="addFiles($event.target.files)"
                                   class="sr-only">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-600 dark:bg-ink-800 dark:text-gray-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12" />
                                    </svg>
                                </span>
                                <div class="text-left">
                                    <p class="font-medium text-gray-800 dark:text-gray-100">Drop images or files here, or choose files</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">JPG, PNG or PDF, up to 10 MB each (max 5)</p>
                                </div>
                            </div>
                        </label>

                        <template x-if="files.length > 0">
                            <ul class="mt-2.5 space-y-2">
                                <template x-for="(file, idx) in files" :key="file.name + idx">
                                    <li class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-gray-50/70 px-3 py-2 text-sm dark:border-ink-700 dark:bg-ink-800">
                                        <div class="flex min-w-0 items-center gap-2.5">
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-jrb shadow-2xs dark:bg-ink-900 dark:text-jrb-bright">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate font-medium text-gray-900 dark:text-white" x-text="file.name"></p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400" x-text="formatSize(file.size)"></p>
                                            </div>
                                        </div>
                                        <button type="button"
                                                @click="removeFile(idx)"
                                                class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-200/70 hover:text-gray-700 dark:hover:bg-ink-700 dark:hover:text-gray-200"
                                                aria-label="Remove file">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>
                </section>

                {{-- Actors (Checkbox chips + conditional description fields) --}}
                @php
                    $actorLabels = [
                        'irs' => 'IRS',
                        'police' => 'Police',
                        'enforcement_agent' => 'Enforcement Agent',
                        'civilian' => 'Civilian/Unknown',
                        'civilian_unknown' => 'Civilian/Unknown',
                    ];
                @endphp
                <section class="card space-y-4"
                         x-data="{
                            selected: @js(
                                collect($actorTypes)->mapWithKeys(fn ($t, $i) => [
                                    $t->value => filled(old("actors.$i.description")) || filled(old("actors.$i.type")),
                                ])
                            )
                         }">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-950/60 dark:text-purple-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="card-title">Actors</h2>
                            <p class="card-hint">Who was involved. Pick every one that applies, with a short description.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($actorTypes as $idx => $actorType)
                            @php
                                $val = $actorType->value;
                                $label = $actorLabels[$val] ?? Str::headline($val);
                            @endphp
                            <label class="cursor-pointer">
                                <input type="checkbox"
                                       x-model="selected['{{ $val }}']"
                                       class="peer sr-only">
                                <span class="choice min-h-[2.25rem] px-3 py-1.5 text-xs sm:text-sm">
                                    <span class="flex h-4 w-4 items-center justify-center rounded border border-gray-300 bg-white transition dark:border-ink-600 dark:bg-ink-900"
                                          :class="selected['{{ $val }}'] ? '!border-jrb !bg-jrb text-white' : ''">
                                        <svg x-show="selected['{{ $val }}']" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <span>{{ $label }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="space-y-3">
                        @foreach ($actorTypes as $idx => $actorType)
                            @php
                                $val = $actorType->value;
                                $label = $actorLabels[$val] ?? Str::headline($val);
                            @endphp
                            <div x-show="selected['{{ $val }}']"
                                 x-cloak
                                 class="rounded-xl border border-gray-100 bg-gray-50/60 p-3 dark:border-ink-700 dark:bg-ink-800/60 space-y-1.5">
                                <input type="hidden"
                                       name="actors[{{ $idx }}][type]"
                                       value="{{ $val }}"
                                       :disabled="! selected['{{ $val }}']">
                                <label for="actor_desc_{{ $idx }}" class="label flex items-center gap-1.5 text-xs sm:text-sm">
                                    <svg class="h-3.5 w-3.5 text-jrb dark:text-jrb-bright" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                    </svg>
                                    <span>{{ $label }} &ndash; description</span>
                                </label>
                                <input id="actor_desc_{{ $idx }}"
                                       type="text"
                                       name="actors[{{ $idx }}][description]"
                                       value="{{ old("actors.$idx.description") }}"
                                       :disabled="! selected['{{ $val }}']"
                                       placeholder="Short description of their role or appearance"
                                       class="field mt-0 bg-white dark:bg-ink-900">
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>

        {{-- Create case toggle & submit bar --}}
        <section class="card">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="hidden" name="create_case" value="0">
                    <input type="checkbox"
                           name="create_case"
                           value="1"
                           x-model="createCase"
                           class="mt-1 rounded border-gray-300 text-jrb focus:ring-jrb">
                    <span>
                        <span class="block text-sm font-semibold text-gray-900 dark:text-white">Create case</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">
                            Submit saves the intake only when unticked. No case, case ID, SLA timer, routing or SMS.
                        </span>
                    </span>
                </label>

                <div class="flex items-center gap-2">
                    <button type="reset" class="btn-secondary">
                        <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Clear form</span>
                    </button>
                    <button type="submit" class="btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span x-text="createCase ? 'Save & create case' : 'Save intake only'">Save &amp; create case</span>
                    </button>
                </div>
            </div>

            <div x-show="! createCase" x-cloak class="mt-4 border-t border-gray-100 pt-4 dark:border-ink-700 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="no_case_reason" class="label">Reason for not creating a case *</label>
                    <select id="no_case_reason" name="no_case_reason" class="field">
                        <option value="">Choose a reason</option>
                        @foreach ($noCaseReasons as $key => $label)
                            <option value="{{ $key }}" @selected(old('no_case_reason') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="no_case_note" class="label">Note (optional)</label>
                    <input id="no_case_note" name="no_case_note" type="text" value="{{ old('no_case_note') }}" placeholder="Additional context for the log" class="field">
                </div>
            </div>
        </section>
    </form>
</x-app-layout>