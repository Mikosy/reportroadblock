<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Intake;
use App\Models\RoadblockCase;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim($request->string('q')->toString());

        $cases = collect();
        $intakes = collect();

        if (mb_strlen($q) >= 2) {
            $cases = RoadblockCase::query()
                ->with(['state', 'lga', 'office', 'assignee', 'intake'])
                ->where(function ($query) use ($q) {
                    $query->where('case_number', 'like', "%{$q}%")
                        ->orWhere('case_type', 'like', "%{$q}%")
                        ->orWhereHas('intake', function ($iq) use ($q) {
                            $iq->where('reference', 'like', "%{$q}%")
                                ->orWhere('vehicle_plate', 'like', "%{$q}%")
                                ->orWhere('reporter_name', 'like', "%{$q}%");
                        })
                        ->orWhereHas('office', function ($oq) use ($q) {
                            $oq->where('name', 'like', "%{$q}%");
                        });
                })
                ->latest('opened_at')
                ->latest('id')
                ->limit(20)
                ->get();

            $intakes = Intake::query()
                ->with(['state', 'lga', 'case'])
                ->where(function ($query) use ($q) {
                    $query->where('reference', 'like', "%{$q}%")
                        ->orWhere('vehicle_plate', 'like', "%{$q}%")
                        ->orWhere('reporter_name', 'like', "%{$q}%")
                        ->orWhere('reporter_phone', 'like', "%{$q}%");
                })
                ->latest('received_at')
                ->latest('id')
                ->limit(20)
                ->get();
        }

        return view('staff.search.index', [
            'q' => $q,
            'cases' => $cases,
            'intakes' => $intakes,
        ]);
    }
}