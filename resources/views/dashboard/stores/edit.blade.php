<x-layout>
    <x-slot name="heading">Edit Store: {{ $store->name }}</x-slot>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('stores.update', ['store' => $store->id]) }}" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Store Name:</label>
            <input type="text" name="name" value="{{ old('name', $store->name) }}" required>
            <label>اسم المتجر:</label>
            <input type="text" name="name" value="{{ old('name', $store->name) }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <label>Description:</label>
        <textarea name="description">{{ old('description', $store->description) }}</textarea>
        <label>الوصف:</label>
        <textarea name="description">{{ old('description', $store->description) }}</textarea>
        @error('description')
            <p>{{ $message }}</p>
        @enderror
        </div>
        <label>Current store image:</label>
        <div>
            <label>صورة المتجر الحالية:</label>
            @if ($store->image)
                <div>
                    <img src="{{ asset('storage/' . $store->image) }}" alt="{{ $store->name }}"
                        style="max-width:200px;display:block;margin-bottom:8px;">
                    <div>No current image.</div>
                @else
                    <div>لا توجد صورة حالية.</div>
            @endif
            <div>
                <label>Update / upload new image (optional):</label>
                <input type="file" name="image" accept="image/*">
                <label>تحديث/رفع صورة جديدة (اختياري):</label>
                <input type="file" name="image" accept="image/*">
                @error('image')
                    <p>{{ $message }}</p>
                @enderror
                <button type="submit">Save changes</button>

                <button type="submit">حفظ التغييرات</button>
    </form>
    <a href="{{ route('stores.index') }}">Back to stores list</a>
    <br>
    <a href="{{ route('stores.index') }}">العودة لقائمة المتاجر</a>

</x-layout>
