<?php

namespace App\Models;

use GuzzleHttp\Handler\Proxy;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name', 'description'];

    public function products()
    {
        return $this->hasMany(Products::class, 'category_id');
    }
}
