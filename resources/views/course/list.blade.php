<x-layouts.app>
    <div class="toolbar">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </div>

    <form id="course-search-form" class="search-box" role="search">
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off">
    </form>

    <p id="course-meta" class="search-meta">
        {{ $courses->count() }} {{ Str::plural('course', $courses->count()) }}
    </p>

    <div class="card">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Owner</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->user->name }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>Rs. {{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            @if($course->is_active)
                                <span class="badge badge-yes">Yes</span>
                            @else
                                <span class="badge badge-no">No</span>
                            @endif
                        </td>
                        <td class="actions">
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inlineform"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">No courses found.</td>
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
                ? '<span class="badge badge-yes">Yes</span>'
                : '<span class="badge badge-no">No</span>';

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.user?.name)}</td>
                    <td>${escapeHtml(course.duration)}</td>
                    <td>Rs. ${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${active}</td>
                    <td class="actions">
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inlineform"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrf)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger">Delete</button>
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
            results.innerHTML = '<tr><td colspan="8">Loading...</td></tr>';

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
                    ? '<tr><td colspan="8">No courses found.</td></tr>'
                    : courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                meta.textContent = '';
                results.innerHTML = '<tr><td colspan="8">Could not load courses. Please try again.</td></tr>';
                console.error(error);
            }
        }

        // Live search: wait 300 ms after the user stops typing.
        input.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const term = input.value.trim();
            debounceTimer = setTimeout(() => searchCourses(term), 300);
        });

        // Search button and Enter key: search immediately.
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            clearTimeout(debounceTimer);
            searchCourses(input.value.trim());
        });
    })();
    </script>
</x-layouts.app>