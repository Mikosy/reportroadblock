<x-public-layout title="Report received">
    <div class="mx-auto max-w-xl">
        <div class="card text-center shadow-sm sm:p-10">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-jrb text-white">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
            </span>

            <h1 class="mt-5 text-2xl font-semibold tracking-tight sm:text-3xl">Report received</h1>
            <p class="mt-2 text-gray-600">Thank you. Keep this reference number to check progress later.</p>

            <p class="mt-6 inline-block max-w-full select-all break-all rounded-xl bg-jrb-light px-4 py-4 text-2xl font-bold tracking-widest text-jrb-dark tabular-nums sm:px-6 sm:text-3xl">{{ $reference }}</p>

            <p class="mt-4 text-sm text-gray-600">To check progress, enter this reference and the phone number you gave.</p>

            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('status.form') }}" class="btn-primary">Check status</a>
                <a href="{{ route('report.create') }}" class="btn-secondary">Report another roadblock</a>
            </div>
        </div>
    </div>
</x-public-layout>