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
        Schema::table('waste_banks', function (Blueprint $table) {
            // Only add columns that don't exist
            if (!Schema::hasColumn('waste_banks', 'status')) {
                $table->enum('status', ['active', 'inactive'])->default('active');
            }
            if (!Schema::hasColumn('waste_banks', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (!Schema::hasColumn('waste_banks', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('waste_banks', 'manager_name')) {
                $table->string('manager_name')->nullable();
            }
            if (!Schema::hasColumn('waste_banks', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('waste_banks', function (Blueprint $table) {
            if (Schema::hasColumn('waste_banks', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('waste_banks', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('waste_banks', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('waste_banks', 'manager_name')) {
                $table->dropColumn('manager_name');
            }
            if (Schema::hasColumn('waste_banks', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
