<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'academic_year_id',
        'teacher_id',
        'jenis_nilai',
        'nilai',
        'keterangan',
        'tanggal_input',
        'catatan',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'tanggal_input' => 'date',
    ];

    /**
     * Relasi ke Student (Siswa)
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Relasi ke Subject (Mata Pelajaran)
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Relasi ke AcademicYear (Tahun Ajaran)
     */
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Relasi ke User (Guru yang input)
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Scope untuk filter berdasarkan siswa
     */
    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope untuk filter berdasarkan mata pelajaran
     */
    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    /**
     * Scope untuk filter berdasarkan tahun ajaran
     */
    public function scopeByAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    /**
     * Scope untuk filter berdasarkan jenis nilai
     */
    public function scopeByJenis($query, $jenis)
    {
        return $query->where('jenis_nilai', $jenis);
    }

    /**
     * Accessor untuk mendapatkan predikat nilai
     */
    public function getPredikatAttribute()
    {
        if ($this->nilai >= 90) return 'A';
        if ($this->nilai >= 80) return 'B';
        if ($this->nilai >= 70) return 'C';
        if ($this->nilai >= 60) return 'D';
        return 'E';
    }

    /**
     * Accessor untuk cek ketuntasan
     */
    public function getTuntasAttribute()
    {
        $kkm = $this->subject->kkm ?? 75;
        return $this->nilai >= $kkm;
    }
}