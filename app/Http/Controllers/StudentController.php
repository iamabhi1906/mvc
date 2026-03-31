<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.user');
    }
    const students = [
        ["id" => 1, "name" => "Nandha"],
        ["id" => 2, "name" => "Arin"],
        ["id" => 3, "name" => "Abhi"],
    ];
    public function students()
    {
        return view("students", ["students" => self::students]);
    }
    public function student($id = null)
    {
        $student = null;
        if ($id) {
            foreach (self::students as $stud) {
                if ($stud['id'] == (int) $id) {
                    $student = $stud;
                    break;
                }
            }
        }
        return view('student', ['student' => $student]);
    }
}
