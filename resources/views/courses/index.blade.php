<x-layouts.app title="Courses">

    <h1>Courses</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <!-- Search Input -->
    <input
        type="search"
        id="course-search"
        placeholder="Search courses..."
    >

    <a href="{{ route('courses.create') }}">
        Create Course
    </a>

    <br><br>

    <!-- Courses Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-table-body">
            {{-- Courses will be loaded using Fetch API --}}
        </tbody>
    </table>

    <br>

    <!-- Pagination -->
    <div id="course-pagination">

        <button id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info">
            Page 1
        </span>

        <button id="next-page" disabled>
            Next
        </button>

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
                                <td colspan="8">No courses found.</td>
                            </tr>
                        `;

                    } else {

                        // Display each course
                        data.courses.forEach(course => {

                            const row = `
                                <tr>
                                    <td>${escapeHtml(course.id)}</td>

                                    <td>${escapeHtml(course.name)}</td>

                                    <td>${escapeHtml(course.description)}</td>

                                    <td>${escapeHtml(course.duration)}</td>

                                    <td>${escapeHtml(course.fee)}</td>

                                    <td>${escapeHtml(course.difficulty)}</td>

                                    <td>
                                        ${course.is_active ? 'Active' : 'Inactive'}
                                    </td>

                                    <td>
                                        <a href="/courses/${course.id}">
                                            View
                                        </a>

                                        <a href="/courses/${course.id}/edit">
                                            Edit
                                        </a>

                                        <form
                                            action="/courses/${course.id}"
                                            method="POST"
                                            style="display:inline;"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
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
                            <td colspan="8">Error loading courses.</td>
                        </tr>
                    `;

                });

        }

        // Search courses with debounce
        searchInput.addEventListener('input', function() {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Wait 500ms before searching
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
