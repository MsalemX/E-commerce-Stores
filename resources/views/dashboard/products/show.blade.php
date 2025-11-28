<x-layout>
    <x-slot name="heading">تفاصيل المنتج: {{ $product->name }}</x-slot>

    <p><strong>السعر:</strong> ${{ $product->price }}</p>
    <p><strong>الوصف:</strong> {{ $product->description ?? '-' }}</p>
    <p><strong>التابع للكاتقوري:</strong> {{ $product->category->name }}</p>
    <p><strong>التابع للمتجر:</strong> {{ $product->category->store->name }}</p>

    <br>
    <a href="{{ route('products.index', ['category' => $product->category->id]) }}">العودة لصفحة المنتجات</a>

</x-layout>
