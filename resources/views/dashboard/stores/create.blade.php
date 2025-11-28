<x-layout>
    <x-slot name="heading">Add New Store</x-slot>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('stores.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Store Name:</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description') }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Store image (optional):</label>
            <input type="file" name="image" accept="image/*">
            @error('image')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Add</button>
    </form>

    <br>
    <a href="{{ route('stores.index') }}">Back to stores list</a>

</x-layout>
