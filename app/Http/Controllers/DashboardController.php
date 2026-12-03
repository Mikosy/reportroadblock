<?php

namespace App\Http\Controllers;

use App\Enums\CaseStatus;
use App\Models\Intake;
use App\Models\RoadblockCase;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $triageCount = Intake::query()->triage()->count();

        $totalIntakesCount = Intake::query()->count();

        $openCasesCount = RoadblockCase::query()->active()->count();

        $breachedCasesCount = RoadblockCase::query()->breached()->count();

        $openedLast7DaysCount = RoadblockCase::query()
            ->where('opened_at', '>=', now()->subDays(7))
            ->count();

        $topStates = RoadblockCase::query()
            ->active()
            ->whereNotNull('state_id')
            ->join('states', 'cases.state_id', '=', 'states.id')
            ->select('states.id', 'states.name', DB::raw('COUNT(cases.id) as open_cases_count'))
            ->groupBy('states.id', 'states.name')
            ->orderByDesc('open_cases_count')
            ->limit(5)
            ->get();

        $unroutedCount = RoadblockCase::query()
            ->active()
            ->whereNull('office_id')
            ->count();

        return view('dashboard', [
            'triageCount' => $triageCount,
            'openCasesCount' => $openCasesCount,
            'breachedCasesCount' => $breachedCasesCount,
            'openedLast7DaysCount' => $openedLast7DaysCount,
            'totalIntakesCount' => Intake::query()->count(),
            'topStates' => $topStates,
            'unroutedCount' => $unroutedCount,
        ]);
    }
}