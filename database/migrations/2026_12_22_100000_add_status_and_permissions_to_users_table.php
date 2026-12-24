<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // active | pending | disabled
            $table->string('status')->default('pending')->after('role');
            // droits supplémentaires accordés par un administrateur (JSON)
            $table->json('permissions')->nullable()->after('status');
        });

        // Les comptes déjà créés restent utilisables
        DB::table('users')->update(['status' => 'active']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'permissions']);
        });
    }
};
