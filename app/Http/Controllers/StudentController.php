<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

class StudentController extends Controller
{
    public function addStudent(Request $request){

        echo"This funtion is working";
    }

    public function show()
    {
        return "List of Students";
    }

    public function add()
    {
        return "Add the student";
    }

    public function delete()
    {
        return "Delete Student";
    }

    public function about($name)
    {
        return $name;
    }

    public function search(Request $request){

        //return $request->search;

        $studentData=Student::where('name','like', "%$request->search%")->get();
        return $studentData;

    }
}
