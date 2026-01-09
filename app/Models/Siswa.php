<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nisn',
        'nama',
        'kelas',
        'jurusan',
    ];

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }
}
