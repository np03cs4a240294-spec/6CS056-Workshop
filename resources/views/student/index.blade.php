<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Search and browse all students.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Create Student
        </a>
    </div>

    <form role="search" class="mt-6" onsubmit="event.preventDefault()">
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off"
               class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </form>

    <p id="student-meta" class="mt-3 mb-3 text-sm text-gray-500"></p>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">ID</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Name</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Email</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Phone</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                {{-- Students are loaded using Fetch API --}}
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-between gap-3">
        <button type="button" id="student-previous"
                class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
                disabled>
            Previous
        </button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next"
                class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>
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
                return '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
            }

            return data.students.map(function (student) {
                return `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-700">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 text-gray-900 font-medium">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-gray-700">${escapeHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="/students/${student.id}" class="mr-3 text-blue-600 hover:underline">View</a>
                            <a href="/students/${student.id}/edit" class="mr-3 text-blue-600 hover:underline">Edit</a>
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
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Could not load students. Please try again.</td></tr>';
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