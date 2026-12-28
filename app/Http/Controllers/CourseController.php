<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    // Display all courses
    public function index(Request $request): View
    {
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('courses.index', compact('courses'));
    }

    // Search courses with pagination
    public function search(Request $request)
    {
        $search = $request->input('search', '');
        $user = $request->user();

        // Check user role
        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
            $query = $user->courses();
        }

        // Search by course details
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('duration', 'like', '%' . $search . '%')
                  ->orWhere('difficulty', 'like', '%' . $search . '%');
            });
        }

        // Pagination settings
        $perPage = 5;
        $page = max(1, (int) $request->input('page', 1));

        // Get total number of matching courses
        $total = $query->count();

        // Get courses for current page
        $courses = $query->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Calculate last page
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Return JSON response
        return response()->json([
            'courses' => $courses,
            'current_page' => $page,
            'last_page' => $lastPage
        ]);
    }

    // Show course creation form
    public function create(): View
    {
        return view('courses.create');
    }

    // Store a new course
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    // Display one particular course
    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.detail', compact('course'));
    }

    // Show edit form
    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    // Update an existing course
    public function update(
        Request $request,
        Course $course
    ): RedirectResponse {

        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'string', 'max:255'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete a course
    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
