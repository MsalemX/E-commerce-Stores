<x-layout>
    <x-slot name="heading">Product Details: {{ $product->name }}</x-slot>

    <p><strong>Price:</strong> {{ $product->price }} SAR</p>
    <p><strong>Description:</strong> {{ $product->description ?? '-' }}</p>
    <p><strong>Category:</strong> {{ $product->category->name }}</p>
    <p><strong>Store:</strong> {{ $product->category->store->name }}</p>

    <form method="POST" action="{{ route('client.cart.add') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <label>Quantity:</label>
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit">Add to Cart</button>
    </form>

    <br>
    <a href="{{ route('client.products.index', ['category' => $product->category->id]) }}">Back to products</a>

</x-layout>
