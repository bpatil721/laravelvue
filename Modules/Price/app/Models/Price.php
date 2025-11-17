<?php

namespace Modules\Price\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Price\Database\Factories\PriceFactory;

class Price extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['product_id','is_sale','sale_price','regular_price','stripe_regular_price_id','stripe_sale_price_id'];

    // protected static function newFactory(): PriceFactory
    // {
    //     // return PriceFactory::new();
    // }
}
