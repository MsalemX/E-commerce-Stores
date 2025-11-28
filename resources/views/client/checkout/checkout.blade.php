<x-layout>
    <x-slot name="heading">Checkout</x-slot>

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf

        <div>
            <label>Name:</label>
            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                required>
            @error('customer_name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Address:</label>
            <textarea name="address" required>{{ old('address') }}</textarea>
            @error('address')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <h3>Cart contents</h3>
        <ul>
            @php $grand = 0; @endphp
            @foreach ($cart as $item)
                @php $grand += $item['total']; @endphp
                <li>{{ $item['name'] }} x {{ $item['quantity'] }} - {{ $item['total'] }}</li>
            @endforeach
        </ul>

        <p><strong>Total: {{ $grand }}</strong></p>

        <button type="submit">Pay Now</button>
    </form>

    <br>
    <a href="{{ route('client.cart.index') }}">Back to cart</a>

</x-layout>
