<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage your courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <form id="course-search-form" role="search" class="mt-6">
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off"
               class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </form>

    <p id="course-meta" class="mt-3 mb-3 text-sm text-gray-500">
        {{ $courses->count() }} {{ Str::plural('course', $courses->count()) }}
    </p>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">ID</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Name</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Owner</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Duration</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Fee</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Difficulty</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Active</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-700">{{ $course->id }}</td>
                        <td class="px-4 py-3 text-gray-900 font-medium">{{ $course->name }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $course->user->name }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $course->duration }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">Rs. {{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">
                            @if($course->is_active)
                                <span class="inline-block rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Yes</span>
                            @else
                                <span class="inline-block rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">No</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="{{ route('courses.show', $course) }}" class="mr-3 text-blue-600 hover:underline">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="mr-3 text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
    (function () {
        const form = document.querySelector('#course-search-form');
        const input = document.querySelector('#course-search');
        const results = document.querySelector('#course-results');
        const meta = document.querySelector('#course-meta');
        let debounceTimer = null;
        let controller = null;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
            });
        }

        function buildTableRow(course) {
            const csrf = document.querySelector('meta[name="csrftoken"]')?.getAttribute('content') ?? '';
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const active = course.is_active
                ? '<span class="inline-block rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Yes</span>'
                : '<span class="inline-block rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">No</span>';

            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 text-gray-900 font-medium">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(course.user?.name)}</td>
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(course.duration)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">Rs. ${fee}</td>
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${active}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/courses/${course.id}" class="mr-3 text-blue-600 hover:underline">View</a>
                        <a href="/courses/${course.id}/edit" class="mr-3 text-blue-600 hover:underline">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrf)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit"
                                    class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(term) {
            if (controller) {
                controller.abort();
            }
            controller = new AbortController();

            meta.textContent = 'Searching...';
            results.innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Loading...</td></tr>';

            try {
                const params = new URLSearchParams({ search: term });
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with ${response.status}`);
                }

                const courses = await response.json();

                meta.textContent = `${courses.length} ${courses.length === 1 ? 'course' : 'courses'} found`;
                results.innerHTML = courses.length === 0
                    ? '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>'
                    : courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                meta.textContent = '';
                results.innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-red-600">Could not load courses. Please try again.</td></tr>';
                console.error(error);
            }
        }

        // Live search: wait 300 ms after the user stops typing.
        input.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const term = input.value.trim();
            debounceTimer = setTimeout(() => searchCourses(term), 300);
        });

        // Enter key: search immediately.
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            clearTimeout(debounceTimer);
            searchCourses(input.value.trim());
        });
    })();
    </script>
</x-layouts.app>