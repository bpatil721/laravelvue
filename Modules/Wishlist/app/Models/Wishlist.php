<?php

namespace Modules\Wishlist\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Wishlist\Database\Factories\WishlistFactory;

class Wishlist extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['user_id','product_id','status'];

    // protected static function newFactory(): WishlistFactory
    // {
    //     // return WishlistFactory::new();
    // }
}
