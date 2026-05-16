<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Status;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function index()
    {
        $students = Student::with(['city', 'status'])->paginate(20);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $cities   = City::all();
        $statuses = Status::all();
        return view('students.create', compact('cities', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'surname'   => 'required|string|max:255',
            'address'   => 'nullable|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'city_id'   => 'required|exists:cities,id',
            'status_id' => 'required|exists:statuses,id',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $cities   = City::all();
        $statuses = Status::all();
        return view('students.edit', compact('student', 'cities', 'statuses'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'surname'   => 'required|string|max:255',
            'address'   => 'nullable|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'city_id'   => 'required|exists:cities,id',
            'status_id' => 'required|exists:statuses,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
