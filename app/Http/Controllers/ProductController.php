<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function create($categoryId) {
    $category = Category::findOrFail($categoryId);
    return view('dashboard.products.create', compact('category'));
}

public function store(Request $request, $categoryId) {
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
    ]);

    $category = Category::findOrFail($categoryId);
    $category->products()->create([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
    ]);

    return redirect()->route('products.index', $categoryId)->with('success', 'Product added successfully');
}

public function index($categoryId) {
    $category = Category::findOrFail($categoryId);
    $products = $category->products;
    return view('dashboard.products.index', compact('category', 'products'));
}


public function show($productId) {
    $product = Product::findOrFail($productId);
    return view('dashboard.products.show', compact('product'));
}

    public function edit($categoryId, $productId)
    {
        $category = Category::findOrFail($categoryId);
        $product = $category->products()->findOrFail($productId);
        return view('dashboard.products.edit', compact('category','product'));
    }

    public function update(Request $request, $categoryId, $productId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);
        $category = Category::findOrFail($categoryId);
        $product = $category->products()->findOrFail($productId);
        $product->update($request->only(['name','price','description']));
        return redirect()->route('products.index', ['category' => $category->id])->with('success','Product updated successfully');
    }

    public function destroy($categoryId, $productId)
    {
        $category = Category::findOrFail($categoryId);
        $product = $category->products()->findOrFail($productId);
        $product->delete();
        return redirect()->route('products.index', ['category' => $category->id])->with('success','Product deleted successfully');
    }


}
