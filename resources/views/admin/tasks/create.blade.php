<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">
            إضافة مهمة جديدة للطالب  :   {{ $student->name }}
    </h2>

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6 max-w-2xl">

        <form action="{{ route('admin.tasks.store', $student->id) }}" method="POST" class="space-y-4">
            @csrf

            <!-- نمرّر ID الطالب -->
            <input type="hidden" name="user_id" value="{{ $student->id }}">

            <!-- الفورم المشترك -->
            @include('tasks.form')

            <!-- زر الإضافة -->
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">
                إضافة المهمة
            </button>
        </form>

    </div>

</x-admin-layout>
