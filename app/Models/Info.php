<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class Info extends Model
{
    public $timestamps = false;
    protected $fillable=["id","title", "author", "year", "img", "song", "user_id"];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
