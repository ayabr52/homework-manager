<x-layouts.landing>

    <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-[#0f0c29] via-[#302b63] to-[#24243e]">

        <!-- تأثيرات ضوئية متحركة -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-purple-500/20 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-500/20 rounded-full blur-[150px] animate-ping"></div>

        <!-- خطوط ضوئية تتحرك -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute w-full h-full bg-[url('https://i.imgur.com/8fK4h7T.png')] bg-cover bg-center animate-slowMove"></div>
        </div>

        <!-- صندوق الواجهة -->
        <div class="relative z-10 bg-white/10 backdrop-blur-2xl border border-white/20 shadow-2xl rounded-3xl p-10 w-[90%] md:w-[55%] lg:w-[40%] text-center animate-fadeIn">

            <!-- أيقونة متحركة -->
            <div class="text-white text-7xl mb-6 animate-float">
                🎓
            </div>

            <!-- عنوان -->
            <h1 class="text-4xl font-extrabold text-white mb-4 drop-shadow-xl tracking-wide">
                منصة إدارة مهام الطالب
            </h1>

            <!-- وصف -->
            <p class="text-white/80 mb-10 leading-relaxed text-lg">
                واجهة فخمة، تجربة سلسة، وتنظيم كامل لمهامك الدراسية.
                كل شي مصمّم ليخلي يومك أسهل وأجمل.
            </p>

            <!-- أزرار -->
            <div class="flex flex-col gap-4">
                <a href="/login"
                   class="bg-white/90 text-indigo-800 font-bold py-3 rounded-xl shadow-xl hover:bg-white transition transform hover:scale-105">
                    تسجيل الدخول
                </a>

                <a href="/register"
                   class="bg-indigo-600 text-white font-bold py-3 rounded-xl shadow-xl hover:bg-indigo-700 transition transform hover:scale-105">
                    إنشاء حساب جديد
                </a>
            </div>

        </div>

    </div>

    <!-- Animations -->
    <style>
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-14px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 3.5s ease-in-out infinite;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 1.4s ease-out forwards;
        }

        @keyframes slowMove {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-80px); }
        }
        .animate-slowMove {
            animation: slowMove 12s linear infinite alternate;
        }
    </style>

</x-layouts.landing>
