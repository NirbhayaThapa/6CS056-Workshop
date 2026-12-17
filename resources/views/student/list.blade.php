
<x-layouts.app title="Students">

    <div class="max-w-7xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-6">Students</h1>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        <!-- Search and Create Student -->
        <div class="flex flex-col sm:flex-row justify-between gap-4 mb-6">

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full sm:w-80 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

            <a
                href="{{ route('students.create') }}"
                class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center"
            >
                Create Student
            </a>

        </div>

        <!-- Student Table -->
        <div class="overflow-x-auto">

            <table class="w-full border-collapse border border-gray-300">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-4 py-3 text-left">ID</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Name</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Email</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Phone</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Address</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Date of Birth</th>
                        <th class="border border-gray-300 px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="bg-white">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div id="student-pagination"
             class="flex items-center justify-center gap-4 mt-6">

            <button
                type="button"
                id="student-previous"
                disabled
                class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                Previous
            </button>

            <span id="student-page" class="font-medium">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                disabled
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                Next
            </button>

        </div>

    </div>

    <!-- Fetch API JavaScript -->
    <script>

        const searchInput = document.getElementById('student-search');
        const tableBody = document.getElementById('student-table-body');
        const previousButton = document.getElementById('student-previous');
        const nextButton = document.getElementById('student-next');
        const pageDisplay = document.getElementById('student-page');

        let currentPage = 1;
        let lastPage = 1;
        let searchTimeout;

        // Load students using Fetch API
        function loadStudents(page = 1) {

            const search = searchInput.value;

            fetch(`{{ route('students.data') }}?search=${encodeURIComponent(search)}&page=${page}`)
                .then(response => {

                    if (!response.ok) {
                        throw new Error('Failed to load students');
                    }

                    return response.json();

                })
                .then(data => {

                    // Clear existing table rows
                    tableBody.innerHTML = '';

                    // Update pagination information
                    currentPage = data.current_page;
                    lastPage = data.last_page;

                    pageDisplay.textContent = `Page ${currentPage} of ${lastPage}`;

                    previousButton.disabled = currentPage <= 1;
                    nextButton.disabled = currentPage >= lastPage;

                    // Check whether students exist
                    if (data.students.length === 0) {

                        const row = document.createElement('tr');
                        const cell = document.createElement('td');

                        cell.colSpan = 7;
                        cell.textContent = 'No students found.';

                        cell.className = 'border border-gray-300 px-4 py-6 text-center text-gray-500';

                        row.appendChild(cell);
                        tableBody.appendChild(row);

                        return;
                    }

                    // Display each student
                    data.students.forEach(student => {

                        const row = document.createElement('tr');

                        row.className = 'hover:bg-gray-50';

                        // Student details
                        const values = [
                            student.id,
                            student.name,
                            student.email,
                            student.phone,
                            student.address,
                            student.date_of_birth
                                ? student.date_of_birth.split('T')[0]
                                : ''
                        ];

                        values.forEach(value => {

                            const cell = document.createElement('td');

                            cell.textContent = value ?? '';

                            cell.className = 'border border-gray-300 px-4 py-3';

                            row.appendChild(cell);

                        });

                        // Actions column
                        const actionCell = document.createElement('td');

                        actionCell.className = 'border border-gray-300 px-4 py-3 whitespace-nowrap';

                        // View link
                        const viewLink = document.createElement('a');

                        viewLink.href = `{{ url('/students') }}/${student.id}`;
                        viewLink.textContent = 'View';
                        viewLink.className = 'text-blue-600 hover:underline mr-3';

                        actionCell.appendChild(viewLink);

                        // Edit link
                        const editLink = document.createElement('a');

                        editLink.href = `{{ url('/students') }}/${student.id}/edit`;
                        editLink.textContent = 'Edit';
                        editLink.className = 'text-green-600 hover:underline mr-3';

                        actionCell.appendChild(editLink);

                        // Delete form
                        const deleteForm = document.createElement('form');

                        deleteForm.method = 'POST';
                        deleteForm.action = `{{ url('/students') }}/${student.id}`;
                        deleteForm.className = 'inline';

                        // CSRF token
                        const csrfInput = document.createElement('input');

                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = '{{ csrf_token() }}';

                        deleteForm.appendChild(csrfInput);

                        // Laravel DELETE method
                        const methodInput = document.createElement('input');

                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'DELETE';

                        deleteForm.appendChild(methodInput);

                        // Delete button
                        const deleteButton = document.createElement('button');

                        deleteButton.type = 'submit';
                        deleteButton.textContent = 'Delete';

                        deleteButton.className = 'text-red-600 hover:underline cursor-pointer';

                        deleteButton.addEventListener('click', function(event) {

                            if (!confirm('Are you sure you want to delete this student?')) {
                                event.preventDefault();
                            }

                        });

                        deleteForm.appendChild(deleteButton);

                        actionCell.appendChild(deleteForm);

                        row.appendChild(actionCell);

                        tableBody.appendChild(row);

                    });

                })
                .catch(error => {

                    console.error('Error:', error);

                    tableBody.innerHTML = '';

                    const row = document.createElement('tr');
                    const cell = document.createElement('td');

                    cell.colSpan = 7;
                    cell.textContent = 'Unable to load students. Please try again.';

                    cell.className = 'border border-gray-300 px-4 py-6 text-center text-red-600';

                    row.appendChild(cell);
                    tableBody.appendChild(row);

                });

        }

        // Search students with debounce
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function() {

                loadStudents(1);

            }, 300);

        });

        // Previous page
        previousButton.addEventListener('click', function() {

            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }

        });

        // Next page
        nextButton.addEventListener('click', function() {

            if (currentPage < lastPage) {
                loadStudents(currentPage + 1);
            }

        });

        // Load students when page opens
        loadStudents();

    </script>

</x-layouts.app>
