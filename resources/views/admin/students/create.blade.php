<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">
        إضافة طالب جديد
    </h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6 max-w-xl">

        {{-- عرض الأخطاء --}}
        @if ($errors->any())
            <div class="p-4 mb-4 rounded-xl bg-red-500 text-white">
                <ul class="list-disc pr-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.students.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">الاسم</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
            </div>

            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
            </div>

            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">كلمة المرور</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
            </div>

            <button class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">
                إضافة الطالب
            </button>

        </form>

    </div>

</x-admin-layout>
