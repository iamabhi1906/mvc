<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.course');
    }
    const Student = [
        ["id" => 1, "name" => "Nandha"],
        ["id" => 2, "name" => "Arin"],
        ["id" => 3, "name" => "Abhi"],
    ];
    public function students()
    {
        return view("students", ["students" => self::Student]);
    }
    public function student($id = null)
    {
        $student = null;
        if ($id) {
            foreach (self::Student as $stud) {
                if ($stud['id'] == (int) $id) {
                    $student = $stud;
                    break;
                }
            }
        }
        return view('student', ['student' => $student]);
    }
}