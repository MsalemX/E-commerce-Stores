<x-layout>
    <x-slot name="heading">All Stores</x-slot>

    {{-- (تمت إزالة زر إضافة متجر للمستخدمين العاديين) --}}

    @if ($stores->isEmpty())
        <p>No stores yet.</p>
    @else
        {{-- شبكة عرض المتاجر --}}
        <div
            style="
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
            gap:20px;
            margin-bottom:30px;
        ">

            @foreach ($stores as $store)
                {{-- بطاقة المتجر --}}
                <a href="{{ route('client.categories.index', ['store' => $store->id]) }}"
                    style="text-decoration:none;color:inherit;">
                    <div
                        style="background:white;border:1px solid #e0e0e0;border-radius:10px;
                        overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);
                        cursor:pointer; transition: transform 0.2s;">

                        {{-- عند المرور بالفأرة --}}
                        <div
                            style="height:150px;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#f5f5f5;">
                            @if ($store->image)
                                <img src="{{ asset('storage/' . $store->image) }}" alt="{{ $store->name }}"
                                    style="width:100%;height:150px;object-fit:cover;display:block;">
                            @else
                                <div style="width:100%;text-align:center;color:#999;">Store image</div>
                            @endif
                        </div>

                        <div style="padding:15px;">
                            {{-- اسم المتجر --}}
                            <div style="font-size:1.1rem;font-weight:600;margin-bottom:6px;">
                                {{ $store->name }}
                            </div>

                            {{-- وصف المتجر إن وجد --}}
                            @if ($store->description)
                                <div style="color:#555;font-size:0.9rem;margin-bottom:10px;">
                                    {{ $store->description }}
                                </div>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach

        </div>

    @endif

</x-layout>
