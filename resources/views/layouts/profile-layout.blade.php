<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الملف الشخصي</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">

    <div class="min-h-screen flex flex-col">

        {{-- الهيدر --}}
        <header class="bg-white dark:bg-gray-800 shadow">
            <div class="max-w-7xl mx-auto py-4 px-6">
                <h1 class="text-xl font-bold">الملف الشخصي</h1>
            </div>
        </header>

        {{-- المحتوى --}}
        <main class="flex-1 py-10">
            <div class="max-w-5xl mx-auto px-6">
                {{ $slot }}
            </div>
        </main>

    </div>

</body>
</html>
