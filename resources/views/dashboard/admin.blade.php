<x-layout>
    <x-slot name="heading">All Stores</x-slot>

    {{-- Add new store button --}}
    <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
        <a href="{{ route('stores.create') }}"
            style="padding:8px 14px;background:#4CAF50;color:white;text-decoration:none;border-radius:6px;">
            Add New Store
        </a>
    </div>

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
                <div
                    style="background:white;border:1px solid #e0e0e0;border-radius:10px;
                    overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);">

                    {{-- store image (or placeholder) --}}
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
                        {{-- store name --}}
                        <div style="font-size:1.1rem;font-weight:600;margin-bottom:6px;">
                            {{ $store->name }}
                        </div>

                        {{-- store description (if any) --}}
                        @if ($store->description)
                            <div style="color:#555;font-size:0.9rem;margin-bottom:10px;">
                                {{ $store->description }}
                            </div>
                        @endif

                        {{-- action buttons --}}
                        <div style="display:flex;gap:8px;margin-top:12px;">

                            {{-- open categories --}}
                            <a href="{{ route('categories.index', ['store' => $store->id]) }}"
                                style="flex:1;text-align:center;padding:7px 0;border-radius:6px;
                                background:#007BFF;color:white;text-decoration:none;">
                                Categories
                            </a>

                            {{-- edit button --}}
                            <a href="{{ route('stores.edit', ['store' => $store->id]) }}"
                                style="padding:7px 0;width:70px;text-align:center;border-radius:6px;
                                background:#FFC107;color:#222;text-decoration:none;">
                                Edit
                            </a>

                            {{-- delete button --}}
                            <form action="{{ route('stores.destroy', ['store' => $store->id]) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this store?');"
                                style="margin:0;width:70px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    style="width:100%;padding:7px 0;border:none;border-radius:6px;
                                    background:#E53935;color:white;">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>

    @endif

</x-layout>
