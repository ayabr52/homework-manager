<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">
        تعديل المهمة
    </h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6 max-w-2xl">

        <form action="{{ route('admin.tasks.update', $task->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            @include('tasks.form')

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">
                حفظ التعديلات
            </button>
        </form>

    </div>

</x-admin-layout>
