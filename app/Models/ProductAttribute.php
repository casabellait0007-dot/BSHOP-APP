<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    protected $fillable = ['product_id', 'name', 'value'];
    
    protected $table = 'product_attributes';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}