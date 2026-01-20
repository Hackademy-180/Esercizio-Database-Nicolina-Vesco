<?php

namespace App\Models;

use App\Models\User;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Model;


class Info extends Model
{
    public $timestamps = false;
    protected $fillable=["id","title", "author", "year", "img", "song", "user_id"];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function genres(){
        return $this->belongsToMany(Genre::class);
    }
}
