<x-layouts.app>
    <div class="toolbar">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    </div>

    <form class="search-box" role="search" onsubmit="event.preventDefault()">
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off">
    </form>

    <p id="student-meta" class="search-meta"></p>

    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                {{-- Students are loaded using Fetch API --}}
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="pagination">
        <button type="button" id="student-previous" class="btn btn-light" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn btn-light">Next</button>
    </div>

    <script>
    (function () {
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentMeta = document.querySelector('#student-meta');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
            });
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return data.students.map(function (student) {
                return `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td class="actions">
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(current, last) {
            previousButton.disabled = current === 1;
            nextButton.disabled = current === last;
            pageLabel.textContent = `Page ${current} of ${last}`;
        }

        async function loadStudents(page = 1) {
            const search = studentSearchInput.value.trim();

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams({ page: page });
            if (search !== '') {
                params.set('search', search);
            }

            studentMeta.textContent = 'Loading...';

            try {
                const response = await fetch(`/students/data?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
                studentMeta.textContent = '';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                studentMeta.textContent = '';
                studentTableBody.innerHTML = '<tr><td colspan="5">Could not load students. Please try again.</td></tr>';
                console.error(error);
            }
        }

        // First page loads with Fetch, not from Blade.
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Live search: wait 300 ms, then start again from page 1.
        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    })();
    </script>
</x-layouts.app>