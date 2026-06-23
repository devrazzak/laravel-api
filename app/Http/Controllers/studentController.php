<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class studentController extends Controller
{
    function list()
    {
        return Student::all();
    }

    function AddStudent(Request $request)
    {
        $student = new Student();
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->save();

        return response()->json(['message' => 'Student added successfully!']);
    }

    function updateStudent(Request $request)
    {
        $student = Student::find($request->id);
        if (!$student) {
            return response()->json(['message' => 'Student not found!'], 404);
        }

        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->save();

        return response()->json(['message' => 'Student updated successfully!']);
    }

    function deleteStudent(Request $request)
    {
        $student = Student::find($request->id);
        if (!$student) {
            return response()->json(['message' => 'Student not found!'], 404);
        }

        $student->delete();

        return response()->json(['message' => 'Student deleted successfully!']);
    }
}
