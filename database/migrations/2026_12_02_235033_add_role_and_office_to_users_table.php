<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 12)->default('agent')->after('password');
            $t->foreignId('office_id')->nullable()->after('role')->constrained('offices')->nullOnDelete();
            $t->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('office_id');
            $t->dropIndex(['role']);
            $t->dropColumn('role');
        });
    }
};