<?php

namespace App\Services;

use App\Enums\CaseStatus;
use App\Enums\IntakeStatus;
use App\Enums\Priority;
use App\Models\Intake;
use App\Models\Office;
use App\Models\RoadblockCase;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RoadblockCaseService
{
    /**
     * Create a RoadblockCase from an Intake (or standalone data) in one transaction.
     */
    public function createFromIntake(Intake $intake, array $attributes, User $actor): RoadblockCase
    {
        return DB::transaction(function () use ($intake, $attributes, $actor) {
            $stateId = $attributes['state_id'] ?? $intake->state_id;
            $lgaId = $attributes['lga_id'] ?? $intake->lga_id;
            $caseType = $attributes['case_type'] ?? $intake->reported_case_type ?? 'general';
            $priority = $attributes['priority'] ?? Priority::Normal;
            $openedAt = isset($attributes['opened_at']) ? Carbon::parse($attributes['opened_at']) : now();

            $officeId = $attributes['office_id'] ?? $this->resolveOfficeId($stateId, $lgaId);
            $assignedTo = $attributes['assigned_to'] ?? null;
            $status = $assignedTo ? CaseStatus::Assigned : CaseStatus::Open;

            $slaHours = (int) config("jrb.sla_hours.{$caseType}", config('jrb.sla_default_hours', 24));
            $slaDueAt = (clone $openedAt)->addHours(max(1, $slaHours));

            $case = RoadblockCase::create([
                'case_number' => 'TMP-' . random_int(1000, 9999),
                'intake_id' => $intake->id,
                'case_type' => $caseType,
                'status' => $status,
                'priority' => $priority,
                'state_id' => $stateId,
                'lga_id' => $lgaId,
                'office_id' => $officeId,
                'assigned_to' => $assignedTo,
                'opened_at' => $openedAt,
                'sla_due_at' => $slaDueAt,
                'created_by' => $actor->id,
            ]);

            $year = $openedAt->format('Y');
            $caseNumber = sprintf('RBC-%s-%06d', $year, $case->id);

            $case->update(['case_number' => $caseNumber]);

            $intake->update([
                'status' => IntakeStatus::Converted ?? $intake->status,
            ]);

            return $case->fresh(['state', 'lga', 'office', 'assignee', 'intake']);
        });
    }

    /**
     * Route to active LGA office -> active state-wide office -> null (unrouted).
     */
    public function resolveOfficeId(?int $stateId, ?int $lgaId): ?int
    {
        if ($lgaId) {
            $lgaOfficeId = Office::query()
                ->where('is_active', true)
                ->where('lga_id', $lgaId)
                ->value('id');

            if ($lgaOfficeId) {
                return (int) $lgaOfficeId;
            }
        }

        if ($stateId) {
            $stateOfficeId = Office::query()
                ->where('is_active', true)
                ->where('state_id', $stateId)
                ->whereNull('lga_id')
                ->value('id');

            if ($stateOfficeId) {
                return (int) $stateOfficeId;
            }
        }

        return null;
    }
}