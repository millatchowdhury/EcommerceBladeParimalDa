<?php

namespace App\Http\Controllers\Backend;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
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

        if($request->hasFile('product_image')){
            // image data base a pathabe
            $image = $request->file('product_image');
            $img = uniqid().'.'.$image->getClientOriginalExtension();
            $location = public_path('images/products/'.$img);
            $manager = new ImageManager(new Driver());
            $manager->read($image)->save($location);

            $product_image = new ProductImage();
            $product_image->product_id = $product->id;
            $product_image->image = $img;
            $product_image->save();

        }

        return redirect()->route('admin.product.create');
        
    }
}
