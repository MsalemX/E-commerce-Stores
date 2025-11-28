<x-layout>
    <x-slot name="heading">السلة</x-slot>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (empty($cart))
        <p>السلة فارغة.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>المجموع</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                @php $grand = 0; @endphp
                @foreach ($cart as $item)
                    @php $grand += $item['total']; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ $item['price'] }}</td>
                        <td>{{ $item['total'] }}</td>
                        <td>
                            <form method="POST" action="{{ route('client.cart.remove') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                <button type="submit">إزالة</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3"><strong>المجموع الكلي</strong></td>
                    <td colspan="2"><strong>{{ $grand }}</strong></td>
                </tr>
            </tbody>
        </table>

        <br>
        @auth
            <a href="{{ route('checkout.show') }}">إتمام الشراء</a>
        @else
            <a href="{{ route('login') }}">سجل دخول لإتمام الشراء</a>
        @endauth
    @endif

    <br><br>
    <a href="{{ route('client.stores.index') }}">العودة للمتاجر</a>

</x-layout>
