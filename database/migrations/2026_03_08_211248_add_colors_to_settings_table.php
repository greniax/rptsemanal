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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('secondary_color')->nullable()->after('primary_color');
            $table->string('success_color')->nullable()->after('secondary_color');
            $table->string('warning_color')->nullable()->after('success_color');
            $table->string('danger_color')->nullable()->after('warning_color');
            $table->string('info_color')->nullable()->after('danger_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'secondary_color',
                'success_color',
                'warning_color',
                'danger_color',
                'info_color',
            ]);
        });
    }
};
