<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\State;
use App\Services\IntakeService;
use App\Support\Reference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function create(): View
    {
        // Cache plain arrays only. Eloquent objects do not survive the cache
        // when config/cache.php restricts serializable_classes.
        $states = Cache::rememberForever(
            'states:list:v2',
            fn () => State::orderBy('name')->get(['id', 'name'])->toArray()
        );

        return view('report.create', compact('states'));
    }

    public function store(StoreReportRequest $request, IntakeService $service): RedirectResponse
    {
        // Honeypot: bots get a fake success, nothing is stored.
        if ($request->filled('website')) {
            return redirect()->route('report.received')->with('last_reference', Reference::make());
        }

        $v = $request->safe();

        $intake = $service->createFromWeb(
            $v->except(['actors', 'evidence', 'consent', 'website']),
            $v->actors ?? [],
            $request->file('evidence', []),
            $request->ip(),
        );

        $request->session()->put('last_reference', $intake->reference);

        return redirect()->route('report.received');
    }

    public function received(Request $request): View|RedirectResponse
    {
        $reference = $request->session()->get('last_reference');

        if (! $reference) {
            return redirect()->route('report.create');
        }

        return view('report.received', compact('reference'));
    }
}