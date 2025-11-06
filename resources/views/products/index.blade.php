@extends('layouts.master')

@section('titleHead', 'Product')

@section('title', 'List Product')

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(Auth::check() && Auth::user()->role === 'admin')
    <a href="/product/create" class="btn btn-primary">Tambah</a>
    @endif
    <div class="row mt-4">
        @forelse ($products as $item)
            <div class="col-12 col-sm-6 col-md-4 mb-3">
                <div class="card h-100">
                    <img src="{{asset('image/'.$item->image)}}" class="card-img-top" alt="..." style="height: 400px; object-fit: cover; border-radius: 0.75rem;">
                    <div class="card-body">
                    <span class="badge bg-primary">{{$item->category->name}}</span>
                        <h4 class="card-title mt-2">{{$item->name}}</h4>
                        <h5 class="card-title text-primary">{{(int)($item->price)}}</h5>
                        <p class="text-primary">Jumlah Stock: {{$item->stock}}</p>
                        <p class="card-text">{{Str::limit($item->description, 100)}}</p>
                        <div class="d-grid">
                            <a href="/product/{{$item->id}}" class="btn btn-primary">Read More</a>
                        </div>
                        @if(Auth::check() && Auth::user()->role === 'admin')
                        <div class="row my-3">
                            <div class="col">
                                <div class="d-grid">
                                    <a href="/product/{{$item->id}}/edit" class="btn btn-warning">Edit</a>
                                </div>
                            </div>
                            <div class="col">
                                <form action="/product/{{$item->id}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="d-grid">
                                    <input type="submit" value="Delete" class="btn btn-danger">
                                </form>
                                    </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    </div>
            </div>
        @empty
            <h3>No Product Found</h3>
        @endforelse
        
    </div>

@endsection

