<?php

namespace App\Models;

use App\Enums\ActorType;
use App\Enums\ArmedStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntakeActor extends Model
{
    public $timestamps = false;

    protected $fillable = ['intake_id', 'type', 'armed_status', 'description'];

    protected function casts(): array
    {
        return [
            'type' => ActorType::class,
            'armed_status' => ArmedStatus::class,
        ];
    }

    public function intake(): BelongsTo
    {
        return $this->belongsTo(Intake::class);
    }
}