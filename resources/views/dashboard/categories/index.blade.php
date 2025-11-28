<x-layout>
    <x-slot name="heading">All Categories in: {{ $store->name }}</x-slot>

    <a href="{{ route('categories.create', ['store' => $store->id]) }}">
        Add New Category
    </a>

    <br><br>

    @if ($categories->isEmpty())
        <p>No categories yet.</p>
    @else
        <ul>
            @foreach ($categories as $category)
                <li style="margin-bottom:8px;display:flex;gap:8px;align-items:center;">
                    <a href="{{ route('products.index', ['category' => $category->id]) }}"
                        style="display:inline-block;padding:8px 12px;background:#007BFF;color:white;border-radius:4px;text-decoration:none;">{{ $category->name }}</a>

                    <a href="{{ route('categories.edit', ['store' => $store->id, 'category' => $category->id]) }}"
                        style="padding:4px 8px;background:#FFC107;color:#111;border-radius:4px;text-decoration:none;">Edit</a>

                    <form
                        action="{{ route('categories.destroy', ['store' => $store->id, 'category' => $category->id]) }}"
                        method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');"
                        style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            style="padding:4px 8px;background:#E53935;color:#fff;border:none;border-radius:4px;">Delete</button>
                    </form>
                </li>
                <li style="margin-bottom:8px;display:flex;gap:8px;align-items:center;">
                    <a href="{{ route('products.index', ['category' => $category->id]) }}"
                        style="flex:1;display:block;padding:10px 14px;background:#fff;border:1px solid #e7e6e3;border-radius:6px;text-decoration:none;color:inherit;">
                        <div style="font-weight:600">{{ $category->name }}</div>
                    </a>

                    <a href="{{ route('categories.edit', ['store' => $store->id, 'category' => $category->id]) }}"
                        style="padding:6px 10px;background:#FFC107;color:#111;border-radius:5px;text-decoration:none;">Edit</a>

                    <form
                        action="{{ route('categories.destroy', ['store' => $store->id, 'category' => $category->id]) }}"
                        method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');"
                        style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            style="padding:6px 10px;background:#E53935;color:#fff;border:none;border-radius:5px;">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif

</x-layout>
