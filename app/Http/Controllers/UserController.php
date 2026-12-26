<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index():JsonResponse
    {
        return response()->json(["status" => "OK", "app" => "User Api"]);
    }

    public function create(Request $request){
        $nombre = $request->name;
        $nombre = $request->email;
        $nombre = $request->password;
    }
    public function show($id){

    }
    public function update(){

    }
    public function delete(){

    }
}
