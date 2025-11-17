<?php

namespace Modules\Banner\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Banner\Database\Factories\BannerFactory;

class Banner extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name','image','status','text','description','offer'];

    // protected static function newFactory(): BannerFactory
    // {
    //     // return BannerFactory::new();
    // }
    public function getImageAttribute($value){
        return $value ? asset('storage/upload/banner/' . $value) : null;
    }
}
