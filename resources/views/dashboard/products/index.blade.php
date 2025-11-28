<x-layout>
    <x-slot name="heading">جميع المنتجات في: {{ $category->name }}</x-slot>

    <a href="{{ route('products.create', ['category' => $category->id]) }}">أضف منتج جديد</a>

    <br><br>

    @if ($products->isEmpty())
        <p>لا يوجد منتجات حالياً.</p>
    @else
        <ul>
            @foreach ($products as $product)
                <li style="margin-bottom:8px;display:flex;gap:8px;align-items:center;">
                    <a href="{{ route('products.edit', ['category' => $category->id, 'product' => $product->id]) }}"
                        style="flex:1;display:block;padding:10px 14px;background:#fff;border:1px solid #e7e6e3;border-radius:6px;text-decoration:none;color:inherit;">{{ $product->name }}
                        - ${{ $product->price }}</a>

                    <a href="{{ route('products.edit', ['category' => $category->id, 'product' => $product->id]) }}"
                        style="padding:6px 10px;background:#FFC107;color:#111;border-radius:5px;text-decoration:none;">تعديل</a>

                    <form
                        action="{{ route('products.destroy', ['category' => $category->id, 'product' => $product->id]) }}"
                        method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المنتج؟');" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            style="padding:6px 10px;background:#E53935;color:#fff;border:none;border-radius:5px;">حذف</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif

    <br>
    <a href="{{ route('categories.index', ['store' => $category->store->id]) }}">العودة للكاتقوري</a>

</x-layout>
