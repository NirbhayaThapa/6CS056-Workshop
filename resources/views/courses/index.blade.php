
<x-layouts.app title="Courses">

    <div class="max-w-7xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">Courses</h1>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        <!-- Search and Create Course -->
        <div class="flex flex-col sm:flex-row justify-between gap-4 mb-6">

            <input
                type="search"
                id="course-search"
                placeholder="Search courses..."
                class="w-full sm:w-80 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

            <a
                href="{{ route('courses.create') }}"
                class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center"
            >
                Create Course
            </a>

        </div>

        <!-- Courses Table -->
        <div class="overflow-x-auto">

            <table class="w-full border-collapse border border-gray-300">

                <thead class="bg-gray-100">

                    <tr>
                        <th class="border border-gray-300 px-4 py-3 text-left">ID</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Name</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Description</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Duration</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Fee</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Difficulty</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Status</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Actions</th>
                    </tr>

                </thead>

                <tbody id="course-table-body" class="bg-white">

                    {{-- Courses will be loaded using Fetch API --}}

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div id="course-pagination"
             class="flex items-center justify-center gap-4 mt-6">

            <button
                type="button"
                id="previous-page"
                disabled
                class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                Previous
            </button>

            <span id="page-info" class="font-medium">
                Page 1
            </span>

            <button
                type="button"
                id="next-page"
                disabled
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                Next
            </button>

        </div>

    </div>

    <script>

        // Get HTML elements
        const searchInput = document.getElementById('course-search');
        const tableBody = document.getElementById('course-table-body');
        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        let searchTimeout;
        let currentPage = 1;
        let lastPage = 1;

        // Prevent HTML injection
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        // Load courses using Fetch API
        function loadCourses(page = 1) {

            currentPage = page;

            const search = searchInput.value;

            fetch(`{{ route('courses.search') }}?search=${encodeURIComponent(search)}&page=${page}`)

                .then(response => {

                    if (!response.ok) {
                        throw new Error('Failed to load courses');
                    }

                    return response.json();

                })

                .then(data => {

                    // Clear existing table rows
                    tableBody.innerHTML = '';

                    // Check if courses exist
                    if (data.courses.length === 0) {

                        tableBody.innerHTML = `
                            <tr>
                                <td colspan="8" class="border border-gray-300 px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        `;

                    } else {

                        // Display each course
                        data.courses.forEach(course => {

                            const row = `
                                <tr class="hover:bg-gray-50">

                                    <td class="border border-gray-300 px-4 py-3">
                                        ${escapeHtml(course.id)}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3">
                                        ${escapeHtml(course.name)}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3">
                                        ${escapeHtml(course.description)}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3">
                                        ${escapeHtml(course.duration)}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3">
                                        ${escapeHtml(course.fee)}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3">
                                        ${escapeHtml(course.difficulty)}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3">
                                        ${course.is_active ? 'Active' : 'Inactive'}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-3 whitespace-nowrap">

                                        <a
                                            href="/courses/${course.id}"
                                            class="text-blue-600 hover:underline mr-2"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="/courses/${course.id}/edit"
                                            class="text-green-600 hover:underline mr-2"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="/courses/${course.id}"
                                            method="POST"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-red-600 hover:underline cursor-pointer"
                                                onclick="return confirm('Are you sure you want to delete this course?')"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>
                            `;

                            tableBody.innerHTML += row;

                        });

                    }

                    // Update pagination
                    currentPage = data.current_page;
                    lastPage = data.last_page;

                    pageInfo.textContent =
                        `Page ${currentPage} of ${lastPage}`;

                    previousButton.disabled = currentPage <= 1;

                    nextButton.disabled = currentPage >= lastPage;

                })

                .catch(error => {

                    console.error(error);

                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="8" class="border border-gray-300 px-4 py-6 text-center text-red-600">
                                Error loading courses.
                            </td>
                        </tr>
                    `;

                });

        }

        // Search courses with debounce
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function() {

                loadCourses(1);

            }, 500);

        });

        // Previous page button
        previousButton.addEventListener('click', function() {

            if (currentPage > 1) {

                loadCourses(currentPage - 1);

            }

        });

        // Next page button
        nextButton.addEventListener('click', function() {

            if (currentPage < lastPage) {

                loadCourses(currentPage + 1);

            }

        });

        // Load courses when page opens
        loadCourses();

    </script>

</x-layouts.app>
