<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'kelas',
        'jurusan',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'foto',
        'is_active',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke ParentModel (Orang Tua)
     */
    public function parent()
    {
        return $this->hasOne(ParentModel::class);
    }

    /**
     * Relasi ke Grades (Nilai)
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Scope untuk filter siswa aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk filter berdasarkan kelas
     */
    public function scopeByKelas($query, $kelas)
    {
        return $query->where('kelas', $kelas);
    }

    /**
     * Accessor untuk mendapatkan nama lengkap dengan NISN
     */
    public function getFullIdentityAttribute()
    {
        return "{$this->nama_lengkap} ({$this->nisn})";
    }
}