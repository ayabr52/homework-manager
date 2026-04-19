<x-admin-layout>

    <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">
        تفاصيل المهمة
    </h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6 max-w-3xl">

        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">عنوان المهمة:</h3>
            <p class="text-gray-900 dark:text-gray-100 text-xl font-bold">{{ $task->subject }}</p>
        </div>

        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">الوصف:</h3>
            <p class="text-gray-800 dark:text-gray-200 leading-relaxed">{{ $task->description }}</p>
        </div>

        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">الطالب:</h3>
            <p class="text-gray-900 dark:text-gray-100">{{ $task->student->name }}</p>
        </div>

        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">تاريخ التسليم:</h3>
            <p class="text-gray-900 dark:text-gray-100">{{ $task->end_at }}</p>
        </div>

        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">الحالة:</h3>
            <span class="px-3 py-1 rounded-lg text-sm
                {{ $task->is_done ? 'bg-green-500 text-white' : 'bg-yellow-500 text-white' }}">
                {{ $task->is_done ? 'منجز' : 'قيد التنفيذ' }}
            </span>
        </div>

        <div class="flex gap-3 mt-6">

            <a href="{{ route('admin.tasks.edit', [$task->user_id, $task->id]) }}"
               class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                تعديل
            </a>

            <form action="{{ route('admin.tasks.delete', [$task->user_id, $task->id]) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                    حذف
                </button>
            </form>

            <a href="{{ route('admin.tasks.index') }}"
               class="px-4 py-2 rounded-lg bg-gray-500 text-white hover:bg-gray-600">
                رجوع
            </a>

        </div>

    </div>

</x-admin-layout>
