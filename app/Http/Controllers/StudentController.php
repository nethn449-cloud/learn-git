<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::paginate(5);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('students', 'public');
        } else {
            $data['image'] = 'students/image.png';
        }

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Student added.');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if (
                $student->image &&
                !in_array($student->image, ['students/image.png', 'image.png', 'image copy.png', 'blank.png']) &&
                Storage::disk('public')->exists($student->image)
            ) {
                Storage::disk('public')->delete($student->image);
            }

            $data['image'] = $request->file('image')->store('students', 'public');
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Student updated.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $imagePath = $student->image;

        $student->delete();

        if (
            $imagePath &&
            !in_array($imagePath, ['students/image.png', 'image.png', 'image copy.png', 'blank.png']) &&
            Storage::disk('public')->exists($imagePath)
        ) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }
}
