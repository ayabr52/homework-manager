<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">
        تعديل بيانات الطالب
    </h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6 max-w-xl">

        <form action="{{ route('admin.students.update', $student->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">الاسم</label>
                <input type="text" name="name" value="{{ $student->name }}"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
            </div>

            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ $student->email }}"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
            </div>

            <button class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">
                حفظ التعديلات
            </button>

        </form>

    </div>

</x-admin-layout>
