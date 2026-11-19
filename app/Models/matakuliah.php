<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class matakuliah extends Model
{
    protected $table= 'matakuliah';
    protected $fillable= ['kode_matakuliah', 'nama_matakuliah', 'sks'];
}
