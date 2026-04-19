<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">
        تعديل مهمة الطالب: {{ $task->student->name }}
    </h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6 max-w-2xl">

        <form action="{{ route('admin.tasks.update', [$task->user_id, $task->id]) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- المادة -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">المادة</label>
                <input type="text" name="subject" value="{{ $task->subject }}"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white"
                       required>
            </div>

            <!-- الوصف -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">الوصف</label>
                <textarea name="description" rows="3"
                          class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white">{{ $task->description }}</textarea>
            </div>

            <!-- وقت البداية -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">وقت البداية</label>
                <input type="datetime-local" name="start_at"
                       value="{{ $task->start_at ? $task->start_at->format('Y-m-d\TH:i') : '' }}"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- وقت النهاية -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">وقت النهاية</label>
                <input type="datetime-local" name="end_at"
                       value="{{ $task->end_at ? $task->end_at->format('Y-m-d\TH:i') : '' }}"
                       class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- الحالة -->
            <div>
                <label class="text-gray-700 dark:text-gray-300 font-semibold">الحالة</label>
                <select name="is_done"
                        class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="0" {{ $task->is_done == 0 ? 'selected' : '' }}>قيد التنفيذ</option>
                    <option value="1" {{ $task->is_done == 1 ? 'selected' : '' }}>منجز</option>
                </select>
            </div>

            <!-- زر التعديل -->
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">
                حفظ التعديلات
            </button>

        </form>

    </div>

</x-admin-layout>
