<?php

namespace App\Models;


use App\Models\Info;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $fillable=['name'];
    public function infos(){
        return $this->belongsToMany(Info::class);
    }
}
