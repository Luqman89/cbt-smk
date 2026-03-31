<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseAnswer;
use App\Models\CourseQuestion;
use App\Models\PegawaiAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;



class PegawaiAnswerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course, $question)
    {
        $question_details = CourseQuestion::where('id', $question)->first();
        
        $validated = $request->validate([
            'answer_id' => 'required|exists:course_answers,id'
        ]);

        DB::beginTransaction();

        try{
            $selectAnswer = CourseAnswer::find($validated['answer_id']);
            
            // dd($selectAnswer);

            if($selectAnswer->course_question_id != $question) {
                $error = ValidationException::withMessages([
                    'system_error' => ['System Error!' . ['Jawaban tidak tersedia pada pertanyaan!']],
                ]);
                throw $error;
            }

            $existingAnswer = PegawaiAnswer::where('user_id', Auth::id())->where('course_question_id', $question)
            ->first();

            if($existingAnswer) {
                $error = ValidationException::withMessages([
                    'system_error' => ['System Error!' . ['Pertanyaan sudah dijawab']],
                ]);
                throw $error;
            }

            $answerValue = $selectAnswer->is_correct ? 'correct' : 'wrong';

            PegawaiAnswer::create([
                'user_id' => Auth::id(),
                'course_question_id' => $question,
                'answer' => $answerValue
            ]);


            DB::commit();

            $nextQuestion = CourseQuestion::where('course_id', $course->id)
            ->where('id', '>', $question)->orderBy('id', 'asc')->first();

            if($nextQuestion){
                return redirect()->route('dashboard.learning.course',
                ['course' => $course->id, 'question' => $course->nextQuestion->Id]);
            }
            else {
                return redirect()->route('dashboard.learning.finished.course', $course->id);
            }
        }
        catch(\Exception $e){
            DB::rollBack();
            $error = ValidationException::withMessages([
                'system_error' => ['System Error!' . $e->getMessage()],
            ]);
            throw $error;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PegawaiAnswer $pegawaiAnswer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PegawaiAnswer $pegawaiAnswer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PegawaiAnswer $pegawaiAnswer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PegawaiAnswer $pegawaiAnswer)
    {
        //
    }
}
