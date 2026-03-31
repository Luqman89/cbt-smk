<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseQuestion;
use App\Models\PegawaiAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningController extends Controller
{
    public function index() {

        $user = Auth::user();

        $my_courses = $user->course()->with('category')->orderBy('id', 'DESC')->get();

        foreach($my_courses as $course) {

            $totalQuestionCount = $course->question()->count();

            $answeredQuestionsCount = PegawaiAnswer::where('user_id', $user->id)
            ->whereHas('question', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })->distinct()->count('course_question_id');

            if($answeredQuestionsCount < $totalQuestionCount) {
                $firstUnansweredQuestion = CourseQuestion::where('course_id', $course->id)
                ->whereNotIn('id', function($query) use ($user) {
                    $query->select('course_question_id')->from('pegawai_answers')
                    ->where('user_id', $user->id);
                })->orderBy('id', 'asc')->first();

                $course->nextQuestionId = $firstUnansweredQuestion ? $firstUnansweredQuestion->id : null;
            }
            else {
                $course->nextQuestionID = null;
            }
        }

        return view('pegawai.courses.index', [
            'my_courses' => $my_courses
        ]);
    }

    public function learning(Course $course, $question) {
        $user = Auth::user();

        $isEnrolled = $user->course()->where('course_id', $course->id)->exists();

        if(!$isEnrolled) {
            abort(404);
        }

        $currentQuestion = CourseQuestion::where('course_id', $course->id)->where('id', $question)->firstOrFail();
        return view('pegawai.courses.learning', [
            'course' => $course,
            'question' => $currentQuestion
        ]);
    }

    public function learning_finished(Course $course) {
        return view('pegawai.courses.learning_finished', [
            'course' => $course
        ]);
    }

    public function learning_rapport(Course $course) {

        $userId = Auth::id();

        $pegawaiAnswer = PegawaiAnswer::with('question')
        ->whereHas('question', function($query) use ($course) {
            $query->where('course_id', $course->id);
        })->where('user_id',$userId)->get();

        $totalQuestions = CourseQuestion::where('course_id', $course->id)->count();
        $correctAnswersCount = $pegawaiAnswer->where('answer', 'correct')->count();
        $passed = $correctAnswersCount == $totalQuestions;

        return view('pegawai.courses.learning_raport', [
            'course' => $course,
            'passed' => $passed,
            'pegawaiAnswer' => $pegawaiAnswer,
            'totalQuestions' => $totalQuestions,
            'correctAnswerCount' => $correctAnswersCount,
        ]);
    }
}
