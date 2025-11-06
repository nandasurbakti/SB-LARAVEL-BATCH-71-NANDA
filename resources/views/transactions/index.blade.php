@extends('layouts.master')

@section('titleHead', 'Transactions')

@section('title', 'Tampil Transaction')

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="/transactions/create" class="btn btn-primary">Input Transaction</a>

    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Product</th>
            <th scope="col">Type(In Out)</th>
            <th scope="col">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $item)
                <tr>
                    <th scope="row">{{$loop->iteration}}</th>
                    <td>{{$item->user->name}}</td>
                    <td>{{$item->product->name}}</td>
                    <td>{{$item->type}}</td>
                    <td>{{$item->amount}}</td>
                </tr>
            @empty
                <p><br>No transactions</p>
            @endforelse
            
        </tbody>
    </table>

@endsection

