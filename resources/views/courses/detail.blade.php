
<x-layouts.app title="Course Details">

    <div class="max-w-4xl mx-auto p-6">

        <!-- Page Heading -->
        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Course Details
        </h1>

        <!-- Course Details Card -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- ID -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        ID
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $course->id }}
                    </p>
                </div>

                <!-- Name -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Name
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $course->name }}
                    </p>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Description
                    </p>
                    <p class="text-gray-900">
                        {{ $course->description }}
                    </p>
                </div>

                <!-- Duration -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Duration
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $course->duration }} weeks
                    </p>
                </div>

                <!-- Fee -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Fee
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ number_format($course->fee, 2) }}
                    </p>
                </div>

                <!-- Difficulty -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Difficulty
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <!-- Active Status -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Active
                    </p>

                    @if($course->is_active)
                        <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                            Active
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-medium">
                            Inactive
                        </span>
                    @endif

                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-3 mt-8 pt-6 border-t border-gray-200">

                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer"
                >
                    Edit Course
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="inline-block px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600"
                >
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
