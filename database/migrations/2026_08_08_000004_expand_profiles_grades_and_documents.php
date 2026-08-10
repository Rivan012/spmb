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
        // 1. Expand student_profiles
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('school_npsn', 8)->nullable()->after('school_name');
            $table->text('school_address')->nullable()->after('school_npsn');

            // Data Ayah Lengkap
            $table->string('father_nik', 16)->nullable()->after('father_name');
            $table->year('father_birth_year')->nullable()->after('father_nik');
            $table->string('father_education')->nullable()->after('father_birth_year');
            $table->string('father_occupation')->nullable()->after('father_education');
            $table->string('father_income')->nullable()->after('father_occupation');

            // Data Ibu Lengkap
            $table->string('mother_nik', 16)->nullable()->after('mother_name');
            $table->year('mother_birth_year')->nullable()->after('mother_nik');
            $table->string('mother_education')->nullable()->after('mother_birth_year');
            $table->string('mother_occupation')->nullable()->after('mother_education');
            $table->string('mother_income')->nullable()->after('mother_occupation');

            $table->text('parent_address')->nullable()->after('parent_phone');
        });

        // 2. Student Grades per Semester
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('semester'); // 1 - 5
            $table->decimal('math', 5, 2)->default(0);
            $table->decimal('indonesian', 5, 2)->default(0);
            $table->decimal('english', 5, 2)->default(0);
            $table->decimal('science', 5, 2)->default(0);
            $table->decimal('average', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'semester']);
        });

        // 3. Document Types (Configurable by Admin)
        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Kartu Keluarga (KK)", "Akte Kelahiran"
            $table->string('description')->nullable();
            $table->boolean('is_required')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Student Uploaded Documents (Base64 storage)
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained()->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_type');
            $table->unsignedBigInteger('file_size'); // bytes
            $table->longText('file_base64'); // Stored as base64 string
            $table->timestamps();

            $table->unique(['user_id', 'document_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_documents');
        Schema::dropIfExists('document_types');
        Schema::dropIfExists('student_grades');

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'school_npsn',
                'school_address',
                'father_nik',
                'father_birth_year',
                'father_education',
                'father_occupation',
                'father_income',
                'mother_nik',
                'mother_birth_year',
                'mother_education',
                'mother_occupation',
                'mother_income',
                'parent_address',
            ]);
        });
    }
};
