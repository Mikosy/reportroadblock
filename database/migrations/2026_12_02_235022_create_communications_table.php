<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('communications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('intake_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('case_id')->nullable()->constrained('cases')->cascadeOnDelete();
            $t->string('direction', 3);                        // out|in
            $t->string('channel', 10);                         // sms|email|call|note
            $t->string('recipient', 120)->nullable();
            $t->string('subject', 150)->nullable();
            $t->text('body');
            $t->string('status', 10)->default('queued');      // queued|sent|failed|received
            $t->string('provider_ref', 80)->nullable();
            $t->timestamp('sent_at')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();

            $t->index(['case_id', 'created_at']);              // case thread
            $t->index(['intake_id', 'created_at']);
            $t->index(['status', 'created_at']);               // retry worker
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communications');
    }
};