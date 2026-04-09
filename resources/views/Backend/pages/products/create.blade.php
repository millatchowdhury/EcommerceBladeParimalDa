@extends('Backend.layouts.master')

@section('content')


<div class="container">
    <div class="row">
        
        <div class="col-xl-8" style="border:2px solid #222">
            <div class="product-create" style="padding: 20px;">
                <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                <div class="mb-3">
                    <label for="productTitle" class="form-label">Product Title</label>
                    <input type="text" class="form-control" id="productTitle" name="title" placeholder="Enter Your Product Title">
                </div>
                <div class="mb-3">
                    <label for="productTitle" class="form-label">Product Description</label>
                    <textarea name="description" id="" cols="80" rows="10"></textarea>
                </div>
                <div class="mb-3">
                    <label for="productTitle" class="form-label">Product Price</label>
                    <input type="number" class="form-control" name="price" placeholder="Enter Product Price">
                </div>
                <div class="mb-3">
                    <label for="productTitle" class="form-label">Product Quantitry</label>
                    <input type="number" class="form-control" name="quantity" placeholder="Enter Product Quantity">
                </div>
                <div class="mb-3">
                    <label for="uploadimage" class="form-label">Upload Image</label>
                    <input type="file" class="form-control" name="product_image" placeholder="upload image here">
                </div>
                
                
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
            </div>
        </div>
       

    </div>
</div>














@endsection