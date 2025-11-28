<x-layout>
    <x-slot name="heading">Login</x-slot>

    <div
        style="max-width: 400px; margin: 50px auto; padding: 30px; border: 1px solid #ddd; border-radius: 12px; background-color: #f9f9f9;">
        @if ($errors->any())
            <div style="margin-bottom: 15px; color: red;">
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div style="margin-bottom: 15px;">
                <label for="email" style="display:block; margin-bottom:5px;">Email:</label>
                <input type="email" name="email" id="email" required
                    style="width:100%; padding:8px; border-radius:6px; border:1px solid #ccc;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="password" style="display:block; margin-bottom:5px;">Password:</label>
                <input type="password" name="password" id="password" required
                    style="width:100%; padding:8px; border-radius:6px; border:1px solid #ccc;">
            </div>

            <button type="submit"
                style="width:100%; padding:10px; background:#2575fc; color:white; font-weight:bold; border:none; border-radius:6px; cursor:pointer;">Login</button>
        </form>

        <p style="margin-top:15px; text-align:center;">
            Don't have an account? <a href="{{ route('register') }}" style="color:#2575fc;">Create account</a>
        </p>
    </div>
</x-layout>
