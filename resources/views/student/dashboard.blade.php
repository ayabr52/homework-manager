<link rel="stylesheet" href="/fullcalendar/core.css">
<link rel="stylesheet" href="/fullcalendar/daygrid.css">

<script src="/fullcalendar/core.js"></script>
<script src="/fullcalendar/daygrid.js"></script>
<script src="/fullcalendar/interaction.js"></script>

<x-student-layout>

<div class="min-h-screen relative overflow-hidden
            bg-[#0f0c29] dark:bg-gray-200 transition-colors duration-500">

    <!-- خلفية النجوم -->
    <canvas id="starsCanvas" class="absolute inset-0"></canvas>

    <!-- المحتوى -->
    <div class="relative z-10 p-10">

        <!-- العنوان -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-white dark:text-gray-900 drop-shadow-lg">
                لوحة التحكم — واجباتي
            </h1>
            <p class="text-white/60 dark:text-gray-700 mt-2 text-lg">
                متابعة واجباتك بطريقة بسيطة واحترافية.
            </p>
        </div>
         <!-- Toast Notification -->
        @if(session('success'))
    <div id="toast"
        class="fixed top-6 left-1/2 -translate-x-1/2
               bg-green-500/30 dark:bg-green-600/40 backdrop-blur-xl border border-green-300/40
               text-white dark:text-gray-900 px-6 py-4 rounded-2xl shadow-2xl text-sm
               toast-fade-in z-[9999]">
        {{ session('success') }}
    </div>
@endif

<style>
.toast-fade-in {
    opacity: 0;
    animation: toastIn 0.4s ease-out forwards;
}

@keyframes toastIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes toastOut {
    from { opacity: 1; }
    to { opacity: 0; }
}
</style>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const toast = document.getElementById("toast");
    if (toast) {
        setTimeout(() => {
            toast.style.animation = "toastOut 0.5s ease-in forwards";
            setTimeout(() => toast.remove(), 500);
        }, 2500);
             }
           });
       </script>
 <!----------- End of  Toast Notification -------->

        <!-- زر إضافة واجب جديد -->
        <div class="flex justify-center mb-10">
<button class="toggleTaskForm bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition transform hover:scale-105">

                +  إضافة واجب
            </button>
        </div>

<!-- فورم إضافة واجب جديد -->
<div id="taskFormContainer" class="hidden max-w-3xl mx-auto mb-12">
    <div class="backdrop-blur-xl bg-white/10 dark:bg-gray-300/40
                border border-white/20 dark:border-gray-400 shadow-2xl rounded-3xl p-6">

        <h2 class="text-2xl font-bold text-white dark:text-gray-900 mb-4 text-center">
            إضافة واجب جديد
        </h2>

        <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- المادة -->
            <div>
                <label class="text-white dark:text-gray-900 font-semibold">المادة</label>
                <input type="text" name="subject" value="{{ old('subject') }}"
                       class="w-full mt-1 p-3 rounded-xl bg-white/20 dark:bg-gray-200
                              text-white dark:text-gray-900 placeholder-white/70 dark:placeholder-gray-600
                              focus:outline-none focus:ring-2 focus:ring-indigo-400"
                       placeholder="مثال: رياضيات" required>

                @error('subject')
                    <p class="mt-1 text-sm text-red-300 dark:text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- الوصف -->
            <div>
                <label class="text-white dark:text-gray-900 font-semibold">الوصف</label>
                <textarea name="description" rows="3"
                          class="w-full mt-1 p-3 rounded-xl bg-white/20 dark:bg-gray-200
                                 text-white dark:text-gray-900 placeholder-white/70 dark:placeholder-gray-600
                                 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                          placeholder="شرح مختصر للواجب">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-300 dark:text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- وقت البداية -->
            <div>
                <label class="text-white dark:text-gray-900 font-semibold">وقت البداية</label>
                <input type="datetime-local" name="start_at" value="{{ old('start_at') }}"
                       class="w-full mt-1 p-3 rounded-xl bg-white/20 dark:bg-gray-200
                              text-white dark:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-400">

                @error('start_at')
                    <p class="mt-1 text-sm text-red-300 dark:text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- وقت النهاية -->
            <div>
                <label class="text-white dark:text-gray-900 font-semibold">وقت النهاية</label>
                <input type="datetime-local" name="end_at" value="{{ old('end_at') }}"
                       class="w-full mt-1 p-3 rounded-xl bg-white/20 dark:bg-gray-200
                              text-white dark:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-400">

                @error('end_at')
                    <p class="mt-1 text-sm text-red-300 dark:text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- زر الإضافة -->
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600
                           text-white font-bold shadow-lg hover:opacity-90 transition">
                إضافة الواجب
            </button>
        </form>

    </div>
</div>



        <!-- حالة عدم وجود مهام -->
        @if($tasks->isEmpty())
            <p class="text-center text-white/80 dark:text-gray-700 text-xl">
                لا يوجد واجبات بعد — ابدأ بإضافة أول واجب لك.
            </p>

        @else
        <!-- جدول المهام -->
