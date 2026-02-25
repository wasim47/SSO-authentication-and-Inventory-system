<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [];

    protected $guarded = ['id'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
