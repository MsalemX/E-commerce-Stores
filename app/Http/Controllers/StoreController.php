<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreRequest;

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

    public function store(StoreRequest $request) {
        $data = $request->only(['name', 'description']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('stores', 'public');
        }

        Store::create($data);

        return redirect()->route('stores.index')->with('success', 'Store added successfully');
    }

    public function edit($id)
    {
        $store = Store::findOrFail($id);
        return view('dashboard.stores.edit', compact('store'));
    }

    public function update(StoreRequest $request, $id)
    {
        $store = Store::findOrFail($id);
        $data = $request->only(['name','description']);
        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($store->image) {
                Storage::disk('public')->delete($store->image);
            }
            $data['image'] = $request->file('image')->store('stores', 'public');
        }

        $store->update($data);

        return redirect()->route('stores.index')->with('success', 'Store updated successfully');
    }

    public function destroy($id)
    {
        $store = Store::findOrFail($id);
        // delete stored image if present
        if ($store->image) {
            Storage::disk('public')->delete($store->image);
        }
        // Optionally, you may want to delete related categories/products or prevent deletion if exist
        $store->delete();
        return redirect()->route('stores.index')->with('success', 'Store deleted successfully');
    }
}
