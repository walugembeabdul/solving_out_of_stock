<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    protected $guarded=[];
    public function user(){
        return $this->belongsTo(User::class);
    }
    const IS_VERIFIED_PHARMACY='verified';
    const IS_NOT_VERIFIED_PHARMACY='not_verified';

    protected $appends=['logo_url'];
    public function getLogoUrlAttribute(){
        return $this->logo? asset('storage/' .$this->logo) :null;
    }
}
