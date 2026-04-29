<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function showForm()
    {
        return view('simpleForm');
    }

    public function getUploadForm()
    {
        return view('upload');
    }

    public function uploadFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg|jpeg|max:2048',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $fileName);
        return "File uploaded successfully!";

    }

    public function submitForm(Request $request)
    {
        $name = $request->input('name');
        $email = $request->input('email');
        return "Form submitted successfully! Name: {$name}, Email: {$email}";
    }
}
