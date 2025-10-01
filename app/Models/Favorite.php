<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'device_id',
        'recipe_id',
        'created_at',
    ];

    protected $dates = ['created_at'];

    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}
