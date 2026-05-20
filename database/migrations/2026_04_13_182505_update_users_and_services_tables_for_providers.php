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
        // 1. Update users table
        Schema::table('users', function (Blueprint $table) {
            // Modify user_type enum
            // Note: Since SQLite and some versions of MySQL don't support modifying enum directly via Blueprint easily,
            // we often use raw SQL or just add the columns if we are sure about the DB.
            // However, in Laravel 10+, we can use change() if doctorine/dbal is installed.
            // For now, I'll add the new columns and handle user_type.
            $table->string('business_name')->nullable()->after('name');
            $table->text('selected_services')->nullable()->after('user_type');
        });

        // Add 'provider' to user_type enum via raw SQL to ensure compatibility
        try {
            DB::statement("ALTER TABLE users MODIFY COLUMN user_type ENUM('user', 'admin', 'provider') DEFAULT 'user'");
        } catch (\Exception $e) {
            // Fallback for DBs that don't support this specific syntax
        }

        // 2. Add user_id to service tables
        $tables = ['halls', 'koshas', 'artists', 'securities', 'meals', 'photographies'];
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['business_name', 'selected_services']);
        });
        
        try {
            DB::statement("ALTER TABLE users MODIFY COLUMN user_type ENUM('user', 'admin') DEFAULT 'user'");
        } catch (\Exception $e) {}

        $tables = ['halls', 'koshas', 'artists', 'securities', 'meals', 'photographies'];
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                    $table->dropColumn('user_id');
                });
            }
        }
    }
};
