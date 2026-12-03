@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-lg bg-jrb-light px-3 py-2 text-sm font-medium text-jrb-dark dark:bg-jrb/25 dark:text-jrb-bright']) }} role="status">
        {{ $status }}
    </div>
@endif