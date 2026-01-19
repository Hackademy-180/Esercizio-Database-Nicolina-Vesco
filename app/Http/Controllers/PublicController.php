<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            "year"=>$request->year,
            "img"=> $request->file("img") ? $request->file("img")->store("image", "public"): "media/default.png",
            "song"=> $request->file("song") ? $request->file("song")->store("songs", "public"): null,
            "user_id" => Auth::user()->id

        ]);
        return redirect(route("homepage"))->with("status", "Brano caricato correttamente!");

    }
    public function show(Info $brano){
        return view("brani.detail", compact("brano"));
    }
    public function edit(Info $brano){
        return view("brani.edit", compact("brano"));
    }
    public function update(Request $request, Info $brano){

        $brano->update([
            "title" => $request->title,
            "author" => $request->author,
            "year"=>$request->year,
            "img"=> $request->file("img") ? $request->file("img")->store("image", "public"): "media/default.png",
            "song"=> $request->file("song") ? $request->file("song")->store("songs", "public"): null
        ]);
        return redirect(route("brano_show", compact("brano")));
    }
    public function destroy(Info $brano){
        $brano->delete();
        return redirect(route("brani"));
    }


}
