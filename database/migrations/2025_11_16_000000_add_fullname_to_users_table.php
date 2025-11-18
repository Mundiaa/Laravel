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
            // Add fullname column after email
            $table->string('fullname')->nullable()->after('email');
            // Drop the old name column if it exists
            if (Schema::hasColumn('users', 'name')) {
                $table->dropColumn('name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Restore the name column
            $table->string('name')->after('email');
            // Drop fullname column
            if (Schema::hasColumn('users', 'fullname')) {
                $table->dropColumn('fullname');
            }
        });
    }
};
