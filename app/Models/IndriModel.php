<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndriModel extends Model
{
    
    protected $table = 'kelas'; // Nama tabel yang sesuai dengan migrasi
    protected $fillable = ['nama_kelas', 'jurusan']; //
}
