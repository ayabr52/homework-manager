<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">
        إضافة مهمة جديدة للطالب: {{ $student->name }}
    </h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6 max-w-2xl">

        <form action="{{ route('admin.tasks.store', $student->id) }}" method="POST" class="space-y-4">
            @csrf

            <!-- المادة -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">المادة</label>
                <input type="text" name="subject"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
            </div>

            <!-- الوصف -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold" >الوصف</label>
                <textarea name="description" rows="3"
                          class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white"></textarea>
            </div>

            <!-- وقت البداية -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold" required>وقت البداية</label>
                <input type="datetime-local" name="start_at"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- وقت النهاية -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold" required>وقت النهاية</label>
                <input type="datetime-local" name="end_at"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- زر الإضافة -->
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">
                إضافة المهمة
            </button>

        </form>

    </div>

</x-admin-layout>
