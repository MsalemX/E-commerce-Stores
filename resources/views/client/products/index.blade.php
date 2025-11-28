<x-layout>
    <x-slot name="heading">Products in: {{ $category->name }}</x-slot>

    @if ($products->isEmpty())
        <p>No products yet.</p>
    @else
        <div
            style="
                display:grid;
                grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
                gap:20px;
                margin-top:20px;
            ">

            @foreach ($products as $product)
                <a href="{{ route('client.products.show', ['product' => $product->id]) }}"
                    style="text-decoration:none;color:inherit;">
                    <div style="
                            background:white;
                            border:1px solid #e0e0e0;
                            border-radius:10px;
                            overflow:hidden;
                            box-shadow:0 4px 12px rgba(0,0,0,0.05);
                            cursor:pointer;
                            transition: transform 0.2s, box-shadow 0.2s;
                        "
                        onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.05)';">
                        {{-- product image --}}
                        <div
                            style="height:150px;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#f5f5f5;">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    style="width:100%;height:150px;object-fit:cover;display:block;">
                            @else
                                <div style="width:100%;text-align:center;color:#999;">Product image</div>
                            @endif
                        </div>

                        {{-- اسم وسعر المنتج --}}
                        <div style="padding:15px;text-align:center;">
                            <div style="font-size:1.1rem;font-weight:600;margin-bottom:6px;">
                                {{ $product->name }}
                            </div>
                            <div style="color:#555;font-size:1rem;">
                                {{ $product->price }} SAR
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach

        </div>
    @endif

    <br>
    <a href="{{ route('client.categories.index', ['store' => $category->store_id]) }}"
        style="display:inline-block;margin-top:20px;padding:8px 14px;background:#4CAF50;color:white;text-decoration:none;border-radius:6px;">
        Back to categories
    </a>
</x-layout>
