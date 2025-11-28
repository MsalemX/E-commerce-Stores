<x-layout>
    <x-slot name="heading">Client Dashboard</x-slot>

    <p style="font-size:1.1rem;margin-bottom:25px;">Welcome {{ Auth::user()->name }}</p>

    {{-- options grid --}}
    <div
        style="
        display:grid;
        grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
        gap:20px;
        margin-bottom:30px;
    ">

        {{-- بطاقة استعراض المتاجر --}}
        <a href="{{ route('client.stores.index') }}"
            style="background:white;border:1px solid #e0e0e0;border-radius:10px;
            padding:20px;text-decoration:none;color:inherit;box-shadow:0 4px 12px rgba(0,0,0,0.05);
            display:flex;flex-direction:column;align-items:center;">

            <div style="font-size:45px;color:#007BFF;margin-bottom:10px;">
                🏬
            </div>
            <div style="font-size:1.1rem;font-weight:700;">Browse Stores</div>
            <p style="color:#555;font-size:0.9rem;margin-top:8px;text-align:center;">
                Browse all available stores and start shopping.
            </p>
        </a>

        {{-- بطاقة السلة --}}
        <a href="{{ route('client.cart.index') }}"
            style="background:white;border:1px solid #e0e0e0;border-radius:10px;
            padding:20px;text-decoration:none;color:inherit;box-shadow:0 4px 12px rgba(0,0,0,0.05);
            display:flex;flex-direction:column;align-items:center;">

            <div style="font-size:45px;color:#FF9800;margin-bottom:10px;">
                🛒
            </div>
            <div style="font-size:1.1rem;font-weight:700;">Cart</div>
            <p style="color:#555;font-size:0.9rem;margin-top:8px;text-align:center;">
                View products you've added to your cart and proceed to checkout.
            </p>
        </a>

        {{-- بطاقة إتمام الطلب --}}
        <a href="{{ route('checkout.show') }}"
            style="background:white;border:1px solid #e0e0e0;border-radius:10px;
            padding:20px;text-decoration:none;color:inherit;box-shadow:0 4px 12px rgba(0,0,0,0.05);
            display:flex;flex-direction:column;align-items:center;">

            <div style="font-size:45px;color:#4CAF50;margin-bottom:10px;">
                ✅
            </div>
            <div style="font-size:1.1rem;font-weight:700;">Checkout</div>
            <p style="color:#555;font-size:0.9rem;margin-top:8px;text-align:center;">
                Review your order and complete the purchase easily.
            </p>
        </a>

    </div>

    {{-- Logout button --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="padding:8px 14px;background:#E53935;color:white;border:none;border-radius:6px;">
            Logout
        </button>
    </form>

</x-layout>
