<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->response('success', 'Students data successfully retrieved', Student::all(), 200);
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
    public function store(Request $request)
    {
        //
    }

    public function getPassedStudents()
    {
        $data = Student::where('passed', true)->get();

        return $this->response('success', 'Students data successfully retrieved', $data, 200);
    }

    public function getNotPassedStudents()
    {
        $data = Student::where('passed', false)->get();

        return $this->response('success', 'Students data successfully retrieved', $data, 200);
    }

    public function processedQuery(Request $request)
    {
        // return $request->queryInput;
        $response = Http::post('http://127.0.0.1:8001/ask', ['pertanyaan' => $request->queryInput]);
        $query = $response['data'];
        $message = $response['response'];
            $data = DB::select($query);

            return $this->response('success', 'Students data successfully retrieved', [
                'result' => $data,
                'response' => $message,
                'query' => $query,
            ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
