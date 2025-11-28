<x-layout>
    <x-slot name="heading"></x-slot> <!-- لا نحتاج عنوان ثابت في الهيدر -->

    <div
        style="min-height: 80vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color: white; padding: 40px; border-radius: 12px;">
        <h1 style="font-size: 3rem; margin-bottom: 20px; font-weight: bold;">مرحبًا بك في متجرنا العالمي</h1>
        <p style="font-size: 1.25rem; margin-bottom: 30px;">استعرض المتاجر، تصفح المنتجات، واشتري بكل سهولة وأمان</p>

        <div style="display: flex; gap: 15px; flex-wrap: wrap; justify-content: center;">
            <a href="{{ route('login') }}"
                style="padding: 12px 25px; background-color: white; color: #2575fc; font-weight: bold; border-radius: 8px; text-decoration: none;">تسجيل
                دخول</a>
            <a href="{{ route('register') }}"
                style="padding: 12px 25px; border: 2px solid white; color: white; font-weight: bold; border-radius: 8px; text-decoration: none;">إنشاء
                حساب</a>
        </div>
    </div>

    <div style="text-align: center; margin-top: 40px; color: #555;">
        <p>تمتع بتجربة تسوق سلسة وسريعة، واختر من بين أفضل المتاجر والمنتجات المتاحة حول العالم.</p>
    </div>
</x-layout>
