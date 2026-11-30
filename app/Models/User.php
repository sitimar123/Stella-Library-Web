<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Menghubungkan model ke tabel 'users' di database perpus
    protected $table = 'users';

    // Dimatikan karena tabel users di database perpus tidak punya kolom created_at & updated_at
    public $timestamps = false;

    /**
     * Kolom yang diizinkan untuk diisi (sesuai struktur tabel users Stella Library)
     */
    protected $fillable = [
        'nama_lengkap',
        'username',
        'password',
        'role',
    ];

    /**
     * Kolom yang disembunyikan
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Casting atribut bawaan Laravel
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke model Anggota (1 user terhubung ke 1 data anggota lewat user_id)
     */
    public function anggota()
    {
        return $this->hasOne(Anggota::class, 'user_id', 'id');
    }
}