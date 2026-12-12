<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    
    public function index()
    {
        //only return the page. the data is loaded with fetch.
        return view('student.index');
    }

    // GET /students/create : show the empty form
    public function create()
    {
        return view('student.create');
    }

    // POST /students : save a new student
    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // GET /students/{student} : show one student
    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    // GET /students/{student}/edit : show the edit form
    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    // PUT /students/{student} : save the changes
    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // DELETE /students/{student} : delete
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Validation rules, written ONCE (Step 11)
    private function rules(?Student $student = null): array
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone'         => 'required|string|max:20',
            'address'       => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }

    public function data(Request $request)
{
    $search = trim((string) $request->query('search', ''));
    $page = max(1, (int) $request->query('page', 1));
    $perPage = 10;

    $query = Student::query();

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $total = (clone $query)->count();
    $lastPage = max(1, (int) ceil($total / $perPage));

    $students = $query
        ->orderBy('id')
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get(['id', 'name', 'email', 'phone']);

    return response()->json([
        'students' => $students,
        'current_page' => $page,
        'last_page' => $lastPage,
    ]);
}
}