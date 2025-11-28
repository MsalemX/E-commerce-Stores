<x-layout>
    <x-slot name="heading">Cart</x-slot>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (empty($cart))
        <p>Your cart is empty.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Action</th>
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
                                <button type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3"><strong>Grand Total</strong></td>
                    <td colspan="2"><strong>{{ $grand }}</strong></td>
                </tr>
            </tbody>
        </table>

        <br>
        @auth
            <a href="{{ route('checkout.show') }}">Checkout</a>
        @else
            <a href="{{ route('login') }}">Login to checkout</a>
        @endauth
    @endif

    <br><br>
    <a href="{{ route('client.stores.index') }}">Back to stores</a>

</x-layout>
