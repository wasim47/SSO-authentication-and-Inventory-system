<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [];

    protected $guarded = ['id'];
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
