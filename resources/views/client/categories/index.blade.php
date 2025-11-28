<x-layout>
    <x-slot name="heading">Categories in: {{ $store->name }}</x-slot>

    @if ($categories->isEmpty())
        <p>No categories yet.</p>
    @else
        <div
            style="
                display:grid;
                grid-template-columns:repeat(auto-fill,minmax(200px,1fr));
                gap:20px;
                margin-top:20px;
            ">

            @foreach ($categories as $category)
                <a href="{{ route('client.products.index', ['category' => $category->id]) }}"
                    style="text-decoration:none;color:inherit;">
                    <div style="
                            background:white;
                            border:1px solid #e0e0e0;
                            border-radius:10px;
                            padding:20px;
                            text-align:center;
                            box-shadow:0 4px 12px rgba(0,0,0,0.05);
                            cursor:pointer;
                            transition: transform 0.2s, box-shadow 0.2s;
                        "
                        onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.05)';">
                        <div style="font-size:1.1rem;font-weight:600;">{{ $category->name }}</div>
                    </div>
                </a>
            @endforeach

        </div>
    @endif

    <br>
    <a href="{{ route('client.stores.index') }}"
        style="display:inline-block;margin-top:20px;padding:8px 14px;background:#4CAF50;color:white;text-decoration:none;border-radius:6px;">
        Back to stores
    </a>
</x-layout>