<div class="bg-white/10 dark:bg-gray-300/40 backdrop-blur-xl border border-white/10 dark:border-gray-400 rounded-3xl p-6 shadow-2xl">

    <table class="w-full text-center text-white dark:text-gray-900">
        <thead>
            <tr class="text-indigo-200 dark:text-indigo-700 border-b border-white/10 dark:border-gray-500">
                <th class="py-3">المادة</th>
                <th class="py-3">الوصف</th>
                <th class="py-3">وقت البداية</th>
                <th class="py-3">وقت النهاية</th>
                <th class="py-3">الحالة</th>
                <th class="py-3">إجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($tasks as $task)
            <tr class="border-b border-white/5 dark:border-gray-400 hover:bg-white/5 dark:hover:bg-gray-200 transition">

                <!-- المادة -->
                <td class="py-3">{{ $task->subject }}</td>

                <!-- الوصف -->
                <td class="py-3">{{ $task->description }}</td>

                <!-- وقت البداية -->
                <td class="py-3">
                    @if($task->start_at)
                        {{ $task->start_at->format('Y-m-d H:i') }}
                    @else
                        <span class="text-gray-300 dark:text-gray-600 text-sm">—</span>
                    @endif
                </td>

                <!-- وقت النهاية -->
                <td class="py-3">
                    @if($task->end_at)
                        {{ $task->end_at->format('Y-m-d H:i') }}
                    @else
                        <span class="text-gray-300 dark:text-gray-600 text-sm">—</span>
                    @endif
                </td>

                <!-- الحالة -->
                <td class="py-3">
                    @if($task->is_done)
                        <span class="px-3 py-1 bg-green-600/70 dark:bg-green-500/70 rounded-lg text-white dark:text-gray-900 text-sm">
                            منجز
                        </span>
                    @else
                        <span class="px-3 py-1 bg-yellow-600/70 dark:bg-yellow-500/70 rounded-lg text-white dark:text-gray-900 text-sm">
                            غير منجز
                        </span>
                    @endif
                </td>

                <!-- الإجراءات -->
                <td class="py-3 flex justify-center gap-3">

                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="px-4 py-2 bg-indigo-600 dark:bg-indigo-500 rounded-lg text-white dark:text-gray-900 hover:bg-indigo-700 dark:hover:bg-indigo-600 transition">
                        تعديل
                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 bg-red-600 dark:bg-red-500 rounded-lg text-white dark:text-gray-900 hover:bg-red-700 dark:hover:bg-red-600 transition">
                            حذف
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $tasks->links() }}

</div>

        @endif
        <!-------------- End of table ----------------->

         <!----------------------- Celendar ---------------------------->
    <div class="mt-12 bg-white/10 dark:bg-gray-300/40 backdrop-blur-xl border border-white/10 dark:border-gray-400 rounded-3xl p-6 shadow-2xl">
        <h2 class="text-2xl font-bold text-white dark:text-gray-900 mb-4 text-center">
            التقويم الدراسي
        </h2>

        <div id="calendar" class="bg-white dark:bg-gray-200 rounded-xl p-4"></div>

        <!-------Script of Calendar ---------->

    <script>
    const tasks = @json($tasks);
    </script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    let calendarEl = document.getElementById('calendar');

    // نحول بيانات التقويم إلى Events يفهمها FullCalendar
    let events = @json($calendarTasks).map(task => ({
    title: task.subject,
    start: task.start_at,
    end: task.end_at,
    color: task.is_done ? '#22c55e' : '#eab308',
    url: `/tasks/${task.id}/edit`
                   }));


    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        timeZone: 'local',
        locale: 'ar',
        height: 650,
        events: events, // ← رجعنا نستخدم events بعد تحويلها
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            if (info.event.url) {
                window.location.href = info.event.url;
            }
        }
    });

    calendar.render();
});
</script>


    </div> <!--end of celendar--->

</div> <!-- نهاية المحتوى الحقيقي -->



</div>
    </div>



<!-- ⭐ سكربت النجوم -->
<script>
const canvas = document.getElementById("starsCanvas");
const ctx = canvas.getContext("2d");

let stars = [];

function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}

function createStars() {
    stars = [];
    for (let i = 0; i < 150; i++) {
        stars.push({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height,
            size: Math.random() * 2,
            speed: Math.random() * 0.5 + 0.2
        });
    }
}

function animateStars() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    stars.forEach(star => {
        star.y += star.speed;

        if (star.y > canvas.height) {
            star.y = 0;
            star.x = Math.random() * canvas.width;
        }

        ctx.fillStyle = "rgba(255,255,255,0.8)";
        ctx.beginPath();
        ctx.arc(star.x, star.y, star.size, 0, Math.PI * 2);
        ctx.fill();
    });

    requestAnimationFrame(animateStars);
}

window.addEventListener("resize", () => {
    resizeCanvas();
    createStars();
});

resizeCanvas();
createStars();
animateStars();
</script>


<!--------- السكريبت الجديد ------------>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".toggleTaskForm");
    const formContainer = document.getElementById("taskFormContainer");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            formContainer.classList.toggle("hidden");
        });
    });

    @if ($errors->any())
        formContainer.classList.remove("hidden");
    @endif
});
</script>

</x-student-layout>
