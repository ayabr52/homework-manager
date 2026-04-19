<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the `tasks` table which stores all student tasks.
     * Each task belongs to a specific user (student) and contains:
     * - subject: عنوان المهمة
     * - description: وصف المهمة
     * - start_at / end_at: وقت البداية والنهاية
     * - is_done: حالة الإنجاز
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Foreign key: each task belongs to a user (student)
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Task details
            $table->string('subject');
            $table->text('description')->nullable();

            // Task schedule
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();

            // Task status
            $table->boolean('is_done')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the `tasks` table if it exists.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
