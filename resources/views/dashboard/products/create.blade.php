<x-layout>
    <x-slot name="heading">Add New Product to: {{ $category->name }}</x-slot>

    <form method="POST" action="{{ route('products.store', ['category' => $category->id]) }}"
        enctype="multipart/form-data">
        @csrf
        <div>
            <label>Product Name:</label>
            <input type="text" name="name" placeholder="Product name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Product Description:</label>
            <textarea name="description" placeholder="Product description">{{ old('description') }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Price:</label>
            <input type="number" step="0.01" name="price" placeholder="Price" value="{{ old('price') }}"
                required>
            @error('price')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Product image (optional):</label>
            <input type="file" name="image" accept="image/*">
            @error('image')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Add Product</button>
    </form>

    <br>
    <a href="{{ route('products.index', ['category' => $category->id]) }}">View all products</a>

</x-layout>
