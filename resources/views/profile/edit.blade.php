<x-profile-layout>
    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('student.dashboard') }}"
   class="inline-block mb-6 px-4 py-2 rounded-lg bg-gray-600 text-white hover:bg-gray-700 transition">
    رجوع
</a>



    <div class="space-y-8">

        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">المعلومات الشخصية</h2>
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">تغيير كلمة المرور</h2>
            @include('profile.partials.update-password-form')
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl p-6">
            <h2 class="text-lg font-semibold text-red-500 mb-4">حذف الحساب</h2>
            @include('profile.partials.delete-user-form')
        </div>

    </div>

</x-profile-layout>
