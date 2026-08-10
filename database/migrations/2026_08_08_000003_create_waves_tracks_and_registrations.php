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
        // 1. Add lock columns to student_profiles
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->boolean('is_permanent')->default(false)->after('is_completed');
            $table->timestamp('locked_at')->nullable()->after('is_permanent');
        });

        // 2. Gelombang Pendaftaran
        Schema::create('waves', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., Gelombang 1
            $table->string('description')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Jalur Pendaftaran per Gelombang
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wave_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g., Jalur Prestasi
            $table->string('description')->nullable();
            $table->integer('quota')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Pendaftaran Siswa (Pilihan Gelombang & Jalur)
        Schema::create('student_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wave_id')->constrained()->cascadeOnDelete();
            $table->foreignId('track_id')->constrained()->cascadeOnDelete();
            $table->string('registration_number')->unique();
            $table->enum('status', ['pending', 'verified', 'rejected', 'accepted'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'wave_id']); // Satu user 1 pendaftaran per gelombang
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_registrations');
        Schema::dropIfExists('tracks');
        Schema::dropIfExists('waves');

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn(['is_permanent', 'locked_at']);
        });
    }
};
