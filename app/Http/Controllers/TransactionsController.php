<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transactions;
use App\Models\Products;
use Illuminate\Support\Facades\Auth;

class TransactionsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $transactions = Transactions::with('product', 'user')->get();
        } else {
            $transactions = Transactions::with('product', 'user')
                ->where('user_id', $user->id)->get();
        }

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $product = Products::get();

        return view('transactions.create', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
            'product_id' => 'required|exists:products,id',
            'type' => 'required',
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable',
        ],
            [
                'required' => 'Inputan :attribute tidak boleh kosong',
                'numeric' => 'Inputan :attribute harus berupa angka',
                'min' => 'Inputan :attribute minimal 1'
            ]
        );

        $user_id = Auth::id();

        $product = Products::find($request->input('product_id'));

        if ($request->input('type') === 'in') {
            $product->increment('stock', $request->input('amount'));
        } else {
            if ($product->stock < $request->input('amount')) {
                return back()->withErrors(['amount' => 'Stok tidak cukup untuk dikeluarkan']);
            }
            $product->decrement('stock', $request->input('amount'));
        }

        $transaction = new Transactions();
        $transaction->product_id = $request->input('product_id');
        $transaction->type = $request->input('type');
        $transaction->amount = $request->input('amount');
        $transaction->notes = $request->input('notes');
        $transaction->user_id = $user_id;
        $transaction->save();

        return redirect('/transactions')->with('success', 'Transaction berhasil');
    }
}
