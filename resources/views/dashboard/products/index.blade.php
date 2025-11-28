<x-layout>
    <x-slot name="heading">All Products in: {{ $category->name }}</x-slot>

    {{-- Add new product button --}}
    <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
        <a href="{{ route('products.create', ['category' => $category->id]) }}"
            style="padding:8px 14px;background:#4CAF50;color:white;
            text-decoration:none;border-radius:6px;">
            Add New Product
        </a>
    </div>

    @if ($products->isEmpty())
        <p>No products yet.</p>
    @else
        {{-- شبكة البطاقات --}}
        <div
            style="
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
            gap:20px;
            margin-bottom:30px;
        ">

            @foreach ($products as $product)
                {{-- بطاقة المنتج --}}
                <div
                    style="background:white;border:1px solid #e0e0e0;border-radius:10px;
                    overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);">

                    {{-- product image (or placeholder) --}}
                    <div
                        style="height:160px;background:#f4f4f4;display:flex;
                        justify-content:center;align-items:center;color:#aaa;">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image"
                                style="width:100%;height:100%;object-fit:cover;">
                        @else
                            No image
                        @endif
                    </div>

                    {{-- product info --}}
                    <div style="padding:14px;">

                        <div style="font-size:1.1rem;font-weight:600;margin-bottom:6px;">
                            {{ $product->name }}
                        </div>

                        <div style="color:#444;font-size:0.95rem;margin-bottom:12px;">
                            ${{ number_format($product->price, 2) }}
                        </div>

                        {{-- action buttons --}}
                        <div style="display:flex;gap:8px;margin-top:10px;">
                            <a href="{{ route('products.edit', ['category' => $category->id, 'product' => $product->id]) }}"
                                style="flex:1;text-align:center;padding:7px 0;border-radius:6px;
                                background:#FFC107;color:#222;text-decoration:none;">
                                Edit
                            </a>

                            <form
                                action="{{ route('products.destroy', ['category' => $category->id, 'product' => $product->id]) }}"
                                method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المنتج؟');"
                                style="flex:1;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    style="width:100%;padding:7px 0;border:none;border-radius:6px;
                                    background:#E53935;color:white;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    @endif

    {{-- العودة للكاتقوري --}}
    <a href="{{ route('categories.index', ['store' => $category->store->id]) }}"
        style="padding:8px 14px;background:#777;color:white;text-decoration:none;border-radius:6px;">
        العودة للأقسام
    </a>

</x-layout>
