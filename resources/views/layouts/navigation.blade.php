@php
    $triageBadge = \App\Models\Intake::query()->triage()->count();
@endphp
<nav aria-label="Staff sidebar" class="space-y-4">
    <div>
        <p class="px-3 text-[11px] font-semibold tracking-wider text-gray-400 uppercase dark:text-gray-500">
            Overview
        </p>

        <ul class="mt-2 space-y-1 text-sm">
            <li>
                <a href="{{ route('dashboard') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 font-medium transition',
                       'bg-jrb-light text-jrb-dark dark:bg-jrb/20 dark:text-jrb-bright' => request()->routeIs('dashboard'),
                       'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-ink-800' => ! request()->routeIs('dashboard'),
                   ])>
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>

            <li x-data="{ open: true }" class="pt-0.5">
                <button type="button"
                        @click="open = ! open"
                        :aria-expanded="open"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 font-medium text-gray-800 transition hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-ink-800">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0 text-jrb dark:text-jrb-bright" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <span>Intake</span>
                    </span>
                    <svg :class="open ? 'rotate-180' : ''" class="h-4 w-4 text-gray-400 transition-transform duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <ul x-show="open"
                    x-cloak
                    class="ml-5 mt-1 space-y-1 border-l border-gray-200 pl-3 text-[13px] dark:border-ink-700">
                    <li>
                        <a href="{{ Route::has('staff.intakes.index') ? route('staff.intakes.index') : route('dashboard') }}"
                           class="block rounded-lg px-2.5 py-1.5 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-ink-800">
                            Intakes
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('staff.intakes.create') ? route('staff.intakes.create') : route('dashboard') }}"
                           class="block rounded-lg px-2.5 py-1.5 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-ink-800">
                            Record intake
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('staff.intakes.triage') ? route('staff.intakes.triage') : route('dashboard') }}"
                           class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-ink-800">
                            <span>Triage queue</span>
                            @if ($triageBadge > 0)
                                <span class="rounded-full bg-red-100 px-1.5 py-0.5 text-[11px] font-semibold text-red-700 dark:bg-red-950 dark:text-red-300">{{ $triageBadge }}</span>
                            @endif
                        </a>
                    </li>
                    
                    <!-- <li>
                        <a href="{{ Route::has('staff.offices.index') ? route('staff.offices.index') : route('dashboard') }}"
                           class="block rounded-lg px-2.5 py-1.5 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-ink-800">
                            Configuration
                        </a>
                    </li> -->
                </ul>
            </li>

            <li class="pt-0.5">
                <a href="{{ Route::has('staff.cases.index') ? route('staff.cases.index') : route('dashboard') }}"
                   class="flex items-center gap-2.5 rounded-lg px-3 py-2 font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-ink-800">
                    <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    <span>Cases</span>
                </a>
            </li>

            <li>
                <span class="flex cursor-default items-center gap-2.5 rounded-lg px-3 py-2 font-medium text-gray-700 dark:text-gray-300">
                    <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    <span>Communication</span>
                </span>
            </li>

            <li>
                <span class="flex cursor-default items-center gap-2.5 rounded-lg px-3 py-2 font-medium text-gray-700 dark:text-gray-300">
                    <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span>Notifications</span>
                </span>
            </li>
        </ul>
    </div>
</nav>