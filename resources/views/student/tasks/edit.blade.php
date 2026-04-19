<x-student-layout>

<div class="min-h-screen relative overflow-hidden bg-[#0f0c29]">

    <!-- خلفية النجوم -->
    <canvas id="starsCanvas" class="absolute inset-0"></canvas>

    <!-- المحتوى -->
    <div class="relative z-10 p-10 max-w-3xl mx-auto">

        <!-- العنوان -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-white drop-shadow-lg">
                تعديل الواجب
            </h1>
            <p class="text-white/60 mt-2 text-lg">
                يمكنك تعديل تفاصيل الواجب ثم حفظ التغييرات.
            </p>
        </div>

        <!-- فورم التعديل -->
        <div class="backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl rounded-3xl p-8">

            <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- المادة -->
                <div>
                    <label class="text-white font-semibold">المادة</label>
                    <input type="text" name="subject" value="{{ $task->subject }}"
                           class="w-full mt-1 p-3 rounded-xl bg-white/20 text-white placeholder-white/70
                                  focus:outline-none focus:ring-2 focus:ring-indigo-400"
                           required>
                </div>

                <!-- الوصف -->
                <div>
                    <label class="text-white font-semibold">الوصف</label>
                    <textarea name="description" rows="4"
                              class="w-full mt-1 p-3 rounded-xl bg-white/20 text-white placeholder-white/70
                                     focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ $task->description }}</textarea>
                </div>

                <!-- وقت البداية -->
<div>
    <label class="text-white font-semibold">وقت البداية</label>
    <input type="datetime-local" name="start_at"
           value="{{ old('start_at', $task->start_at ? $task->start_at->format('Y-m-d\TH:i') : '') }}"
           class="w-full mt-1 p-3 rounded-xl bg-white/20 text-white
                  focus:outline-none focus:ring-2 focus:ring-indigo-400">
    @error('start_at')
        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
    @enderror
</div>

<!-- وقت النهاية -->
<div>
    <label class="text-white font-semibold">وقت النهاية</label>
    <input type="datetime-local" name="end_at"
           value="{{ old('end_at', $task->end_at ? $task->end_at->format('Y-m-d\TH:i') : '') }}"
           class="w-full mt-1 p-3 rounded-xl bg-white/20 text-white
                  focus:outline-none focus:ring-2 focus:ring-indigo-400">
    @error('end_at')
        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
    @enderror
</div>


                <!-- الحالة -->
                <div>
                    <label class="text-white font-semibold">الحالة</label>
                    <select name="is_done"
                            class="w-full mt-1 p-3 rounded-xl bg-[#1a1a2e]/80 text-white
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option class="text-white bg-[#1a1a2e]" value="0" {{ !$task->is_done ? 'selected' : '' }}>غير منجز</option>
                        <option class="text-white bg-[#1a1a2e]" value="1" {{ $task->is_done ? 'selected' : '' }}>منجز</option>
                    </select>
                </div>

                <!-- الأزرار -->
                <div class="flex justify-between mt-6">

                    <a href="{{ route('student.dashboard') }}"
                       class="px-6 py-3 rounded-xl bg-gray-500/40 text-white hover:bg-gray-500/60 transition">
                        رجوع
                    </a>

                    <button type="submit"
                            class="px-8 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600
                                   text-white font-bold shadow-lg hover:opacity-90 transition">
                        حفظ التعديلات
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

<!-- سكربت النجوم -->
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

</x-student-layout>
