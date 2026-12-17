
<x-layouts.app title="Create Course">

    <div class="max-w-2xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">Create Course</h1>

        <form action="{{ route('courses.store') }}" method="POST"
              class="space-y-4">

            @csrf

            @include('courses._form')

            <div class="flex items-center gap-3 mt-6">

                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer"
                >
                    Create Course
                </button>

                <a
                    href="{{ route('courses.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
