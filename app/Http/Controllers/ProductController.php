<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    public function create($categoryId) {
    $category = Category::findOrFail($categoryId);
    return view('dashboard.products.create', compact('category'));
}

public function store(ProductRequest $request, $categoryId) {
    $category = Category::findOrFail($categoryId);
    $data = [
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
    ];
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('products', 'public');
    }

    $category->products()->create($data);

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

    public function update(ProductRequest $request, $categoryId, $productId)
    {
        $category = Category::findOrFail($categoryId);
        $product = $category->products()->findOrFail($productId);
        $data = $request->only(['name','price','description']);
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return redirect()->route('products.index', ['category' => $category->id])->with('success','Product updated successfully');
    }

    public function destroy($categoryId, $productId)
    {
        $category = Category::findOrFail($categoryId);
        $product = $category->products()->findOrFail($productId);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('products.index', ['category' => $category->id])->with('success','Product deleted successfully');
    }


}
