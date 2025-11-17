<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Product\Database\Factories\ProductFactory;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['title','category_id','description','status','image'];

    // protected static function newFactory(): ProductFactory
    // {
    //     // return ProductFactory::new();
    // }
    public function category(){
        return $this->hasOne('Modules\Category\Models\Category','id','category_id');
    }
    public function price(){
        return $this->belongsTo('Modules\Price\Models\Price','id','product_id');
    }
    public function getImageAttribute($val){
        return $val? asset('storage/upload/products/'.$val):null;
    }
}
