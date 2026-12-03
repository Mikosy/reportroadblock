<?php

namespace App\Services;

use App\Enums\ArmedStatus;
use App\Enums\Channel;
use App\Enums\IntakeStatus;
use App\Enums\ReporterType;
use App\Models\Intake;
use App\Support\Reference;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IntakeService
{
    private const MAX_ATTEMPTS = 5;

    /**
     * @param  array<string, mixed>  $data    validated intake fields
     * @param  array<int, string>    $actors  ActorType values
     * @param  array<int, UploadedFile>  $files
     */
    public function createFromWeb(array $data, array $actors, array $files, ?string $ip): Intake
    {
        for ($attempt = 1; ; $attempt++) {
            try {
                return DB::transaction(fn () => $this->persist($data, $actors, $files, $ip));
            } catch (UniqueConstraintViolationException $e) {
                if ($attempt >= self::MAX_ATTEMPTS) {
                    throw $e;
                }
            }
        }
    }

    private function persist(array $data, array $actors, array $files, ?string $ip): Intake
    {
        $intake = Intake::create([
            ...$data,
            'reference' => Reference::make(),
            'channel' => Channel::Web,
            'received_at' => now(),
            'reporter_type' => ReporterType::Taxpayer,
            'status' => IntakeStatus::New,
            'ip_hash' => $ip ? hash_hmac('sha256', $ip, (string) config('jrb.phone_hash_key')) : null,
        ]);

        if ($actors) {
            $intake->actors()->createMany(array_map(
                fn (string $type) => ['type' => $type, 'armed_status' => ArmedStatus::Unknown->value],
                array_values($actors)
            ));
        }

        foreach ($files as $file) {
            $intake->attachments()->create([
                'path' => $file->store("evidence/{$intake->id}"), // private disk
                'original_name' => Str::limit($file->getClientOriginalName(), 150, ''),
                'mime' => $file->getMimeType() ?? 'application/octet-stream',
                'size' => $file->getSize(),
            ]);
        }

        // IntakeReceived event (ack SMS + staff notification) is added in doc 07.

        return $intake;
    }
}