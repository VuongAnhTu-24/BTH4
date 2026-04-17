<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;

class StudentController extends Controller
{
    public function index()
    {
        // Danh sách sinh viên
        $students = Student::with('classroom')->get();

        // 1. Sinh viên lớp CNTT1
        $cntt1 = Student::whereHas('classroom', function ($q) {
            $q->where('class_name', 'CNTT1');
        })->get();

        // 2. Môn học của sinh viên id = 1
        $subjects = Student::find(1)?->subjects ?? [];

        // 3. Đếm sinh viên theo lớp
        $countByClass = Classroom::withCount('students')->get();

        // 4. Số môn mỗi sinh viên (FIX lỗi GROUP BY bằng cách dùng Eloquent)
        $subjectCount = Student::withCount('subjects')->get();

        return view('students.index', compact(
            'students',
            'cntt1',
            'subjects',
            'countByClass',
            'subjectCount'
        ));
    }
}