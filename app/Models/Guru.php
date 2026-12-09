<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Guru extends Model
{
    protected $table = 'tbl_guru';

    protected $primaryKey = 'id_guru';

    public $timestamps = false;

    protected $fillable = [
        'id_guru',
        'nip',
        'nama_guru',
        'id_mapel',
        'foto'
    ];

}