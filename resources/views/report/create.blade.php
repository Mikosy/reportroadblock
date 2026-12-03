@php
    $phone = config('jrb.contact.phone');
    $email = config('jrb.contact.email');
@endphp
<x-public-layout title="Report an illegal roadblock">
    <x-slot name="hero">
        <div class="max-w-2xl">
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Report an illegal roadblock</h1>
            <p class="mt-3 text-base text-white/85 sm:text-lg">
                Tell the Joint Revenue Board where it is and what is happening. Staff review every report and send valid ones to the right state office.
            </p>
            <ul class="mt-6 flex flex-wrap gap-2 text-sm">
                @foreach (['No account needed', 'You get a reference number', 'Check progress any time'] as $fact)
                    <li class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 ring-1 ring-inset ring-white/20">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ $fact }}
                    </li>
                @endforeach
            </ul>
        </div>
    </x-slot>

    <script>
        function reportForm(stateId, lgaId, lat, lng) {
            return {
                stateId: stateId || '',
                lgaId: lgaId || '',
                lgas: [],
                loading: false,
                // Location: idle | locating | added | error
                lat: lat || '',
                lng: lng || '',
                geo: (lat && lng) ? 'added' : 'idle',
                geoMsg: '',
                init() {
                    if (this.stateId) this.loadLgas(this.lgaId);
                },
                async loadLgas(selected = '') {
                    this.lgas = [];
                    this.lgaId = '';
                    if (!this.stateId) return;
                    this.loading = true;
                    try {
                        const r = await fetch(`/states/${this.stateId}/lgas`, { headers: { Accept: 'application/json' } });
                        this.lgas = await r.json();
                        await this.$nextTick();
                        this.lgaId = selected || '';
                    } finally {
                        this.loading = false;
                    }
                },
                locate() {
                    if (!navigator.geolocation) {
                        this.geo = 'error';
                        this.geoMsg = 'This device cannot share its location. You can skip this.';
                        return;
                    }
                    this.geo = 'locating';
                    this.geoMsg = '';
                    navigator.geolocation.getCurrentPosition(
                        (p) => {
                            this.lat = p.coords.latitude.toFixed(6);
                            this.lng = p.coords.longitude.toFixed(6);
                            this.geo = 'added';
                        },
                        (e) => {
                            this.geo = 'error';
                            this.geoMsg = e.code === 1
                                ? 'Location permission was denied. Allow it in your browser settings, or skip this.'
                                : 'We could not get your location. Try again, or skip this.';
                        },
                        { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 }
                    );
                },
                clearLocation() {
                    this.lat = '';
                    this.lng = '';
                    this.geo = 'idle';
                    this.geoMsg = '';
                },
            };
        }
    </script>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start lg:gap-8">

        {{-- ============ FORM ============ --}}
        <form method="POST" action="{{ route('report.store') }}" enctype="multipart/form-data"
              x-data="reportForm({{ (int) old('state_id') }}, {{ (int) old('lga_id') }}, @js(old('latitude')), @js(old('longitude')))"
              class="min-w-0 space-y-5">
            @csrf

            {{-- Honeypot: real users never see or fill this --}}
            <div class="hidden" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p class="font-semibold">We could not send your report yet.</p>
                    <p class="mt-0.5">Check the fields marked in red below and try again. Your answers are kept.</p>
                </div>
            @endif

            {{-- 1. Reporter --}}
            <section class="card shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="step-badge">1</span>
                    <div>
                        <h2 class="card-title">Your details</h2>
                        <p class="card-hint">We use these to contact you about this report.</p>
                    </div>
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="reporter_name" class="label">Full name</label>
                        <input id="reporter_name" name="reporter_name" value="{{ old('reporter_name') }}" required maxlength="120" autocomplete="name" class="field">
                        <x-input-error :messages="$errors->get('reporter_name')" class="mt-1.5" />
                    </div>
                    <div>
                        <label for="reporter_phone" class="label">Phone number</label>
                        <input id="reporter_phone" name="reporter_phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('reporter_phone') }}" required placeholder="0803 555 4471" class="field">
                        <x-input-error :messages="$errors->get('reporter_phone')" class="mt-1.5" />
                    </div>
                </div>
            </section>

            {{-- 2. Location --}}
            <section class="card shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="step-badge">2</span>
                    <div>
                        <h2 class="card-title">Where is the roadblock?</h2>
                        <p class="card-hint">The State and LGA decide which office receives your report.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="state_id" class="label">State</label>
                        <select id="state_id" name="state_id" x-model.number="stateId" @change="loadLgas()" required class="field">
                            <option value="">Select State</option>
                            @foreach ($states as $state)
                                <option value="{{ $state['id'] }}">{{ $state['name'] }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('state_id')" class="mt-1.5" />
                    </div>
                    <div>
                        <label for="lga_id" class="label">Local Government Area</label>
                        <select id="lga_id" name="lga_id" x-model.number="lgaId" :disabled="!stateId || loading" required class="field">
                            <option value="" x-text="loading ? 'Loading...' : 'Select LGA'"></option>
                            <template x-for="l in lgas" :key="l.id">
                                <option :value="l.id" x-text="l.name"></option>
                            </template>
                        </select>
                        <x-input-error :messages="$errors->get('lga_id')" class="mt-1.5" />
                    </div>
                    <div>
                        <label for="road_name" class="label">Name of road</label>
                        <input id="road_name" name="road_name" value="{{ old('road_name') }}" required maxlength="150" class="field">
                        <x-input-error :messages="$errors->get('road_name')" class="mt-1.5" />
                    </div>
                    <div>
                        <label for="landmark" class="label">Closest landmark</label>
                        <input id="landmark" name="landmark" value="{{ old('landmark') }}" required maxlength="150" placeholder="e.g. Ojota bus stop" class="field">
                        <x-input-error :messages="$errors->get('landmark')" class="mt-1.5" />
                    </div>
                </div>

                {{-- Location card: idle, locating, added, error --}}
                <div class="mt-5 rounded-lg border p-4 transition"
                     :class="{
                         'border-dashed border-gray-300 bg-gray-50': geo === 'idle' || geo === 'locating',
                         'border-jrb bg-jrb-light': geo === 'added',
                         'border-red-300 bg-red-50': geo === 'error'
                     }">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full"
                              :class="geo === 'added' ? 'bg-jrb text-white' : (geo === 'error' ? 'bg-red-100 text-red-700' : 'bg-white text-jrb ring-1 ring-gray-200')">
                            <svg x-show="geo !== 'added'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            <svg x-show="geo === 'added'" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </span>

                        <div class="min-w-0 flex-1" aria-live="polite">
                            <p class="text-sm font-medium text-gray-900">
                                <span x-show="geo === 'idle'">Add your exact location <span class="font-normal text-gray-500">(optional)</span></span>
                                <span x-show="geo === 'locating'" x-cloak>Finding your location...</span>
                                <span x-show="geo === 'added'" x-cloak>Location added</span>
                                <span x-show="geo === 'error'" x-cloak>Location not added</span>
                            </p>
                            <p class="mt-0.5 text-sm text-gray-600">
                                <span x-show="geo === 'idle'">Helps officers find the spot faster. Only use this if you are at the roadblock now.</span>
                                <span x-show="geo === 'locating'" x-cloak>Your browser may ask for permission. Choose Allow.</span>
                                <span x-show="geo === 'added'" x-cloak class="tabular-nums"><span x-text="lat"></span>, <span x-text="lng"></span></span>
                                <span x-show="geo === 'error'" x-cloak class="text-red-800" x-text="geoMsg"></span>
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button" @click="locate()" x-show="geo === 'idle' || geo === 'error'" class="btn-secondary !min-h-[2.5rem] w-full xs:w-auto">
                                    <svg class="h-4 w-4 text-jrb" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25M12 18.75V21M3 12h2.25M18.75 12H21M12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" /></svg>
                                    <span x-text="geo === 'error' ? 'Try again' : 'Use my location'">Use my location</span>
                                </button>

                                <button type="button" x-show="geo === 'locating'" x-cloak disabled class="btn-secondary !min-h-[2.5rem] w-full xs:w-auto">
                                    <svg class="h-4 w-4 animate-spin text-jrb" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-25" /><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round" /></svg>
                                    Locating
                                </button>

                                <button type="button" @click="clearLocation()" x-show="geo === 'added'" x-cloak class="btn-secondary !min-h-[2.5rem] w-full xs:w-auto">Remove</button>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="latitude" :value="lat">
                    <input type="hidden" name="longitude" :value="lng">
                </div>
            </section>

            {{-- 3. What is happening --}}
            <section class="card shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="step-badge">3</span>
                    <div>
                        <h2 class="card-title">What is happening?</h2>
                        <p class="card-hint">Say what you saw. Details help staff decide quickly.</p>
                    </div>
                </div>

                <fieldset class="mt-5">
                    <legend class="label">Are the people at the roadblock armed?</legend>
                    <div class="mt-2 grid grid-cols-1 gap-2 xs:grid-cols-3">
                        @foreach (\App\Enums\ArmedStatus::cases() as $a)
                            <label class="block">
                                <input type="radio" name="armed_status" value="{{ $a->value }}" @checked(old('armed_status') === $a->value) required class="peer sr-only">
                                <span class="choice">{{ $a->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('armed_status')" class="mt-1.5" />
                </fieldset>

                <fieldset class="mt-6">
                    <legend class="label">Who is at the roadblock? <span class="font-normal text-gray-500">(optional)</span></legend>
                    <div class="mt-2 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
                        @foreach ([
                            'irs' => 'IRS',
                            'police' => 'Police',
                            'enforcement_agent' => 'Enforcement agent',
                            'civilian_unknown' => 'Civilian / unknown',
                        ] as $value => $label)
                            <label class="block">
                                <input type="checkbox" name="actors[]" value="{{ $value }}" @checked(in_array($value, old('actors', []))) class="peer sr-only">
                                <span class="choice">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('actors.*')" class="mt-1.5" />
                </fieldset>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="reported_case_type" class="label">Type of issue <span class="font-normal text-gray-500">(optional)</span></label>
                        <select id="reported_case_type" name="reported_case_type" class="field">
                            <option value="">Not sure</option>
                            @foreach (config('jrb.case_types') as $slug => $type)
                                <option value="{{ $slug }}" @selected(old('reported_case_type') === $slug)>{{ $type['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="vehicle_plate" class="label">Vehicle plate <span class="font-normal text-gray-500">(optional)</span></label>
                        <input id="vehicle_plate" name="vehicle_plate" value="{{ old('vehicle_plate') }}" maxlength="12" placeholder="LND 482 XK" autocapitalize="characters" class="field">
                        <x-input-error :messages="$errors->get('vehicle_plate')" class="mt-1.5" />
                    </div>
                </div>

                <div class="mt-6">
                    <label for="description" class="label">Describe the issue</label>
                    <textarea id="description" name="description" rows="5" required minlength="10" maxlength="2000"
                              placeholder="e.g. Two officers are collecting cash from truck drivers and selling stickers. No receipt is given."
                              class="field">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
                </div>
            </section>

            {{-- 4. Evidence --}}
            <section class="card shadow-sm" x-data="{ names: [] }">
                <div class="flex items-start gap-3">
                    <span class="step-badge">4</span>
                    <div>
                        <h2 class="card-title">Evidence <span class="font-normal text-gray-500">(optional)</span></h2>
                        <p class="card-hint">Photos or a PDF help us act faster. Up to 3 files, JPG, PNG or PDF, 10 MB each.</p>
                    </div>
                </div>

                <label class="dropzone mt-5">
                    <svg class="h-7 w-7 text-jrb" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 7.5L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                    <span class="font-medium text-gray-900">Choose files or drop them here</span>
                    <span class="text-xs text-gray-500">On a phone you can take a photo</span>
                    <input type="file" name="evidence[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="sr-only"
                           @change="names = Array.from($event.target.files).map(f => f.name)">
                </label>

                <ul x-show="names.length" x-cloak class="mt-3 space-y-1.5 text-sm text-gray-700">
                    <template x-for="n in names" :key="n">
                        <li class="flex items-center gap-2 rounded-lg bg-gray-50 px-3 py-2">
                            <svg class="h-4 w-4 shrink-0 text-jrb" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                            <span class="truncate" x-text="n"></span>
                        </li>
                    </template>
                </ul>

                <x-input-error :messages="$errors->get('evidence')" class="mt-2" />
                <x-input-error :messages="$errors->get('evidence.*')" class="mt-2" />
            </section>

            {{-- Consent + submit --}}
            <section class="card shadow-sm">
                <label class="flex items-start gap-3">
                    <input type="checkbox" name="consent" value="1" @checked(old('consent')) required class="mt-0.5 h-5 w-5 shrink-0 rounded border-gray-300 text-jrb focus:ring-jrb">
                    <span class="text-sm text-gray-700">I agree that the Joint Revenue Board may use this information to investigate my report.</span>
                </label>
                <x-input-error :messages="$errors->get('consent')" class="mt-1.5" />

                <button type="submit" class="btn-primary mt-5 w-full sm:w-auto sm:px-10">Send report</button>
            </section>
        </form>

        {{-- ============ ASIDE ============ --}}
        <aside class="space-y-5 lg:sticky lg:top-24">
            <section class="card shadow-sm">
                <h2 class="card-title">What happens next</h2>
                <ol class="mt-4 space-y-4">
                    @foreach ([
                        ['You send the report', 'You get a reference number straight away.'],
                        ['JRB staff review it', 'Staff check the details and decide if it is valid.'],
                        ['Valid reports become cases', 'A case goes to the state office for that area.'],
                    ] as $i => [$head, $text])
                        <li class="flex gap-3">
                            <span class="step-badge !h-6 !w-6 !text-xs">{{ $i + 1 }}</span>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $head }}</p>
                                <p class="text-sm text-gray-600">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <a href="{{ route('status.form') }}" class="link mt-5 inline-block text-sm">Already reported? Check your status</a>
            </section>

            <section class="card shadow-sm">
                <h2 class="card-title">Need help?</h2>
                <p class="card-hint">Talk to the JRB Contact Centre.</p>
                <ul class="mt-3 space-y-1 text-sm">
                    @if ($phone)
                        <li><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex min-h-[2.25rem] items-center font-medium text-jrb hover:underline">{{ $phone }}</a></li>
                    @endif
                    @if ($email)
                        <li><a href="mailto:{{ $email }}" class="inline-flex min-h-[2.25rem] items-center break-all font-medium text-jrb hover:underline">{{ $email }}</a></li>
                    @endif
                    @if (! $phone && ! $email)
                        <li class="text-gray-500">Contact details will appear here.</li>
                    @endif
                </ul>
            </section>

            {{-- Placeholder wording: confirm with JRB before launch. --}}
            <section class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                <h2 class="text-sm font-semibold text-amber-900">Stay safe</h2>
                <p class="mt-1 text-sm text-amber-900/90">Report from a safe place. Do not approach, argue with or film the people at the roadblock if it puts you at risk.</p>
            </section>
        </aside>
    </div>
</x-public-layout>