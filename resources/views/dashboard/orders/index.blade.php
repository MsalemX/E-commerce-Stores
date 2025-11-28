<x-layout>
    <x-slot name="heading">الطلبات</x-slot>

    @if ($orders->isEmpty())
        <p>لا توجد طلبات بعد.</p>
    @else
        @foreach ($orders as $order)
            <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
                <div>
                    <strong>طلب رقم #{{ $order->id }}</strong><br>
                    {{ $order->customer_name }} — {{ $order->created_at->format('Y-m-d H:i') }}<br>
                    <strong>المجموع:</strong> {{ number_format($order->total, 2) }} SAR
                </div>

                <div style="margin-top:5px;">
                    <ul>
                        @foreach ($order->items as $item)
                            <li>{{ $item->product->name ?? 'غير معروف' }} x {{ $item->quantity }} — {{ $item->total }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    @endif

</x-layout>
