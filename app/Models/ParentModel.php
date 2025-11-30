<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    use HasFactory;

    protected $table = 'parents';

    protected $fillable = [
        'student_id',
        'user_id',
        'nama_ayah',
        'nama_ibu',
        'no_hp_ayah',
        'no_hp_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'alamat',
        'email',
    ];

    /**
     * Relasi ke Student (Siswa)
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Relasi ke User (Akun Login Orang Tua)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor untuk mendapatkan nama orang tua (prioritas ayah)
     */
    public function getParentNameAttribute()
    {
        return $this->nama_ayah ?: $this->nama_ibu ?: 'Orang Tua';
    }

    /**
     * Accessor untuk kontak utama
     */
    public function getPrimaryContactAttribute()
    {
        return $this->no_hp_ayah ?: $this->no_hp_ibu;
    }
}