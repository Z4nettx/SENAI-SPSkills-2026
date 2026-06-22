<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtinctionRisk extends Model
{
    public $table = 'extinction_risks';
    public $timestamps = false;
    protected $fillable = [
        'name',
        'acronym',
    ];

}
