<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category','brand'])->orderBy('id','desc')->paginate(10);
        $categories = Category::all();   // <-- para el modal
        $brands     = Brand::all();      // <-- para el modal
        return view('products.index', compact('products','categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('products.create', compact('categories','brands'));
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated())->load(['category','brand']);
        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Producto creado.',
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price,
                    'category' => ['id' => $product->category_id, 'name' => $product->category->name],
                    'brand'    => ['id' => $product->brand_id,    'name' => $product->brand->name],
                ]
            ], 201);
        }
        return redirect()->route('products.index')->with('success', 'Producto creado.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('products.edit', compact('product','categories','brands'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        $product->load(['category','brand']);
        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Producto actualizado.',
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price,
                    'category' => ['id' => $product->category_id, 'name' => $product->category->name],
                    'brand'    => ['id' => $product->brand_id,    'name' => $product->brand->name],
                ]
            ]);
        }
        return redirect()->route('products.index')->with('success', 'Producto actualizado.');
    }

    public function destroy(Request $request, Product $product)
    {
        $product->delete();
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Producto eliminado.']);
        }
        return redirect()->route('products.index')->with('success', 'Producto eliminado.');
    }
}
