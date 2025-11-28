<x-layout>
    <x-slot name="heading">تعديل المتجر: {{ $store->name }}</x-slot>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('stores.update', ['store' => $store->id]) }}">
        @csrf
        @method('PUT')

        <div>
            <label>اسم المتجر:</label>
            <input type="text" name="name" value="{{ old('name', $store->name) }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>الوصف:</label>
            <textarea name="description">{{ old('description', $store->description) }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">حفظ التغييرات</button>
    </form>

    <br>
    <a href="{{ route('stores.index') }}">العودة لقائمة المتاجر</a>

</x-layout>
