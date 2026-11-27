<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shohin extends Model
{
    protected $table = 'shohin';
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
