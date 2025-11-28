<x-layout>
    <x-slot name="heading">تعديل المنتج: {{ $product->name }}</x-slot>

    <form method="POST"
        action="{{ route('products.update', ['category' => $category->id, 'product' => $product->id]) }}">
        @csrf
        @method('PUT')

        <div>
            <label>الاسم:</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>السعر:</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required>
            @error('price')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>الوصف:</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">حفظ التغييرات</button>
    </form>

    <br>
    <a href="{{ route('products.index', ['category' => $category->id]) }}">العودة لصفحة المنتجات</a>
</x-layout>
