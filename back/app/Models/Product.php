<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded=[];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function pharmacy(){
        return $this->belongsTo(Pharmacy::class);
    }
    public function category (){
        return $this->belongsTo(Category::class);
    }

    protected $appends=['image_url'];
    public function getImageUrlAttribute(){
        return $this->image? asset('storage/'.$this->image) : '';
    }
    public  static function getSlug($name){
$code=Str::random(2) . 'life';
$slug=$code .$name;
return $slug;
    }
    const IS_AVAILABLE='available';
    const NOT_AVAILABLE='out_of_stock';
}
