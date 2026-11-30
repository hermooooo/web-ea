<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mozi extends Model
{
    protected $table = 'mozi';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = ['id', 'nev', 'varos', 'ferohely'];

    public function eloadasok()
    {
        return $this->hasMany(Eloadas::class, 'moziid', 'id');
    }
}
