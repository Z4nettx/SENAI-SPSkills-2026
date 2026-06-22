<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'scientific_name',
        'description',
        'size',
        'weight',
        'visits',
        'feed_class_id',
        'category_id',
        'extinction_risk_id',
        'status_id',
    ];

    public function feedClass()
    {
        return $this->belongsTo(FeedClass::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function extinctionRisk()
    {
        return $this->belongsTo(ExtinctionRisk::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
    public function images()
    {
        return $this->hasMany(AnimalPicture::class);
    }
}
