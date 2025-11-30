<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_ajaran',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke Grades (Nilai)
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Scope untuk mendapatkan tahun ajaran aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk filter berdasarkan semester
     */
    public function scopeBySemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    /**
     * Accessor untuk mendapatkan nama lengkap tahun ajaran
     */
    public function getFullNameAttribute()
    {
        return "{$this->tahun_ajaran} - Semester " . ucfirst($this->semester);
    }

    /**
     * Method untuk mengaktifkan tahun ajaran ini dan menonaktifkan yang lain
     */
    public function activate()
    {
        // Nonaktifkan semua tahun ajaran
        static::query()->update(['is_active' => false]);
        
        // Aktifkan tahun ajaran ini
        $this->update(['is_active' => true]);
    }

    /**
     * Boot method untuk memastikan hanya satu tahun ajaran aktif
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($academicYear) {
            if ($academicYear->is_active) {
                // Nonaktifkan tahun ajaran lain saat membuat yang baru dengan status aktif
                static::where('is_active', true)->update(['is_active' => false]);
            }
        });

        static::updating(function ($academicYear) {
            if ($academicYear->is_active && $academicYear->isDirty('is_active')) {
                // Nonaktifkan tahun ajaran lain saat mengaktifkan yang ini
                static::where('id', '!=', $academicYear->id)
                      ->where('is_active', true)
                      ->update(['is_active' => false]);
            }
        });
    }
}