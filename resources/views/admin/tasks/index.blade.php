<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">كل المهام</h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6">

        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="border-b border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300">
                    <th class="py-3">المهمة</th>
                    <th class="py-3">الطالب</th>
                    <th class="py-3">الحالة</th>
                    <th class="py-3">تاريخ الإنشاء</th>
                    <th class="py-3">إجراءات</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($tasks as $task)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 transition">

                        <td class="py-3">{{ $task->title }}</td>
                        <td class="py-3">{{ $task->student->name }}</td>

                        <td class="py-3">
                            <span class="px-3 py-1 rounded-lg text-sm
                                {{ $task->completed ? 'bg-green-500 text-white' : 'bg-yellow-500 text-white' }}">
                                {{ $task->completed ? 'منجز' : 'قيد التنفيذ' }}
                            </span>
                        </td>

                        <td class="py-3">{{ $task->created_at->format('Y-m-d') }}</td>

                        <td class="py-3 flex gap-2 justify-end">

                            <a href="/admin/tasks/{{ $task->id }}"
                               class="px-3 py-1 rounded-lg bg-indigo-500 text-white text-sm hover:bg-indigo-600">
                                عرض
                            </a>

                            <a href="#"
                               class="px-3 py-1 rounded-lg bg-green-500 text-white text-sm hover:bg-green-600">
                                تعديل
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
