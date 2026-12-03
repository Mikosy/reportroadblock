<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $t) {
            $t->id();
            $t->string('case_number', 16)->unique();           // RBC-2026-000123
            $t->foreignId('intake_id')->unique()->constrained(); // 1 intake -> max 1 case
            $t->string('case_type', 40);
            $t->string('status', 12)->default('open');         // open|assigned|in_progress|resolved|closed
            $t->string('priority', 8)->default('normal');      // low|normal|high|urgent
            // denormalised from intake so queues need no join
            $t->unsignedTinyInteger('state_id');
            $t->unsignedSmallInteger('lga_id');
            $t->foreignId('office_id')->nullable()->constrained('offices')->nullOnDelete();
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('opened_at');
            $t->timestamp('sla_due_at')->nullable();
            $t->timestamp('resolved_at')->nullable();
            $t->text('resolution_note')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();

            $t->foreign('state_id')->references('id')->on('states');
            $t->foreign('lga_id')->references('id')->on('lgas');

            $t->index(['status', 'sla_due_at']);               // SLA breach scan
            $t->index(['office_id', 'status', 'sla_due_at']);  // office queue
            $t->index(['assigned_to', 'status']);              // my cases
            $t->index(['state_id', 'lga_id', 'status']);       // area dashboards
            $t->index('opened_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};