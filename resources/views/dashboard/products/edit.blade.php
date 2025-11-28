<x-layout>
    <x-slot name="heading">Edit Product: {{ $product->name }}</x-slot>

    <form method="POST" action="{{ route('products.update', ['category' => $category->id, 'product' => $product->id]) }}"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Price:</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required>
            @error('price')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Current image:</label>
            @if ($product->image)
                <div>
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        style="max-width:200px;display:block;margin-bottom:8px;">
                </div>
            @else
                <div>No current image.</div>
            @endif
        </div>

        <div>
            <label>Update / upload new image (optional):</label>
            <input type="file" name="image" accept="image/*">
            @error('image')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Save changes</button>
    </form>

    <br>
    <a href="{{ route('products.index', ['category' => $category->id]) }}">العودة لصفحة المنتجات</a>
</x-layout>
