<x-layout>
    <x-slot name="heading">إضافة متجر جديد</x-slot>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('stores.store') }}">
        @csrf

        <div>
            <label>اسم المتجر:</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>الوصف:</label>
            <textarea name="description">{{ old('description') }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">إضافة</button>
    </form>

    <br>
    <a href="{{ route('stores.index') }}">الرجوع لقائمة المتاجر</a>

</x-layout>
