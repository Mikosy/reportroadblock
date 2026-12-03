<x-public-layout title="Check report status">
    <div class="mx-auto max-w-xl">
        <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Check report status</h1>
        <p class="mt-2 text-gray-600">Enter the reference number and the phone number you used when you reported.</p>

        <form method="POST" action="{{ route('status.lookup') }}" class="card mt-8 space-y-5 shadow-sm">
            @csrf
            <div>
                <label for="reference" class="label">Reference number</label>
                <input id="reference" name="reference" value="{{ old('reference') }}" required placeholder="RB-7K3Q9M2X" autocapitalize="characters" autocomplete="off" class="field uppercase tabular-nums">
                <x-input-error :messages="$errors->get('reference')" class="mt-1.5" />
            </div>
            <div>
                <label for="phone" class="label">Phone number</label>
                <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required placeholder="0803 555 4471" class="field">
                <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
            </div>
            <button type="submit" class="btn-primary w-full sm:w-auto sm:px-10">Check status</button>
        </form>

        @if ($intake)
            <section class="card mt-5 shadow-sm" aria-live="polite">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm text-gray-500">Reference</p>
                        <p class="break-all text-xl font-bold tracking-wide text-jrb-dark tabular-nums">{{ $intake->reference }}</p>
                    </div>
                    <span class="pill">{{ $intake->status->publicLabel() }}</span>
                </div>

                <dl class="mt-5 divide-y divide-gray-100 text-sm">
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-gray-500">Received</dt>
                        <dd class="text-right font-medium text-gray-900">{{ $intake->received_at->format('j M Y, H:i') }}</dd>
                    </div>
                    @if ($intake->case)
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-gray-500">Case</dt>
                            <dd class="text-right font-medium text-gray-900">{{ $intake->case->case_number }}<br><span class="font-normal text-gray-600">{{ $intake->case->status->publicLabel() }}</span></dd>
                        </div>
                    @endif
                </dl>
            </section>
        @endif
    </div>
</x-public-layout>