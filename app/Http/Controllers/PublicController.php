<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Info;


class PublicController extends Controller
{
    public function homepage(){
        return view("welcome");
    }
    public function brani(){
         $brani = Info::all();
        return view("brani.brani", compact("brani"));
    }
    public function brani_create(){
        return view("brani.create");
    }

    public function brano_add(Request $request){
          Info::create([
            "title" => $request->title,
            "author" => $request->author,
            "year"=>$request->year

        ]);
        return redirect(route("homepage"))->with("status", "Brano caricato correttamente!");

    }


}
