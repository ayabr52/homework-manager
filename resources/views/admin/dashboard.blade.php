<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">لوحة التحكم</h2>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

        <div class="p-6 rounded-xl bg-indigo-500 text-white shadow-lg">
            <h5 class="text-sm opacity-80">عدد الطلاب</h5>
            <h2 class="text-4xl font-bold mt-2">{{ $studentsCount }}</h2>
        </div>

        <div class="p-6 rounded-xl bg-purple-500 text-white shadow-lg">
            <h5 class="text-sm opacity-80">عدد المهام</h5>
            <h2 class="text-4xl font-bold mt-2">{{ $tasksCount }}</h2>
        </div>

    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6">

        <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-200">الطلاب والمهام</h3>

        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="border-b border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300">
                    <th class="py-3">الاسم</th>
                    <th class="py-3">الإيميل</th>
                    <th class="py-3">عدد المهام</th>
                    <th class="py-3">إجراءات</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($students as $student)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        <td class="py-3">{{ $student->name }}</td>
                        <td class="py-3">{{ $student->email }}</td>
                        <td class="py-3">{{ $student->tasks_count }}</td>
                        <td class="py-3 flex gap-2 justify-end">

                            <a href="/admin/student/{{ $student->id }}/tasks"
                               class="px-3 py-1 rounded-lg bg-indigo-500 text-white text-sm hover:bg-indigo-600">
                                عرض
                            </a>

                            <a href="#"
                               class="px-3 py-1 rounded-lg bg-green-500 text-white text-sm hover:bg-green-600">
                                إضافة
                            </a>

                            <a href="#"
                               class="px-3 py-1 rounded-lg bg-red-500 text-white text-sm hover:bg-red-600">
                                حذف
                            </a>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</x-admin-layout>
