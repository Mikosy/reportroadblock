<?php

namespace App\Http\Controllers\Staff;

use App\Enums\CaseStatus;
use App\Enums\Priority;
use App\Http\Controllers\Controller;
use App\Models\Intake;
use App\Models\Office;
use App\Models\RoadblockCase;
use App\Models\State;
use App\Models\User;
use App\Services\RoadblockCaseService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoadblockCaseController extends Controller
{
    public function __construct(
        private readonly RoadblockCaseService $caseService
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'status' => $request->string('status')->toString(),
            'state_id' => $request->string('state_id')->toString(),
            'office_id' => $request->string('office_id')->toString(),
            'sla' => $request->string('sla')->toString(),
            'q' => trim($request->string('q')->toString()),
        ];

        $query = RoadblockCase::query()
            ->with(['state', 'lga', 'office', 'assignee', 'intake'])
            ->latest('opened_at')
            ->latest('id');

        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if ($filters['state_id'] !== '') {
            $query->where('state_id', (int) $filters['state_id']);
        }

        if ($filters['office_id'] !== '') {
            $query->where('office_id', (int) $filters['office_id']);
        }

        if ($filters['sla'] === 'breached') {
            $query->whereNotNull('sla_due_at')
                ->where('sla_due_at', '<', now())
                ->whereIn('status', CaseStatus::active());
        }

        if ($filters['q'] !== '') {
            $term = $filters['q'];
            $query->where(function ($sub) use ($term) {
                $sub->where('case_number', 'like', "%{$term}%")
                    ->orWhere('case_type', 'like', "%{$term}%")
                    ->orWhereHas('intake', function ($iq) use ($term) {
                        $iq->where('reference', 'like', "%{$term}%")
                            ->orWhere('vehicle_plate', 'like', "%{$term}%")
                            ->orWhere('reporter_name', 'like', "%{$term}%");
                    });
            });
        }

        $cases = $query->paginate(15)->withQueryString();
        $states = State::orderBy('name')->get(['id', 'name']);
        $offices = Office::orderBy('name')->get(['id', 'name']);
        $statuses = CaseStatus::cases();

        return view('staff.cases.index', compact('cases', 'states', 'offices', 'statuses', 'filters'));
    }

    public function create(Request $request): View
    {
        $states = State::orderBy('name')->get(['id', 'name']);
        $offices = Office::orderBy('name')->get(['id', 'name']);
        $staffUsers = User::orderBy('name')->get(['id', 'name']);
        $priorities = Priority::cases();
        $slaCaseTypes = array_keys(config('sla.case_types', [
            'unauthorized_collection' => 24,
            'sticker_sales' => 24,
            'illegal_roadblock' => 12,
            'general' => 48,
        ]));

        $selectedIntake = null;
        if ($request->filled('intake_id')) {
            $selectedIntake = Intake::with(['state', 'lga'])->find($request->integer('intake_id'));
        }

        $availableIntakes = Intake::whereDoesntHave('case')
            ->latest('received_at')
            ->limit(50)
            ->get(['id', 'reference', 'reporter_name', 'state_id', 'lga_id']);

        return view('staff.cases.create', compact(
            'states',
            'offices',
            'staffUsers',
            'priorities',
            'slaCaseTypes',
            'selectedIntake',
            'availableIntakes'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'intake_id' => ['nullable', 'integer', 'exists:intakes,id'],
            'case_type' => ['required', 'string', 'max:100'],
            'priority' => ['nullable', Rule::enum(Priority::class)],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'lga_id' => ['nullable', 'integer', 'exists:lgas,id'],
            'office_id' => ['nullable', 'integer', 'exists:offices,id'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'opened_at' => ['nullable', 'date'],
            'summary' => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            $case = DB::transaction(function () use ($request, $validated) {
                $intake = ! empty($validated['intake_id'])
                    ? Intake::findOrFail((int) $validated['intake_id'])
                    : null;

                if ($intake) {
                    return $this->caseService->createFromIntake($intake, [
                        'case_type' => $validated['case_type'],
                        'priority' => $validated['priority'] ?? Priority::Normal->value,
                        'state_id' => (int) $validated['state_id'],
                        'lga_id' => isset($validated['lga_id']) ? (int) $validated['lga_id'] : null,
                        'office_id' => isset($validated['office_id']) ? (int) $validated['office_id'] : null,
                        'assigned_to' => isset($validated['assigned_to']) ? (int) $validated['assigned_to'] : null,
                        'opened_at' => $validated['opened_at'] ?? now(),
                        'summary' => $validated['summary'] ?? null,
                    ], $request->user());
                }

                $slaHours = (int) config("sla.case_types.{$validated['case_type']}", 24);
                $openedAt = ! empty($validated['opened_at']) ? now()->parse($validated['opened_at']) : now();

                $case = RoadblockCase::create([
                    'case_number' => 'TMP-' . random_int(1000, 9999),
                    'intake_id' => null,
                    'case_type' => $validated['case_type'],
                    'status' => CaseStatus::Open->value ?? 'open',
                    'priority' => $validated['priority'] ?? Priority::Normal->value,
                    'state_id' => (int) $validated['state_id'],
                    'lga_id' => isset($validated['lga_id']) ? (int) $validated['lga_id'] : null,
                    'office_id' => isset($validated['office_id']) ? (int) $validated['office_id'] : null,
                    'assigned_to' => isset($validated['assigned_to']) ? (int) $validated['assigned_to'] : null,
                    'opened_at' => $openedAt,
                    'sla_due_at' => $openedAt->copy()->addHours($slaHours),
                    'summary' => $validated['summary'] ?? null,
                    'created_by' => $request->user()->id,
                ]);

                $case->update([
                    'case_number' => sprintf('RBC-%s-%06d', $openedAt->format('Y'), $case->id),
                ]);

                return $case->fresh();
            });
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'case' => 'Unable to save case due to a database constraint or column limit. Please review your inputs.',
                ]);
        }

        return redirect()
            ->route('staff.cases.show', $case)
            ->with('status', "Case {$case->case_number} created.");
    }

    public function show(RoadblockCase $case): View
    {
        $case->load([
            'intake.state',
            'intake.lga',
            'intake.actors',
            'intake.attachments',
            'state',
            'lga',
            'office',
            'assignee',
            'creator',
        ]);

        return view('staff.cases.show', compact('case'));
    }

    
    public function edit(RoadblockCase $case): View
    {
        $states = State::orderBy('name')->get(['id', 'name']);
        $offices = Office::orderBy('name')->get(['id', 'name']);
        $staffUsers = User::orderBy('name')->get(['id', 'name']);
        $priorities = Priority::cases();
        $slaCaseTypes = array_keys(config('sla.case_types', [
            'unauthorized_collection' => 24,
            'sticker_sales' => 24,
            'illegal_roadblock' => 12,
            'general' => 48,
        ]));

        return view('staff.cases.edit', compact('case', 'states', 'offices', 'staffUsers', 'priorities', 'slaCaseTypes'));
    }

    public function update(Request $request, RoadblockCase $case): RedirectResponse
    {
        $validated = $request->validate([
            'case_type' => ['required', 'string', 'max:100'],
            'priority' => ['required', Rule::enum(Priority::class)],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'lga_id' => ['nullable', 'integer', 'exists:lgas,id'],
            'office_id' => ['nullable', 'integer', 'exists:offices,id'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'resolution_note' => ['nullable', 'string', 'max:2000'],
            'summary' => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            $case->update([
                'case_type' => $validated['case_type'],
                'priority' => $validated['priority'],
                'state_id' => (int) $validated['state_id'],
                'lga_id' => isset($validated['lga_id']) ? (int) $validated['lga_id'] : null,
                'office_id' => isset($validated['office_id']) ? (int) $validated['office_id'] : null,
                'assigned_to' => isset($validated['assigned_to']) ? (int) $validated['assigned_to'] : null,
                'resolution_note' => $validated['resolution_note'] ?? $case->resolution_note,
                'summary' => $validated['summary'] ?? $case->summary,
            ]);
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'case' => 'Could not update case due to a database error. Please verify all fields.',
                ]);
        }

        return redirect()
            ->route('staff.cases.show', $case)
            ->with('status', "Case {$case->case_number} updated.");
    }

    public function resolve(Request $request, RoadblockCase $case): RedirectResponse
    {
        $validated = $request->validate([
            'resolution_note' => ['required', 'string', 'max:2000'],
        ]);

        $case->update([
            'status' => CaseStatus::Resolved->value ?? 'resolved',
            'resolution_note' => $validated['resolution_note'],
            'resolved_at' => now(),
            'resolved_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('staff.cases.show', $case)
            ->with('status', "Case {$case->case_number} marked as resolved.");
    }

    public function close(Request $request, RoadblockCase $case): RedirectResponse
    {
        $case->update([
            'status' => CaseStatus::Closed->value ?? 'closed',
            'closed_at' => now(),
            'closed_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('staff.cases.show', $case)
            ->with('status', "Case {$case->case_number} closed.");
    }

    public function reopen(Request $request, RoadblockCase $case): RedirectResponse
    {
        $nextStatus = $case->assigned_to
            ? CaseStatus::Assigned->value
            : CaseStatus::Open->value;

        $case->update([
            'status' => $nextStatus,
            'closed_at' => null,
        ]);

        return redirect()
            ->route('staff.cases.show', $case)
            ->with('status', "Case {$case->case_number} reopened.");
    }

    public function destroy(RoadblockCase $case): RedirectResponse
    {
        if (! Auth::user()?->isAdmin()) {
            abort(403);
        }

        $number = $case->case_number;
        $case->delete();

        return redirect()
            ->route('staff.cases.index')
            ->with('status', "Case {$number} deleted.");
    }
}