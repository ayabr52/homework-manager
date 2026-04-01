<x-layouts.landing>

    <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-[#0f0c29] via-[#302b63] to-[#24243e]">

        <!-- الخلفية المتحركة -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute w-full h-full bg-[url('https://i.imgur.com/8fK4h7T.png')] bg-cover bg-center animate-slowMove"></div>
        </div>

        <!-- صندوق التسجيل -->
        <div class="relative z-10 bg-white/10 backdrop-blur-2xl border border-white/20 shadow-2xl rounded-3xl p-10 w-[90%] md:w-[45%] lg:w-[35%] animate-fadeIn">

            <h2 class="text-3xl font-bold text-white text-center mb-8">إنشاء حساب جديد</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label class="text-white">الاسم</label>
                    <input type="text" name="name" required
                           class="w-full mt-2 p-3 rounded-xl bg-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                <div class="mb-4">
                    <label class="text-white">البريد الإلكتروني</label>
                    <input type="email" name="email" required
                           class="w-full mt-2 p-3 rounded-xl bg-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                <div class="mb-4">
                    <label class="text-white">كلمة المرور</label>
                    <input type="password" name="password" required
                           class="w-full mt-2 p-3 rounded-xl bg-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                <div class="mb-6">
                    <label class="text-white">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full mt-2 p-3 rounded-xl bg-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                <button type="submit"
                        class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl shadow-xl hover:bg-indigo-700 transition transform hover:scale-105">
                    إنشاء حساب
                </button>

                <p class="text-white/80 text-center mt-6">
                    عندك حساب؟
                    <a href="/login" class="text-blue-300 hover:text-blue-400">تسجيل الدخول</a>
                </p>

            </form>
        </div>

    </div>

    <style>
        @keyframes slowMove {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-80px); }
        }
        .animate-slowMove {
            animation: slowMove 12s linear infinite alternate;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 1.4s ease-out forwards;
        }
    </style>

</x-layouts.landing>
