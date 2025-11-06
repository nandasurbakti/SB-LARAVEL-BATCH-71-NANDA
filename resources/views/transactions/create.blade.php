@extends('layouts.master')

@section('titleHead', 'Create Transactions')

@section('title', 'Transactions')

@section('content')

    <form action="/transactions" method="POST">
        @csrf
        {{-- validate error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <select name="product_id" class="form-control">
            <option value="">--Select a Product--</option>
                @forelse ($product as $item)
                    <option value="{{$item->id}}">{{$item->name}}</option>
                @empty
                    <option value="">No Type Found</option>
                @endforelse
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-control">
            <option value="">--Select a Type--</option>
                <option value="in">Product Masuk</option>
                <option value="out">Product Keluar</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="number" name="amount" class="form-control" value="{{old('amount')}}">
        </div>
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" cols="30" rows="10">{{old('notes')}}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

@endsection