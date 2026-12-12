<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display all students
    public function index()
{
return view("student.list");
}

    // Show create form
    public function create()
    {
        return view('student.create');
    }

    // Store student
    public function store(Request $request)
{
$student = Student::create($request->validate($this->rules()));
return redirect()
->route('students.index')
->with('success', "Student {$student->name} created successfully!");
}

    // Show student details
   public function show(Student $student)
{
return view('student.detail', [
'student' => $student,
]);
}

    // Show edit form
    public function edit(Student $student)
{
return view('student.edit', [
'student' => $student,
]);
}

    // Update student
 public function update(Request $request, Student $student)
{
$student->update($request->validate($this->rules($student)));
return redirect()
->route('students.show', $student)
->with('success', 'Student updated successfully!');
}


    // Delete student
    public function destroy(Student $student)
{
$student->delete();
return redirect()
->route('students.index')
->with('success', 'Student deleted successfully!');
}

public function data(Request $request)
{
    // Get the search term from the request.
    $search = $request->input('search');

    // Get the requested page.
    $page = $request->input('page', 1);

    // Set the number of students per page.
    $perPage = 10;

    // Create a Student query.
    $query = Student::query();

    // Apply the search condition if a search term exists.
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    // Get the total number of matching students.
    $totalStudents = $query->count();

    // Apply pagination using take() and skip().
    $students = $query
        ->take($perPage)
        ->skip(($page - 1) * $perPage)
        ->get();

    // Calculate the last page.
    $lastPage = max(1, ceil($totalStudents / $perPage));

    // Return the students and pagination information as JSON.
    return response()->json([
        'students' => $students,
        'current_page' => (int) $page,
        'last_page' => $lastPage,
    ]);
}

private function rules(?Student $student = null): array
{
return [
'name' => 'required|string|max:255',
'email' => [
'required', 'email', 'max:255',
Rule::unique('students')->ignore($student?->id),
],
'phone' => 'required|string|max:20',
'address' => 'nullable|string|max:500',
'date_of_birth' => 'nullable|date',
];
}
}
