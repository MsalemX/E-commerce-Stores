<x-layout>
    <x-slot name="heading">تعديل القسم: {{ $category->name }} ({{ $store->name }})</x-slot>

    <form method="POST" action="{{ route('categories.update', ['store' => $store->id, 'category' => $category->id]) }}">
        @csrf
        @method('PUT')

        <div>
            <label>اسم الكاتقوري:</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">حفظ</button>
    </form>

    <br>
    <a href="{{ route('categories.index', ['store' => $store->id]) }}">العودة لقائمة الأقسام</a>
</x-layout>
