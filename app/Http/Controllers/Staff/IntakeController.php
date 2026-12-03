<?php

namespace App\Http\Controllers\Staff;

use App\Enums\ActorType;
use App\Enums\ArmedStatus;
use App\Enums\Channel;
use App\Enums\IntakeStatus;
use App\Enums\ReporterType;
use App\Http\Controllers\Controller;
use App\Models\Intake;
use App\Models\IntakeAttachment;
use App\Models\State;
use App\Services\RoadblockCaseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use App\Support\Reference;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Database\QueryException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IntakeController extends Controller
{
    public function __construct(
        private readonly RoadblockCaseService $caseService,
    ) {}

    public function index(Request $request): View
    {
        $query = Intake::query()
            ->with(['state:id,name', 'lga:id,name', 'case:id,intake_id,case_number,status'])
            ->orderByDesc('received_at')
            ->orderByDesc('id');

        if ($request->filled('channel')) {
            $query->where('channel', $request->string('channel'));
        }

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->integer('state_id'));
        }

        if ($request->filled('from')) {
            $query->whereDate('received_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('received_at', '<=', $request->date('to'));
        }

        $intakes = $query->cursorPaginate(20)->withQueryString();
        $states = State::query()->orderBy('name')->get(['id', 'name']);

        return view('staff.intakes.index', [
            'intakes' => $intakes,
            'states' => $states,
            'channels' => Channel::cases(),
            'filters' => $request->only(['channel', 'state_id', 'from', 'to']),
        ]);
    }

    public function triage(): View
    {
        $intakes = Intake::query()
            ->triage()
            ->with(['state:id,name', 'lga:id,name', 'actors'])
            ->cursorPaginate(20);

        return view('staff.intakes.triage', [
            'intakes' => $intakes,
            'noCaseReasons' => $this->noCaseReasons(),
        ]);
    }

    public function create(): View
    {
        $states = State::query()->orderBy('name')->get(['id', 'name']);

        return view('staff.intakes.create', [
            'states' => $states,
            'channels' => Channel::cases(),
            'reporterTypes' => ReporterType::cases(),
            'actorTypes' => ActorType::cases(),
            'armedStatuses' => ArmedStatus::cases(),
            'noCaseReasons' => $this->noCaseReasons(),
            'slaCaseTypes' => array_keys((array) config('jrb.sla_hours', ['unauthorized_collection' => 24, 'general' => 24])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $createCase = $request->boolean('create_case', true);

        $validated = $request->validate([
            'channel' => ['required', Rule::enum(Channel::class)],
            'received_at' => ['required', 'date'],
            'reporter_name' => ['required', 'string', 'max:120'],
            'reporter_phone' => ['required', 'string', 'max:30'],
            'reporter_type' => ['required', Rule::enum(ReporterType::class)],
            'reported_case_type' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'armed_status' => ['nullable', Rule::enum(ArmedStatus::class)],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'lga_id' => ['nullable', 'integer', 'exists:lgas,id'],
            'area' => ['nullable', 'string', 'max:120'],
            'road_name' => ['nullable', 'string', 'max:160'],
            'landmark' => ['nullable', 'string', 'max:160'],
            'vehicle_plate' => ['nullable', 'string', 'max:30'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'create_case' => ['nullable', 'boolean'],
            'no_case_reason' => [
                Rule::requiredIf(! $createCase),
                'nullable',
                'string',
                Rule::in(array_keys($this->noCaseReasons())),
            ],
            'no_case_note' => ['nullable', 'string', 'max:1000'],
            'actors' => ['nullable', 'array'],
            'actors.*.type' => ['required_with:actors.*.description', Rule::enum(ActorType::class)],
            'actors.*.armed_status' => ['nullable', Rule::enum(ArmedStatus::class)],
            'actors.*.description' => ['nullable', 'string', 'max:500'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);

        $createdCase = null;

        $intake = DB::transaction(function () use ($request, $validated, $createCase, &$createdCase) {
            do {
                $reference = Reference::make();
            } while (Intake::where('reference', $reference)->exists());

            $intake = Intake::create([
                'reference' => $reference,
                'channel' => $validated['channel'],
                'received_at' => $validated['received_at'],
                'reporter_name' => $validated['reporter_name'],
                'reporter_phone' => $validated['reporter_phone'],
                'reporter_type' => $validated['reporter_type'],
                'reported_case_type' => $validated['reported_case_type'] ?? null,
                'description' => $validated['description'],
                'armed_status' => $validated['armed_status'] ?? ArmedStatus::Unknown->value,
                'state_id' => $validated['state_id'],
                'lga_id' => $validated['lga_id'] ?? null,
                'area' => $validated['area'] ?? null,
                'road_name' => $validated['road_name'] ?? null,
                'landmark' => $validated['landmark'] ?? null,
                'vehicle_plate' => $validated['vehicle_plate'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'status' => IntakeStatus::New->value,
                'no_case_reason' => $createCase ? null : ($validated['no_case_reason'] ?? 'other'),
                'no_case_note' => $createCase ? null : ($validated['no_case_note'] ?? null),
                'created_by' => $request->user()->id,
                'ip_hash' => hash('sha256', (string) $request->ip()),
            ]);

            foreach ($validated['actors'] ?? [] as $actorRow) {
                $desc = trim((string) ($actorRow['description'] ?? ''));
                $type = $actorRow['type'] ?? null;

                if ($type && ($desc !== '' || ! empty($actorRow['armed_status']))) {
                    $intake->actors()->create([
                        'type' => $type,
                        'armed_status' => $actorRow['armed_status'] ?? ArmedStatus::Unknown->value,
                        'description' => $desc !== '' ? $desc : null,
                    ]);
                }
            }

            foreach ($request->file('attachments', []) as $file) {
                $path = $file->store("intakes/{$intake->id}", 'local');
                $intake->attachments()->create([
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType() ?? 'application/octet-stream',
                    'size' => $file->getSize() ?? 0,
                ]);
            }

            if ($createCase) {
                $createdCase = $this->caseService->createFromIntake($intake, [
                    'case_type' => $validated['reported_case_type'] ?? 'general',
                    'state_id' => (int) $validated['state_id'],
                    'lga_id' => isset($validated['lga_id']) ? (int) $validated['lga_id'] : null,
                    'opened_at' => $validated['received_at'],
                ], $request->user());
            }

            return $intake;
        });

        if ($createdCase) {
            return redirect()
                ->route('staff.intakes.show', $intake)
                ->with('status', "Intake {$intake->reference} recorded and converted to case {$createdCase->case_number}.");
        }

        return redirect()
            ->route('staff.intakes.show', $intake)
            ->with('status', "Intake {$intake->reference} saved without creating a case.");
    }

    public function show(Intake $intake): View
    {
        $intake->load(['state', 'lga', 'actors', 'attachments', 'case.office', 'creator']);

        $signedUrls = [];
        foreach ($intake->attachments as $attachment) {
            $signedUrls[$attachment->id] = URL::temporarySignedRoute(
                'staff.intakes.attachments.show',
                now()->addMinutes(15),
                ['intake' => $intake->id, 'attachment' => $attachment->id],
            );
        }

        return view('staff.intakes.show', [
            'intake' => $intake,
            'signedUrls' => $signedUrls,
        ]);
    }

    public function edit(Intake $intake): View
    {
        $intake->load(['actors', 'attachments']);
        $states = State::query()->orderBy('name')->get(['id', 'name']);

        return view('staff.intakes.edit', [
            'intake' => $intake,
            'states' => $states,
            'channels' => Channel::cases(),
            'reporterTypes' => ReporterType::cases(),
            'actorTypes' => ActorType::cases(),
            'armedStatuses' => ArmedStatus::cases(),
            'noCaseReasons' => $this->noCaseReasons(),
        ]);
    }

    public function update(Request $request, Intake $intake): RedirectResponse
    {
        $validated = $request->validate([
            'channel' => ['required', Rule::enum(Channel::class)],
            'reporter_name' => ['required', 'string', 'max:120'],
            'reporter_type' => ['required', Rule::enum(ReporterType::class)],
            'reported_case_type' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'armed_status' => ['nullable', Rule::enum(ArmedStatus::class)],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'lga_id' => ['nullable', 'integer', 'exists:lgas,id'],
            'area' => ['nullable', 'string', 'max:120'],
            'road_name' => ['nullable', 'string', 'max:160'],
            'landmark' => ['nullable', 'string', 'max:160'],
            'vehicle_plate' => ['nullable', 'string', 'max:30'],
            'no_case_reason' => ['nullable', 'string', Rule::in(array_keys($this->noCaseReasons()))],
            'no_case_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $intake->update($validated);

        return redirect()
            ->route('staff.intakes.show', $intake)
            ->with('status', "Intake {$intake->reference} updated.");
    }

    public function destroy(Request $request, Intake $intake): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        DB::transaction(function () use ($intake) {
            foreach ($intake->attachments as $attachment) {
                Storage::disk('local')->delete($attachment->path);
            }
            $intake->delete();
        });

        return redirect()
            ->route('staff.intakes.index')
            ->with('status', "Intake {$intake->reference} deleted.");
    }

    public function convertToCase(Request $request, Intake $intake): RedirectResponse
    {
        if ($intake->case) {
            return redirect()
                ->route('staff.intakes.show', $intake)
                ->with('status', "Intake {$intake->reference} is already linked to case {$intake->case->case_number}.");
        }

        $validated = $request->validate([
            'case_type' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $case = $this->caseService->createFromIntake($intake, [
                'case_type' => $validated['case_type'] ?? ($intake->reported_case_type ?: 'general'),
                'state_id' => $intake->state_id,
                'lga_id' => $intake->lga_id,
            ], $request->user());
        } catch (QueryException $e) {
            report($e);

            return back()->withErrors([
                'case' => 'Could not create the case due to a database constraint or column limit. Please verify case data and try again.',
            ]);
        }

        $redirectTo = url()->previous() === route('staff.intakes.triage')
            ? route('staff.intakes.triage')
            : route('staff.intakes.show', $intake);

        return redirect($redirectTo)
            ->with('status', "Converted {$intake->reference} into case {$case->case_number}.");
    }

    public function dismiss(Request $request, Intake $intake): RedirectResponse
    {
        $validated = $request->validate([
            'no_case_reason' => ['required', 'string', Rule::in(array_keys($this->noCaseReasons()))],
            'no_case_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $intake->update([
            'status' => IntakeStatus::Dismissed->value,
            'no_case_reason' => $validated['no_case_reason'],
            'no_case_note' => $validated['no_case_note'] ?? null,
        ]);

        return redirect()
            ->route('staff.intakes.triage')
            ->with('status', "Intake {$intake->reference} dismissed ({$validated['no_case_reason']}).");
    }

    public function attachment(Intake $intake, IntakeAttachment $attachment): StreamedResponse
    {
        abort_unless($attachment->intake_id === $intake->id, 404);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }

    /**
     * @return array<string, string>
     */
    private function noCaseReasons(): array
    {
        return [
            'duplicate_report' => 'Duplicate report',
            'insufficient_information' => 'Insufficient information',
            'not_jrb_matter' => 'Not a JRB matter',
            'other' => 'Other',
        ];
    }
}