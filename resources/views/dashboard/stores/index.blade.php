<x-layout>
    <x-slot name="heading">جميع المتاجر</x-slot>

    <!-- زر إضافة متجر جديد -->
    <a href="{{ route('stores.create') }}"
        style="display:inline-block;margin-bottom:15px;padding:8px 12px;background:#4CAF50;color:white;text-decoration:none;border-radius:5px;">
        إضافة متجر جديد
    </a>

    <br>

    @forelse ($stores as $store)
        <div style="margin-bottom:10px;display:flex;gap:8px;align-items:center;">
            <a href="{{ route('categories.index', ['store' => $store->id]) }}"
                style="flex:1;display:block;padding:12px 16px;background:#fff;border:1px solid #e7e6e3;border-radius:8px;text-decoration:none;color:inherit;box-shadow:0 6px 18px rgba(0,0,0,0.04);">
                <div style="font-weight:600;font-size:1.05rem">{{ $store->name }}</div>
                @if ($store->description)
                    <div style="color:#706f6c;font-size:0.9rem;margin-top:6px">{{ $store->description }}</div>
                @endif
            </a>

            <!-- زر تعديل المتجر -->
            <a href="{{ route('stores.edit', ['store' => $store->id]) }}"
                style="padding:6px 10px;background:#FFC107;color:#111;border-radius:5px;text-decoration:none;">تعديل</a>

            <!-- زر حذف المتجر -->
            <form action="{{ route('stores.destroy', ['store' => $store->id]) }}" method="POST"
                onsubmit="return confirm('هل أنت متأكد من حذف المتجر؟');" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit"
                    style="padding:6px 10px;background:#E53935;color:white;border:none;border-radius:5px;">حذف</button>
            </form>
        </div>
    @empty
        <p>لا يوجد متاجر حالياً.</p>
    @endforelse

</x-layout>
