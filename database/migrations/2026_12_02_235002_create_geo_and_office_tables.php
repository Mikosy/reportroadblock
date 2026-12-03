<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('states', function (Blueprint $t) {
            $t->unsignedTinyInteger('id')->primary(); // 37 incl. FCT
            $t->string('name', 40)->unique();
            $t->string('code', 4)->unique();
        });

        Schema::create('lgas', function (Blueprint $t) {
            $t->unsignedSmallInteger('id')->primary(); // 774
            $t->unsignedTinyInteger('state_id');
            $t->string('name', 80);
            $t->foreign('state_id')->references('id')->on('states');
            $t->unique(['state_id', 'name']);
        });

        Schema::create('offices', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->unsignedTinyInteger('state_id');
            $t->unsignedSmallInteger('lga_id')->nullable(); // null = whole state
            $t->string('phone', 20)->nullable();
            $t->string('email', 120)->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->foreign('state_id')->references('id')->on('states');
            $t->foreign('lga_id')->references('id')->on('lgas');
            $t->index(['state_id', 'lga_id', 'is_active']); // routing lookup
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offices');
        Schema::dropIfExists('lgas');
        Schema::dropIfExists('states');
    }
};