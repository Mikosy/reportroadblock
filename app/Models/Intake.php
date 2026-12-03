<?php

namespace App\Models;

use App\Enums\ArmedStatus;
use App\Enums\Channel;
use App\Enums\IntakeStatus;
use App\Enums\ReporterType;
use App\Support\Phone;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Crypt;

class Intake extends Model
{
    protected $fillable = [
        'reference', 'channel', 'received_at', 'reporter_name', 'reporter_phone',
        'reporter_type', 'reported_case_type', 'description', 'armed_status',
        'state_id', 'lga_id', 'road_name', 'landmark', 'area', 'latitude', 'longitude',
        'vehicle_plate', 'status', 'no_case_reason', 'no_case_note', 'created_by', 'ip_hash',
    ];

    protected $hidden = ['reporter_phone', 'reporter_phone_hash', 'ip_hash'];

    protected function casts(): array
    {
        return [
            'channel' => Channel::class,
            'reporter_type' => ReporterType::class,
            'armed_status' => ArmedStatus::class,
            'status' => IntakeStatus::class,
            'received_at' => 'datetime',
            'latitude' => 'decimal:6',
            'longitude' => 'decimal:6',
        ];
    }

    /** Set: stores encrypted phone + HMAC hash for lookup. Get: decrypted, normalised phone. */
    protected function reporterPhone(): Attribute
    {
        return Attribute::make(
            get: fn (?string $v) => $v ? Crypt::decryptString($v) : null,
            set: function (string $v) {
                $n = Phone::normalize($v);

                return [
                    'reporter_phone' => Crypt::encryptString($n),
                    'reporter_phone_hash' => Phone::hash($n),
                ];
            },
        );
    }

    protected function vehiclePlate(): Attribute
    {
        return Attribute::make(
            set: fn (?string $v) => $v ? strtoupper(preg_replace('/[\s-]+/', '', $v)) : null,
        );
    }

    public function scopeLookup(Builder $q, string $reference, string $phone): Builder
    {
        return $q->where('reference', $reference)
            ->where('reporter_phone_hash', Phone::hash(Phone::normalize($phone)));
    }

    public function scopeTriage(Builder $q): Builder
    {
        return $q->where('status', IntakeStatus::New->value)->orderBy('received_at');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function lga(): BelongsTo
    {
        return $this->belongsTo(Lga::class);
    }

    public function actors(): HasMany
    {
        return $this->hasMany(IntakeActor::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(IntakeAttachment::class);
    }

    public function case(): HasOne
    {
        return $this->hasOne(RoadblockCase::class);
    }

    public function communications(): HasMany
    {
        return $this->hasMany(Communication::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}