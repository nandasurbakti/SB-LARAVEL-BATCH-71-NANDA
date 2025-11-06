@extends('layouts.master')

@section('titleHead', 'Product')

@section('title', 'Detail Product')

@section('content')

    <img src="{{asset('image/'.$product->image)}}" class="card-img-top ms-4" alt="..." style="width: 50%; height: auto; border-radius: 0.75rem;">
    <div class="card-body">
        <span class="badge bg-primary">{{$product->category->name}}</span>    
        <h1 class="text-primary">{{$product->name}}</h1>
        <h5>{{$product->name}}</h5>
        <h2 class="text-primary">{{(int)($product->price)}}</h2>
        <p class="text-primary">Jumlah Stock: {{$product->stock}}</p>
        <p class="card-text">{{$product->description }}</p>
    </div>

    <a href="/product" class="btn btn-secondary btn-sm">Kembali</a>

@endsection