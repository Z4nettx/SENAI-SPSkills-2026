<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected function casts()
    {
        return [
            'Brasil' => 'array',
            'Inglaterra' => 'array',
            'Espanha' => 'array',
            'França' => 'array',
            'Portugal' => 'array',
        ];
    }
}
