
<x-layouts.app title="Students">

    <h1>Students</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <!-- Search Input -->
    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
    >

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <br><br>

    <!-- Student Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <br>

    <!-- Pagination -->
    <div id="student-pagination">

        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>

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

                    pageDisplay.textContent = `Page ${currentPage}`;

                    previousButton.disabled = currentPage <= 1;
                    nextButton.disabled = currentPage >= lastPage;

                    // Check whether students exist
                    if (data.students.length === 0) {

                        const row = document.createElement('tr');
                        const cell = document.createElement('td');

                        cell.colSpan = 7;
                        cell.textContent = 'No students found.';

                        row.appendChild(cell);
                        tableBody.appendChild(row);

                        return;
                    }

                    // Display each student
                    data.students.forEach(student => {

                        const row = document.createElement('tr');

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

                            row.appendChild(cell);

                        });

                        // Actions column
                        const actionCell = document.createElement('td');

                        // Edit link
                        const editLink = document.createElement('a');

                        editLink.href = `{{ url('/students') }}/${student.id}/edit`;
                        editLink.textContent = 'Edit';

                        actionCell.appendChild(editLink);

                        // Space between Edit and Delete
                        actionCell.appendChild(
                            document.createTextNode(' | ')
                        );

                        // Delete form
                        const deleteForm = document.createElement('form');

                        deleteForm.method = 'POST';
                        deleteForm.action = `{{ url('/students') }}/${student.id}`;
                        deleteForm.style.display = 'inline';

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
