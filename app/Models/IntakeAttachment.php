<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntakeAttachment extends Model
{
    protected $fillable = ['intake_id', 'path', 'original_name', 'mime', 'size'];

    public function intake(): BelongsTo
    {
        return $this->belongsTo(Intake::class);
    }
}