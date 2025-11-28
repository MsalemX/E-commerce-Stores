<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Store;

class CategoryController extends Controller
{
    /**
     * عرض جميع الكاتقوري الخاصة بالمتجر
     */
    public function index($storeId)
    {
        $store = Store::findOrFail($storeId);
        $categories = $store->categories()->get(); // جلب جميع الكاتقوري للمتجر
        return view('dashboard.categories.index', compact('store', 'categories'));
    }

    /**
     * عرض نموذج إنشاء كاتقوري جديد
     */
    public function create($storeId)
    {
        $store = Store::findOrFail($storeId);
        return view('dashboard.categories.create', compact('store'));
    }

    /**
     * تخزين الكاتقوري الجديد
     */
    public function store(Request $request, $storeId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $store = Store::findOrFail($storeId);

        $store->categories()->create([
            'name' => $request->name,
        ]);

        // إعادة التوجيه مع تمرير storeId لتجنب خطأ Missing parameter
        return redirect()->route('categories.index', ['store' => $store->id])
                         ->with('success', 'Category added successfully');
    }

    public function edit($storeId, $categoryId)
    {
        $store = Store::findOrFail($storeId);
        $category = $store->categories()->findOrFail($categoryId);
        return view('dashboard.categories.edit', compact('store','category'));
    }

    public function update(Request $request, $storeId, $categoryId)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $store = Store::findOrFail($storeId);
        $category = $store->categories()->findOrFail($categoryId);
        $category->update($request->only('name'));
        return redirect()->route('categories.index', ['store' => $store->id])->with('success','Category updated successfully');
    }

    public function destroy($storeId, $categoryId)
    {
        $store = Store::findOrFail($storeId);
        $category = $store->categories()->findOrFail($categoryId);
        $category->delete();
        return redirect()->route('categories.index', ['store' => $store->id])->with('success','Category deleted successfully');
    }
}
