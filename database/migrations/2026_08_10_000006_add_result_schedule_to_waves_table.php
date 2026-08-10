<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waves', function (Blueprint $table) {
            $table->datetime('result_start_at')->nullable()->after('end_date');
            $table->datetime('result_end_at')->nullable()->after('result_start_at');
        });
    }

    public function down(): void
    {
        Schema::table('waves', function (Blueprint $table) {
            $table->dropColumn(['result_start_at', 'result_end_at']);
        });
    }
};
