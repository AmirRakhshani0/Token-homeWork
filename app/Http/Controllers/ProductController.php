<?php

namespace App\Http\Controllers;

use App\Http\Requests\Productvalidation;
use App\Http\Resources\Productresource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function save(Productvalidation $productvalidation)
    {
//        dd($productvalidation->all());

        $product = Product::create($productvalidation->all());
        return response()->json([
            'massege'=>'Product added !',
            'data'=> new Productresource($product)
        ],200);
    }

    public function delete(Product $product)
    {
        $product->delete();
        return response()->json([
            'massege'=>'delete complete'
        ],200);
    }
}


