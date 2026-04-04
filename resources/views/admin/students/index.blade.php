<x-admin-layout>

    <h2 class="text-2xl font-bold mb-8 text-gray-800 dark:text-white">
        قائمة الطلاب
    </h2>

    <!-- حقل البحث -->
    <input type="text" id="searchInput"
           placeholder="ابحث عن طالب..."
           class="p-3 mb-6 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white w-full max-w-md">

    <div class="bg-white dark:bg-[#1c1a3a] shadow-xl rounded-xl p-6">

        <!-- زر إضافة طالب -->
        <div class="mb-4">
            <a href="{{ route('admin.students.create') }}"
               class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
                + إضافة طالب
            </a>
        </div>

        <!-- جدول الطلاب -->
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="border-b border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300">
                    <th class="py-3">الاسم</th>
                    <th class="py-3">البريد الإلكتروني</th>
                    <th class="py-3">عدد المهام</th>
                    <th class="py-3">إجراءات</th>
                </tr>
            </thead>

            <tbody id="studentsTable">

                {{-- العرض الأساسي (pagination) --}}
                @foreach ($students as $student)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        <td class="py-3">{{ $student->name }}</td>
                        <td class="py-3">{{ $student->email }}</td>
                        <td class="py-3">{{ $student->tasks_count }}</td>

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

        <!-- Pagination -->
        <div class="mt-6" id="paginationWrapper">
            {{ $students->links() }}
        </div>

    </div>

    <!-- AJAX Search -->
    <script>
        let timer = null;
        let currentSearch = "";

        document.getElementById('searchInput').addEventListener('input', function () {
            clearTimeout(timer);
            currentSearch = this.value;

            timer = setTimeout(() => {

                // إذا البحث فاضي → رجّع العرض الطبيعي
                if (currentSearch.trim() === "") {
                    document.getElementById('paginationWrapper').style.display = "block";
                    window.location.reload(); // يرجّع الجدول الأصلي
                    return;
                }

                // إخفاء pagination أثناء البحث
                document.getElementById('paginationWrapper').style.display = "none";

                fetch(`{{ route('admin.students.search') }}?search=${currentSearch}`)
                    .then(response => response.json())
                    .then(data => {
                        let table = document.getElementById('studentsTable');
                        table.innerHTML = '';

                        if (data.length === 0) {
                            table.innerHTML = `
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-500 dark:text-gray-300">
                                        لا يوجد طلاب مطابقين
                                    </td>
                                </tr>
                            `;
                            return;
                        }

                        data.forEach(student => {
                            table.innerHTML += `
                                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                                    <td class="py-3">${student.name}</td>
                                    <td class="py-3">${student.email}</td>
                                    <td class="py-3">${student.tasks_count}</td>

                                    <td class="py-3 flex gap-2 justify-end">
                                        <a href="/admin/student/${student.id}/tasks"
                                           class="px-3 py-1 rounded-lg bg-indigo-500 text-white text-sm hover:bg-indigo-600">
                                            عرض المهام
                                        </a>
                                    </td>
                                </tr>
                            `;
                        });
                    });

            }, 250);
        });
    </script>

</x-admin-layout>
