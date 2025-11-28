<x-layout>
    <x-slot name="heading">جميع المتاجر</x-slot>

    @if ($stores->isEmpty())
        <p>لا يوجد متاجر حالياً.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach ($stores as $store)
                <a href="{{ route('client.categories.index', ['store' => $store->id]) }}"
                    style="display:block;padding:12px 16px;background:#fff;border:1px solid #e7e6e3;border-radius:8px;text-decoration:none;color:inherit;box-shadow:0 6px 18px rgba(0,0,0,0.04);">
                    <div style="font-weight:600;font-size:1.05rem">{{ $store->name }}</div>
                    @if ($store->description)
                        <div style="color:#706f6c;font-size:0.9rem;margin-top:6px">{{ $store->description }}</div>
                    @endif
                </a>
            @endforeach
        </div>
    @endif

</x-layout>
