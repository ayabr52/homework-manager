<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">
        قائمة الطلاب
    </h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6">

        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="border-b border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300">
                    <th class="py-3">الاسم</th>
                    <th class="py-3">البريد الإلكتروني</th>
                    <th class="py-3">عدد المهام</th>
                    <th class="py-3">إجراءات</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($students as $student)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 transition">

                        <td class="py-3">{{ $student->name }}</td>
                        <td class="py-3">{{ $student->email }}</td>
                        <td class="py-3">{{ $student->tasks->count() }}</td>

                        <td class="py-3 flex gap-2 justify-end">

                            <a href="{{ route('admin.students.tasks', $student->id) }}"
                               class="px-3 py-1 rounded-lg bg-indigo-500 text-white text-sm hover:bg-indigo-600">
                                عرض المهام
                            </a>

                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</x-admin-layout>
