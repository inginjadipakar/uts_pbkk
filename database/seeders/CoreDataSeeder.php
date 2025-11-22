<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\ClassSchedule;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizSubmission;
use App\Models\User;
use App\Models\UserProgress;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CoreDataSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::firstOrCreate([
            'email' => 'teacher@example.com',
        ], [
            'name' => 'Ustadz Ahmad',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        $student = User::firstOrCreate([
            'email' => 'student@example.com',
        ], [
            'name' => 'Ahmad Student',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        $course = Course::firstOrCreate([
            'title' => 'Tahsin Level 1',
        ], [
            'description' => 'Dasar-dasar tajwid untuk pemula.',
            'level' => 'Tahsin 1',
            'teacher_id' => $teacher->id,
        ]);

        $materialVideo = CourseMaterial::firstOrCreate([
            'course_id' => $course->id,
            'title' => 'Pengantar Tajwid',
        ], [
            'type' => 'video',
            'url' => 'https://example.com/video/tajwid-intro',
            'order_index' => 1,
        ]);

        CourseMaterial::firstOrCreate([
            'course_id' => $course->id,
            'title' => 'Materi PDF Tajwid',
        ], [
            'type' => 'pdf',
            'url' => 'https://example.com/pdf/tajwid.pdf',
            'order_index' => 2,
        ]);

        $schedule = ClassSchedule::firstOrCreate([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'schedule_time' => Carbon::now()->addDays(1),
        ], [
            'meeting_type' => 'online',
            'meeting_link' => 'https://meet.example.com/tajwid',
        ]);

        Enrollment::firstOrCreate([
            'user_id' => $student->id,
            'course_id' => $course->id,
        ], [
            'enrolled_at' => now(),
        ]);

        Attendance::firstOrCreate([
            'schedule_id' => $schedule->id,
            'user_id' => $student->id,
        ], [
            'status' => 'present',
        ]);

        Assessment::firstOrCreate([
            'user_id' => $student->id,
            'course_id' => $course->id,
        ], [
            'makhraj_score' => 85,
            'tajwid_score' => 90,
            'kelancaran_score' => 80,
            'notes' => 'Perlu latihan pengucapan huruf qalqalah.',
        ]);

        $quiz = Quiz::firstOrCreate([
            'course_id' => $course->id,
            'title' => 'Quiz Dasar Tajwid',
        ]);

        $question = QuizQuestion::firstOrCreate([
            'quiz_id' => $quiz->id,
            'question' => 'Apa hukum bacaan nun sukun bertemu ba?',
        ], [
            'option_a' => 'Idgham bigunnah',
            'option_b' => 'Ikhfa haqiqi',
            'option_c' => 'Iqlab',
            'option_d' => 'Idzhar halqi',
            'correct_answer' => 'C',
        ]);

        QuizSubmission::firstOrCreate([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
        ], [
            'score' => 90,
            'submitted_at' => now(),
        ]);

        UserProgress::firstOrCreate([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'material_id' => $materialVideo->id,
        ], [
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        Certificate::firstOrCreate([
            'user_id' => $student->id,
            'course_id' => $course->id,
        ], [
            'certificate_url' => 'https://example.com/certificates/tahsin1.pdf',
            'issued_date' => now()->toDateString(),
        ]);
    }
}
