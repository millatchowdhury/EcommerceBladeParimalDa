<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function create(){
        return view('Backend.pages.products.create');
    }

    public function store(Request $request){
        //$product=  Product::create([
        //     'db_field_name' => $request->title,
        // ]);
        

        $product = new Product();

        $product->title = $request->title;
        $product->description = $request->description;
        $product->slug = Str::slug($request->title);
        $product->quantity = $request->quantity;
        $product->price = $request->price;
        $product->status = $request->status;
        $product->offer_price = 100;
        $product->category_id = 1;
        $product->admin_id = 1;
        $product->brand_id = 1;
        $product->status = 1;
        $product->save();

        return redirect()->route('admin.product.create');
        
    }
}
