<x-layout>
    <x-slot name="heading">المنتجات في: {{ $category->name }}</x-slot>

    @if ($products->isEmpty())
        <p>لا يوجد منتجات حالياً.</p>
    @else
        <ul>
            @foreach ($products as $product)
                <li>
                    <a href="{{ route('client.products.show', ['product' => $product->id]) }}">
                        <strong>{{ $product->name }}</strong> - {{ $product->price }} SAR
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <br>
    <a href="{{ route('client.categories.index', ['store' => $category->store_id]) }}">العودة للأقسام</a>

</x-layout>
