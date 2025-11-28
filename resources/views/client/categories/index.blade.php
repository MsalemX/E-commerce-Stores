<x-layout>
    <x-slot name="heading">الأقسام في: {{ $store->name }}</x-slot>

    @if ($categories->isEmpty())
        <p>لا يوجد أقسام حالياً.</p>
    @else
        <ul>
            @foreach ($categories as $category)
                <li>
                    <a href="{{ route('client.products.index', ['category' => $category->id]) }}">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <br>
    <a href="{{ route('client.stores.index') }}">العودة للمتاجر</a>
</x-layout>
