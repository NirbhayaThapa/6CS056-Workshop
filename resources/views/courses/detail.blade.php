<x-layouts.app title="Course Details">

    <div class="max-w-3xl mx-auto p-6">

        <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">

            {{-- Page Heading --}}
            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Course Details
            </h1>

            {{-- Course Information --}}
            <div class="space-y-4 text-gray-700">

                <p>
                    <strong>ID:</strong>
                    {{ $course->id }}
                </p>

                <p>
                    <strong>Name:</strong>
                    {{ $course->name }}
                </p>

                <p>
                    <strong>Description:</strong>
                    {{ $course->description }}
                </p>

                <p>
                    <strong>Duration:</strong>
                    {{ $course->duration }} weeks
                </p>

                <p>
                    <strong>Fee:</strong>
                    {{ number_format($course->fee, 2) }}
                </p>

                <p>
                    <strong>Difficulty:</strong>
                    {{ $course->difficulty }}
                </p>

                <p>
                    <strong>Status:</strong>

                    @if($course->is_active)
                        <span class="text-green-600 font-semibold">
                            Active
                        </span>
                    @else
                        <span class="text-red-600 font-semibold">
                            Inactive
                        </span>
                    @endif

                </p>

            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center gap-3 mt-8">

                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition"
                >
                    Edit Course
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition"
                >
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
