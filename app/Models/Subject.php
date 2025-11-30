<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'teacher_id',
        'kelas',
        'jurusan',
        'kkm',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'kkm' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke User (Guru)
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Relasi ke Grades (Nilai)
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Scope untuk filter mata pelajaran aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk filter berdasarkan guru
     */
    public function scopeByTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    /**
     * Scope untuk filter berdasarkan kelas
     */
    public function scopeByKelas($query, $kelas)
    {
        return $query->where('kelas', 'LIKE', "%{$kelas}%");
    }

    /**
     * Accessor untuk mendapatkan kode dan nama
     */
    public function getFullNameAttribute()
    {
        return "{$this->kode_mapel} - {$this->nama_mapel}";
    }
}