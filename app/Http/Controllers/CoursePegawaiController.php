<?php

namespace App\Http\Controllers;

use App\Models\CoursePegawai;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\PegawaiAnswer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CoursePegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course)
    {
        $pegawai = $course->pegawai()->orderBy('id', 'DESC')->get();
        $questions = $course->question()->orderBy('id', 'DESC')->get();
        $totalQuestions = $questions->count();

        foreach($pegawai as $pegawais){
            $pegawaiAnswer = PegawaiAnswer::whereHas('question', function ($query) use ($course){
                $query->where('course_id', $course->id);
            })->where('user_id', $pegawais->id)->get();

            $answerCount = $pegawaiAnswer->count();
            $correctAnswerCount = $pegawaiAnswer->where('answer', 'correct')->count();
            
            if($answerCount == 0){
                $pegawais->status = 'Not Started';
            } else if($correctAnswerCount < $totalQuestions) {
                $pegawais->status = 'Not Passed';
            } else if($correctAnswerCount == $totalQuestions) {
                $pegawais->status = 'Passed';
            }
        }

        return view('admin.pegawai.index',[
            'course'  => $course,
            'questions' => $questions,
            'pegawai' => $pegawai,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course)
    {
        $pegawai = $course->pegawai()->orderBy('id', 'DESC')->get();

        return view('admin.pegawai.add_pegawai',[
            'course'  => $course,
            'pegawai' => $pegawai,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'email' => 'required|string'
        ]);

        $user = User::where('email', $request->email)->first();

        if(!$user) {
            $error = ValidationException::withMessages([
                'system_error' => ['Email tidak tersedia!'],
            ]);
            throw $error;
        }

        $isEnrolled = $course->pegawai()->where('user_id', $user->id)->exists();

        if($isEnrolled) {
            $error = ValidationException::withMessages([
                'system_error' => ['Pegawai sudah memiliki hak akses kelas!'],
            ]);
            throw $error;
        }

        DB::beginTransaction();

        try{
            $course->pegawai()->attach($user->id);
            DB::commit();
            return redirect()->route('dashboard.course.course_pegawai.index', $course);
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
    public function show(CoursePegawai $coursePegawai)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CoursePegawai $coursePegawai)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CoursePegawai $coursePegawai)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CoursePegawai $coursePegawai)
    {
        //
    }
}
