<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Categories;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductsController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('admin', except: ['index', 'show']),
        ];
    }
    public function index()
    {
        $products = Products::get();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categories::get();

        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate request
        $request->validate(
            [
        'name' => 'required|min:5',
        'image' => 'required|mimes:jpg,jpeg,png,pdf,csv|max:2048',
        'description' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|numeric',
        'category_id' => 'required',
        ],
            [
                'required' => 'Inputan :attribute tidak boleh kosong',
                'min' => 'Inputan :attribute minimal 5 karakter',
                'image' => 'Inputan :attribute harus berupa file gambar dengan format jpg, jpeg, atau png',
                'numeric' => 'Inputan :attribute harus berupa angka',
                'max' => 'Inputan :attribute maksimal 2048 byte',
            ]
        );

        $now = Carbon::now();
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('image'), $imageName);

        $product = new Products();

        $product->name = $request->input('name');
        $product->image = $imageName;
        $product->description = $request->input('description');
        $product->price = $request->input('price');
        $product->stock = $request->input('stock');
        $product->category_id = $request->input('category_id');
        $product->created_at = $now;
        $product->updated_at = $now;
        $product->save();

        return redirect('/product')->with('success', 'Product berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Products::find($id);

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Products::find($id);
        $categories = Categories::get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validate request
        $request->validate(
            [
        'name' => 'required|min:5',
        'image' => 'mimes:jpg,jpeg,png,pdf,csv|max:2048',
        'description' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|numeric',
        'category_id' => 'required',
        ],
            [
                'required' => 'Inputan :attribute tidak boleh kosong',
                'min' => 'Inputan :attribute minimal 5 karakter',
                'image' => 'Inputan :attribute harus berupa file gambar dengan format jpg, jpeg, atau png',
                'numeric' => 'Inputan :attribute harus berupa angka',
                'max' => 'Inputan :attribute maksimal 2048 byte',
            ]
        );

        $product = Products::find($id);

        if ($request->hasFile('image')) {
            if (File::exists(public_path('image/'.$product->image))) {
                File::delete(public_path('image/'.$product->image));
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('image'), $imageName);
            $product->image = $imageName;

        }

        $now = Carbon::now();
        $product->name = $request->input('name');
        $product->image = $imageName;
        $product->description = $request->input('description');
        $product->price = $request->input('price');
        $product->stock = $request->input('stock');
        $product->category_id = $request->input('category_id');
        $product->created_at = $now;
        $product->updated_at = $now;
        $product->save();

        return redirect('/product')->with('success', 'Product berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Products::find($id);

        if (File::exists(public_path('image/'.$product->image))) {
            File::delete(public_path('image/'.$product->image));
        }

        $product->delete();

        return redirect('/product')->with('success', 'Product berhasil dihapus');
    }
}
