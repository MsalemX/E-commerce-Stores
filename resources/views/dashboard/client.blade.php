<x-layout>
    <x-slot name="heading">لوحة تحكم العميل</x-slot>

    <p>مرحباً {{ Auth::user()->name }}</p>

    <ul>
        <li><a href="{{ route('client.stores.index') }}">استعراض المتاجر</a></li>
        <li><a href="{{ route('client.cart.index') }}">السلة</a></li>
        <li><a href="{{ route('checkout.show') }}">إتمام الطلب</a></li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">تسجيل الخروج</button>
    </form>

</x-layout>
