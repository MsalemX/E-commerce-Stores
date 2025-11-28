<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $heading ?? 'متجري' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #4f46e5;
            color: #fff;
            padding: 15px 20px;
            text-align: center;
            position: relative;
        }

        main {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        a {
            color: #4f46e5;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
        }

        th {
            background-color: #f3f3f3;
        }

        button {
            padding: 6px 12px;
            border: none;
            background-color: #4f46e5;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #3730a3;
        }

        input,
        textarea {
            width: 100%;
            padding: 6px;
            margin-top: 4px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    @php
        $cart = session('cart', []);
        $cartCount = 0;
        foreach ($cart as $c) {
            $cartCount += isset($c['quantity']) ? (int) $c['quantity'] : 1;
        }
    @endphp

    <header>
        @auth
            <form method="POST" action="{{ route('logout') }}"
                style="position:absolute; left:20px; top:50%; transform:translateY(-50%);">
                @csrf
                <button type="submit"
                    style="padding:6px 10px;background:#e11d48;border-radius:6px;color:#fff;border:none;cursor:pointer;">
                    Logout
                </button>
            </form>
        @endauth

        {{-- Cart button in header (visible only on client pages) --}}
        @unless (request()->is('owner/*'))
            <a href="{{ route('client.cart.index') }}"
                style="position:absolute; left:120px; top:50%; transform:translateY(-50%); padding:6px 10px;background:#06b6d4;border-radius:6px;color:#fff;border:none;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                <span>Cart</span>
                <span style="background:rgba(255,255,255,0.15);padding:2px 6px;border-radius:999px;font-size:0.85rem;">
                    {{ $cartCount }}
                </span>
            </a>
        @endunless

        <h1 style="margin:0;font-size:1.4rem;">Infinity Buy</h1>
        @if (!empty($heading))
            <div style="font-size:0.95rem;opacity:0.95;margin-top:6px;">{{ $heading }}</div>
        @endif
    </header>

    <main>
        {{ $slot }}
    </main>

</body>

</html>
