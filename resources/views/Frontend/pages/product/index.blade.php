@extends('Frontend.layouts.master')
@section('content')


<div class="main-content">
    <div class="row">
       
        <div class="col-xl-12">
            <h1 style="float: left">All Products</h1>
        </div>
        
    </div>
    <div class="row">
        @foreach ($products as $product)
        <div class="col-xl-4">
            <div class="card" style="width: 18rem;">
                @php
                    $i = 1;
                @endphp
                @foreach ($product->product_image as $image)
                    @if ($i > 0)
                        <img src="{{ asset('images/products/'.$image->image) }}" class="card-img-top" alt="">
                    @endif
                    @php
                        $i--;
                    @endphp
                @endforeach
                
                
                <div class="card-body">
                    <h5 class="card-title">{{ $product->title }}</h5>
                    <h5>product price : {{ $product->price }}</h5>
                    <p class="card-text">{{ $product->description }}</p>
                    <a href="#" class="btn btn-primary">Add to Cart</a>
                </div>
            </div>
        </div>
        @endforeach
        
      
       
    </div>
</div>



@endsection