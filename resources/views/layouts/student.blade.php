<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Student Dashboard' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen bg-[#0f0c29] dark:bg-[#e5e7eb] text-white dark:text-gray-900 transition-colors duration-500">

<div class="flex relative">

    <!-- Sidebar -->
    <aside
        class="fixed top-0 right-0 h-full w-20 hover:w-64 transition-all duration-500
               bg-white/5 dark:bg-gray-200/70 backdrop-blur-3xl border-l border-white/10 dark:border-gray-300
               z-50 shadow-[0_0_25px_rgba(255,255,255,0.08)]
               flex flex-col items-center py-6 group">

        <div class="flex flex-col items-center w-full h-full">

            <!-- البروفايل -->
            <div class="flex flex-col items-center w-full mb-12 px-4
                        transition-all duration-500 group-hover:translate-x-0 translate-x-2">

                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=4c51bf&color=fff&size=128"
                    class="w-14 h-14 rounded-full shadow-lg transition duration-500 group-hover:scale-110">

                <div class="opacity-0 group-hover:opacity-100 transition duration-500 mt-3 text-center w-full">
                    <h2 class="text-sm font-semibold truncate">{{ auth()->user()->name }}</h2>
                    <a href="{{ route('profile.edit') }}"
                    class="text-indigo-300 dark:text-indigo-700 text-xs hover:text-indigo-400 dark:hover:text-indigo-900">
                        تعديل الحساب
                    </a>
                </div>
            </div>

            <!-- Dark/Light Mode -->
            <button id="themeToggle"
                class="flex items-center gap-4 text-white/70 dark:text-gray-700 hover:text-white dark:hover:text-black
                       transition-all duration-300 hover:translate-x-2 w-full text-right mt-6">
                <span class="text-xl transition-transform duration-300 group-hover:scale-110">🌗</span>

                <span class="opacity-0 group-hover:opacity-100 transition duration-500 text-sm">
                    الوضع الليلي / النهاري
                </span>
            </button>

            <!-- الروابط -->
            <nav class="flex flex-col gap-6 w-full px-4 mt-8">

                <a href="{{ route('student.dashboard') }}"
                class="flex items-center gap-4 text-white/70 dark:text-gray-700 hover:text-white dark:hover:text-black
                       transition-all duration-300 hover:translate-x-2">
                    <span class="text-xl transition-transform duration-300 group-hover:scale-110">📘</span>

                    <span class="opacity-0 group-hover:opacity-100 transition duration-500 text-sm">
                        لوحة التحكم
                    </span>
                </a>

                <button id="toggleTaskForm"
                    class="flex items-center gap-4 text-white/70 dark:text-gray-700 hover:text-white dark:hover:text-black
                           transition-all duration-300 hover:translate-x-2 w-full text-right">
                    <span class="text-xl transition-transform duration-300 group-hover:scale-110">➕</span>

                    <span class="opacity-0 group-hover:opacity-100 transition duration-500 text-sm">
                        إضافة واجب
                    </span>
                </button>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button class="flex items-center gap-4 text-red-400 dark:text-red-600 hover:text-red-300 dark:hover:text-red-800
                                   transition-all duration-300 hover:translate-x-2 w-full">
                        <span class="text-xl transition-transform duration-300 group-hover:scale-110">🚪</span>

                        <span class="opacity-0 group-hover:opacity-100 transition duration-500 text-sm">
                            تسجيل خروج
                        </span>
                    </button>
                </form>

            </nav>

            <!-- Footer -->
            <div class="mt-auto text-[10px] text-white/30 dark:text-gray-500 opacity-0 group-hover:opacity-100 transition duration-500">
                © {{ date('Y') }} Student Panel
            </div>

        </div>
    </aside>

    <!-- المحتوى -->
    <main class="flex-1 transition-all duration-500 mr-20 group-hover:mr-64">
        {{ $slot }}
    </main>

</div>

<!-- Dark/Light Script -->
<script>
const html = document.documentElement;
const toggle = document.getElementById('themeToggle');

// تحميل الوضع من التخزين
if (localStorage.getItem('theme') === 'dark') {
    html.classList.add('dark');
}

toggle.addEventListener('click', () => {
    html.classList.toggle('dark');

    if (html.classList.contains('dark')) {
        localStorage.setItem('theme', 'dark');
    } else {
        localStorage.setItem('theme', 'light');
    }
});
</script>

</body>
</html>
