<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;

class StoreController extends Controller
{
    public function index() {
    // جلب جميع المتاجر من قاعدة البيانات
    $stores = \App\Models\Store::all();

    // تمرير المتغير $stores للـ view
    return view('dashboard.stores.index', compact('stores'));
}


    public function create() {
        return view('dashboard.stores.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Store::create($request->all());

        return redirect()->route('stores.index')->with('success', 'Store added successfully');
    }

    public function edit($id)
    {
        $store = Store::findOrFail($id);
        return view('dashboard.stores.edit', compact('store'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $store = Store::findOrFail($id);
        $store->update($request->only(['name','description']));

        return redirect()->route('stores.index')->with('success', 'Store updated successfully');
    }

    public function destroy($id)
    {
        $store = Store::findOrFail($id);
        // Optionally, you may want to delete related categories/products or prevent deletion if exist
        $store->delete();
        return redirect()->route('stores.index')->with('success', 'Store deleted successfully');
    }
}
