<x-layout>
    <x-slot name="heading">إضافة كاتقوري جديد</x-slot>

    <form method="POST" action="{{ route('categories.store', ['store' => $store->id]) }}">
        @csrf
        <div>
            <label>اسم الكاتقوري:</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">أضف</button>
    </form>

    <br>
    <a href="{{ route('categories.index', ['store' => $store->id]) }}">الرجوع لعرض الكاتقوري</a>

</x-layout>
