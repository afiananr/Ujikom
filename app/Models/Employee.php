<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['id_pegawai', 'nama', 'jenis_kelamin', 'pendidikan', 'tanggal_lahir'];
}
