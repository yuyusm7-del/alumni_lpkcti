<?php

// app/Models/Alumni.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'tahun_lulus',
        'pekerjaan',
        'email',
        'foto',
        'sertifikat',
    ];
}
