<?php

namespace App\Http\Controllers\Counsellor;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentSearchController extends Controller
{
    public function search(Request $request)
    {
        $matric = trim($request->query('matric_no', ''));

        if ($matric === '') {
            return redirect()->route('counsellor.dashboard');
        }

        $student = Student::where('matric_no', 'like', "%{$matric}%")->first();

        if (! $student) {
            return back()->with('status', "No student found matching \"{$matric}\".");
        }

        return redirect()->route('counsellor.students.show', $student);
    }
}