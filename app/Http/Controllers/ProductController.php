<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
{
$products = Product::with('images')->latest()->get();
return view('products.index', compact('products'));
}


public function create()
{
return view('products.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
    'name' => 'required|string|max:255',
    'description' => 'nullable|string',
    'price' => 'nullable|string',
    'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);


$product = Product::create($request->only('name', 'description', 'price'));


    if ($request->hasFile('images')) {
    foreach ($request->file('images') as $image) {
    $path = $image->store('products', 'public');
    $product->images()->create(['image_path' => $path]);
    }
    }


return redirect()->route('products.index');
}

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('images');
    return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
{
$product->load('images');
return view('products.edit', compact('product'));
}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);


        $product->update($request->only('name', 'description'));


        if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
        $path = $image->store('products', 'public');
        $product->images()->create(['image_path' => $path]);
        }
        }


        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            }


            $product->delete();
            return redirect()->route('products.index');
    }
}
