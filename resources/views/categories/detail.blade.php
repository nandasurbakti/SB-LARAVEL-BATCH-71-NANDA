@extends('layouts.master')

@section('titleHead', 'Category')

@section('title', 'Detail Category')

@section('content')

    <h1 class="text-primary">{{$category->name}}</h1>
    <p>{{$category->description}}</p>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        <tbody>
            @forelse ($category->products as $item)
                <tr>
                    <th scope="row">{{$loop->iteration}}</th>
                    <td>{{$item->name}}</td>
                    <td>{{$item->stock}}</td>
                    <td>
                        <a href="/product/{{$item->id}}" class="btn btn-primary btn-sm">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Tidak ada produk dalam kategori ini
                    </td>
                </tr>
            @endforelse
        </tbody>
        </thead>
    </table>

    <a href="/category" class="btn btn-secondary btn-sm">Kembali</a>

@endsection