
<x-layouts.app title="Student Details">

    <div class="max-w-4xl mx-auto p-6">

        <!-- Page Heading -->
        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Student Details
        </h1>

        <!-- Student Details Card -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- ID -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        ID
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $student->id }}
                    </p>
                </div>

                <!-- Name -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Name
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $student->name }}
                    </p>
                </div>

                <!-- Email -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Email
                    </p>
                    <p class="text-lg font-semibold text-gray-900 break-all">
                        {{ $student->email }}
                    </p>
                </div>

                <!-- Phone -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Phone
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $student->phone }}
                    </p>
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Address
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $student->address }}
                    </p>
                </div>

                <!-- Date of Birth -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Date of Birth
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </p>
                </div>

                <!-- Age -->
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">
                        Age
                    </p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-3 mt-8 pt-6 border-t border-gray-200">

                <a
                    href="{{ route('students.edit', $student) }}"
                    class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer"
                >
                    Edit Student
                </a>

                <a
                    href="{{ route('students.index') }}"
                    class="inline-block px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600"
                >
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
