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
        Schema::table('users', function (Blueprint $table) {
            //  $table->enum('role', ['admin', 'agent'])->default('agent')->after('password');
            //  $table->boolean('is_online')->default(false)->after('role');
            //   $table->string('avatar')->nullable()->after('is_online');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // $table->dropColumn(['role', 'is_online', 'avatar']);
        });
    }
};
