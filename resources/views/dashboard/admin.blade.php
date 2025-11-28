<x-layout>
    <x-slot name="heading">لوحة تحكم الأدمن</x-slot>

    <p>مرحباً {{ Auth::user()->name }}</p>

    <h3>جميع المتاجر</h3>

    <ul>
        @foreach ($stores as $store)
            <li>{{ $store->name }}</li>
        @endforeach
    </ul>

    <br>
    <a href="{{ route('stores.create') }}">إضافة متجر جديد</a>

    <br><br>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">تسجيل الخروج</button>
    </form>

</x-layout>
