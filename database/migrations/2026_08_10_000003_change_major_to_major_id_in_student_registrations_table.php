<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->foreignId('major_id')->nullable()->after('track_id')->constrained('majors')->nullOnDelete();
        });

        // Migrate any existing 'major' code values to 'major_id' foreign keys if majors exist
        $majors = DB::table('majors')->pluck('id', 'code');
        foreach ($majors as $code => $id) {
            DB::table('student_registrations')
                ->where('major', $code)
                ->update(['major_id' => $id]);
        }

        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropColumn('major');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->string('major')->nullable()->after('track_id');
        });

        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropForeign(['major_id']);
            $table->dropColumn('major_id');
        });
    }
};
