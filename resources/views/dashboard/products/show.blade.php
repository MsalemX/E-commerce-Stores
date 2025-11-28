<x-layout>
    <x-slot name="heading">Product Details: {{ $product->name }}</x-slot>

    <p><strong>Price:</strong> ${{ $product->price }}</p>
    <p><strong>Description:</strong> {{ $product->description ?? '-' }}</p>
    <p><strong>Category:</strong> {{ $product->category->name }}</p>
    <p><strong>Store:</strong> {{ $product->category->store->name }}</p>

    <br>
    <a href="{{ route('products.index', ['category' => $product->category->id]) }}">Back to products page</a>

</x-layout>
