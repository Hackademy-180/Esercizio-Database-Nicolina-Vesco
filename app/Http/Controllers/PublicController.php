<?php

namespace App\Http\Controllers;

use App\Models\Info;
use App\Models\Genre;
use App\Http\Requests\BraniRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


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
        $genres= Genre::all();
        return view("brani.create", compact('genres'));
    }

    public function brano_add(BraniRequest $request){
          $brano = Info::create([
            "title" => $request->title,
            "author" => $request->author,
            "year"=>$request->year,
            "img"=> $request->file("img") ? $request->file("img")->store("image", "public"): "media/default.png",
            "song"=> $request->file("song") ? $request->file("song")->store("songs", "public"): null,
            "user_id" => Auth::user()->id,
        ]);
        $brano->genres()->attach($request->genres);
        return redirect(route("homepage"))->with("status", "Brano caricato correttamente!");

    }
  
    public function show(Info $brano){
        return view("brani.detail", compact("brano"));
    }
    public function edit(Info $brano){
        $genres= Genre::all();
        return view("brani.edit", compact("genres", "brano"));
    }
    public function update(Request $request, Info $brano){
        $brano->update([
            "title" => $request->title,
            "author" => $request->author,
            "year"=>$request->year,
            "img"=> $request->file("img") ? $request->file("img")->store("image", "public"): "media/default.png",
            "song"=> $request->file("song") ? $request->file("song")->store("songs", "public"): null,
        ]);
        $brano->genres()->detach();
        $brano->genres()->attach($request->genres);
        return redirect(route("brano_show", compact("brano")));
    }
    public function destroy(Info $brano){
        $brano->genres()->detach();
        $brano->delete();
        return redirect(route("brani"));
    }


}
