<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('intakes', function (Blueprint $t) {
            $t->id();
            $t->char('reference', 11)->unique();               // RB-XXXXXXXX
            $t->string('channel', 12);                         // call|sms|ussd|whatsapp|web|walkin|other
            $t->timestamp('received_at');
            $t->string('reporter_name', 120);
            $t->text('reporter_phone');                        // encrypted cast
            $t->char('reporter_phone_hash', 64);               // HMAC for lookup
            $t->string('reporter_type', 10)->default('taxpayer'); // taxpayer|enforcer|other
            $t->string('reported_case_type', 40)->nullable();  // what reporter/agent said; cases.case_type is the confirmed value
            $t->text('description');
            $t->string('armed_status', 8)->default('unknown'); // armed|unarmed|unknown
            $t->unsignedTinyInteger('state_id');
            $t->unsignedSmallInteger('lga_id');
            $t->string('road_name', 150);
            $t->string('landmark', 150);                       // closest landmark / bus stop
            $t->string('area', 100)->nullable();
            $t->decimal('latitude', 9, 6)->nullable();
            $t->decimal('longitude', 9, 6)->nullable();
            $t->string('vehicle_plate', 12)->nullable();       // normalised, upper, no spaces
            $t->string('status', 10)->default('new');          // new|converted|dismissed
            $t->string('no_case_reason', 40)->nullable();
            $t->string('no_case_note', 255)->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->char('ip_hash', 64)->nullable();
            $t->timestamps();

            $t->foreign('state_id')->references('id')->on('states');
            $t->foreign('lga_id')->references('id')->on('lgas');

            $t->index(['status', 'received_at']);              // review queue
            $t->index(['state_id', 'lga_id', 'received_at']);  // area reports
            $t->index('reporter_phone_hash');                  // status lookup
            $t->index('vehicle_plate');                        // plate search
            $t->index('received_at');                          // intake log paging
        });

        Schema::create('intake_actors', function (Blueprint $t) {
            $t->id();
            $t->foreignId('intake_id')->constrained()->cascadeOnDelete();
            $t->string('type', 16);                            // irs|police|enforcement_agent|civilian_unknown
            $t->string('armed_status', 8)->default('unknown');
            $t->string('description', 255)->nullable();
            $t->index('intake_id');
        });

        Schema::create('intake_attachments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('intake_id')->constrained()->cascadeOnDelete();
            $t->string('path', 255);
            $t->string('original_name', 150);
            $t->string('mime', 60);
            $t->unsignedInteger('size');
            $t->timestamps();
            $t->index('intake_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intake_attachments');
        Schema::dropIfExists('intake_actors');
        Schema::dropIfExists('intakes');
    }
};