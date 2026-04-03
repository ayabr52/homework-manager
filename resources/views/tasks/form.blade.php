@csrf

<!-- المادة -->
<div>
    <label class="text-gray-700 dark:text-gray-300 font-semibold">المادة</label>
    <input type="text" name="subject" value="{{ $task->subject ?? '' }}"
           class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700
                  text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-400"
           placeholder="مثال: رياضيات" required>
</div>

<!-- الوصف -->
<div>
    <label class="text-gray-700 dark:text-gray-300 font-semibold">الوصف</label>
    <textarea name="description" rows="3"
              class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700
                     text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-400"
              placeholder="شرح مختصر للواجب" required>{{ $task->description ?? '' }}</textarea>
</div>

<!-- تاريخ التسليم -->
<div>
    <label class="text-gray-700 dark:text-gray-300 font-semibold">تاريخ التسليم</label>
    <input type="date" name="due_date" value="{{ $task->due_date ?? '' }}"
           class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700
                  text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-400"
           required>
</div>

<!-- الحالة -->
<div>
    <label class="text-gray-700 dark:text-gray-300 font-semibold">الحالة</label>
    <select name="is_done"
            class="w-full mt-1 p-3 rounded-xl bg-gray-100 dark:bg-gray-700
                   text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-400">
        <option value="0" {{ isset($task) && $task->is_done == 0 ? 'selected' : '' }}>قيد التنفيذ</option>
        <option value="1" {{ isset($task) && $task->is_done == 1 ? 'selected' : '' }}>منجز</option>
    </select>
</div>
