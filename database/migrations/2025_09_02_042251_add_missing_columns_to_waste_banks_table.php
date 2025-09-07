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
            $table->string('phone')->nullable()->after('contact');
            $table->string('email')->nullable()->after('phone');
            $table->string('manager_name')->nullable()->after('email');
            $table->text('description')->nullable()->after('manager_name');
            $table->time('open_time')->nullable()->after('operating_hours');
            $table->time('close_time')->nullable()->after('open_time');
            $table->json('operating_days')->nullable()->after('close_time');
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active')->after('operating_days');
            $table->string('image')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('waste_banks', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'email',
                'manager_name',
                'description',
                'open_time',
                'close_time',
                'operating_days',
                'status',
                'image'
            ]);
        });
    }
};
