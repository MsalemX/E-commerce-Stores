<x-layout>
    <x-slot name="heading">تفاصيل المنتج: {{ $product->name }}</x-slot>

    <p><strong>السعر:</strong> {{ $product->price }} SAR</p>
    <p><strong>الوصف:</strong> {{ $product->description ?? '-' }}</p>
    <p><strong>التابع للكاتقوري:</strong> {{ $product->category->name }}</p>
    <p><strong>التابع للمتجر:</strong> {{ $product->category->store->name }}</p>

    <form method="POST" action="{{ route('client.cart.add') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <label>الكمية:</label>
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit">أضف إلى السلة</button>
    </form>

    <br>
    <a href="{{ route('client.products.index', ['category' => $product->category->id]) }}">العودة للمنتجات</a>

</x-layout>
