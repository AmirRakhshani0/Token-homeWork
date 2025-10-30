<?php

namespace App\Http\Controllers;

use App\Http\Requests\SellerUservalidation;
use App\Http\Resources\SellerUserResource;
use App\Models\sellerUser;
use Illuminate\Http\Request;


class SellerUserController extends Controller
{
    public function save(SellerUservalidation $sellerUservalidation)
    {
//        dd($sellerUservalidation->all());

        $selleruser = sellerUser::create($sellerUservalidation->all());
        return response()->json([
            'massege'=>'User add successfully !',
            'data'=> new SellerUserResource($selleruser)
        ],200);
    }


    public function show(SellerUser $sellerUser)
    {


        $userToken = $sellerUser->createToken('SellerUser | Api');

        return response()->json([
            'massege'=>'you got token !',
            'data'=> $sellerUser,
            'token '=>$userToken->plainTextToken
        ],200);
    }
}




