<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Series extends Model
{

    use HasFactory;
    public $timstamps = false;


    protected $fillable = [
        'id',
        'title',
        'director_id',
        'release_date',
        'description',
        'image',
        'type_id',
        'length',
    ];
}
