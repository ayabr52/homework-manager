@csrf

@if ($errors->any())
    <div class="mb-4 p-3 rounded-xl bg-red-500/20 border border-red-400 text-red-100 text-sm">
        يوجد أخطاء في البيانات المدخلة، يرجى التحقق من الحقول أدناه.
    </div>
@endif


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
              placeholder="شرح مختصر للواجب">{{ $task->description ?? '' }}</textarea>
</div>

<!-- وقت البداية -->
<div>
    <label class="text-white dark:text-gray-900 font-semibold">وقت البداية</label>
    <input type="datetime-local" name="start_at"
           value="{{ old('start_at') }}"
           class="w-full mt-1 p-3 rounded-xl bg-white/20 dark:bg-gray-200
                  text-white dark:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-400">
    @error('start_at')
        <p class="mt-1 text-sm text-red-300 dark:text-red-600">{{ $message }}</p>
    @enderror
</div>

<!-- وقت النهاية -->
<div>
    <label class="text-white dark:text-gray-900 font-semibold">وقت النهاية</label>
    <input type="datetime-local" name="end_at"
           value="{{ old('end_at') }}"
           class="w-full mt-1 p-3 rounded-xl bg-white/20 dark:bg-gray-200
                  text-white dark:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-400">
    @error('end_at')
        <p class="mt-1 text-sm text-red-300 dark:text-red-600">{{ $message }}</p>
    @enderror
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
@if ($errors->any())
<script>
    document.getElementById('taskFormContainer').classList.remove('hidden');
</script>
@endif
<script>
document.querySelector('#taskFormContainer form').addEventListener('submit', function(e) {
    //   إذا المتصفح منع الإرسال بسبب       required → ما نغلق الفورم
    if (!this.checkValidity()) {
        e.preventDefault();
        return;
    }


});
</script>
