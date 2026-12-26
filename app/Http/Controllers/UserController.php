<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponse;

    public function __invoke():JsonResponse
    {
        return $this->successResponse(data: ["status" => "OK", "app" => "User Api"], message: "Login in");
        //return response()->json(["status" => "OK", "app" => "User Api"]);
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
