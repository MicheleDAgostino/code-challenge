<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('workshop_user', function (Blueprint $table) {
            $table->enum('status', ['enrolled', 'waitlisted'])->default('enrolled')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workshop_user', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
