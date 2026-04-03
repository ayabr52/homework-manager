<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'لوحة التحكم' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f3f0ff] dark:bg-[#0f0c29] text-gray-900 dark:text-white transition duration-500">

<div class="flex">

    <!-- Sidebar -->
    <aside class="w-64 h-screen fixed right-0 top-0 bg-[#3b2e66] dark:bg-[#1a1533] text-white shadow-2xl flex flex-col py-8 px-6">

        <h2 class="text-xl font-bold mb-10 text-indigo-200">لوحة التحكم</h2>

        <nav class="flex flex-col gap-3">

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#4a3a80] transition text-indigo-100">
                📊 <span>الرئيسية</span>
            </a>

            <a href="{{ route('admin.students.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#4a3a80] transition text-indigo-100">
                👥 <span>الطلاب</span>
            </a>

            <a href="{{ route('admin.tasks.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#4a3a80] transition text-indigo-100">
                📝 <span>المهام</span>
            </a>

            <a href="{{ route('admin.settings') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#4a3a80] transition text-indigo-100">
                ⚙️ <span>الإعدادات</span>
            </a>

        </nav>

        <!-- Theme Toggle -->
        <button id="themeToggle"
                class="mt-10 flex items-center gap-3 px-3 py-2 rounded-lg bg-[#4a3a80] hover:bg-[#5b4a99] transition">
            🌗 <span>الوضع الليلي / النهاري</span>
        </button>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button class="flex items-center gap-3 px-3 py-2 rounded-lg bg-red-500/80 hover:bg-red-600 transition w-full">
                🚪 <span>تسجيل خروج</span>
            </button>
        </form>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 mr-64 p-10">

        <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6 transition">
            {{ $slot }}
        </div>

    </main>

</div>

<!-- Dark Mode Script -->
<script>
const html = document.documentElement;
const toggle = document.getElementById('themeToggle');

if (localStorage.getItem('theme') === 'dark') {
    html.classList.add('dark');
}

toggle.addEventListener('click', () => {
    html.classList.toggle('dark');
    localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
});
</script>

</body>
</html>
