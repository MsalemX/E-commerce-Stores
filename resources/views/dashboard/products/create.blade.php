<x-layout>
    <x-slot name="heading">إضافة منتج جديد إلى: {{ $category->name }}</x-slot>

    <form method="POST" action="{{ route('products.store', ['category' => $category->id]) }}">
        @csrf
        <div>
            <label>اسم المنتج:</label>
            <input type="text" name="name" placeholder="اسم المنتج" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>وصف المنتج:</label>
            <textarea name="description" placeholder="وصف المنتج">{{ old('description') }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>السعر:</label>
            <input type="number" step="0.01" name="price" placeholder="السعر" value="{{ old('price') }}" required>
            @error('price')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">أضف المنتج</button>
    </form>

    <br>
    <a href="{{ route('products.index', ['category' => $category->id]) }}">عرض جميع المنتجات</a>

</x-layout>
