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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            
            // Jenis Nilai
            $table->enum('jenis_nilai', ['harian', 'tugas', 'quiz', 'uts', 'uas', 'praktik', 'projek'])->default('harian');
            
            // Nilai
            $table->decimal('nilai', 5, 2)->nullable();
            
            // Informasi tambahan
            $table->string('keterangan')->nullable();
            $table->date('tanggal_input')->default(DB::raw('CURRENT_DATE'));
            
            // Metadata
            $table->text('catatan')->nullable();
            $table->timestamps();
            
            // Index untuk performa query
            $table->index(['student_id', 'subject_id', 'academic_year_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};