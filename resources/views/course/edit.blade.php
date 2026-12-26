<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-gray-900">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-500">Update the details of this course.</p>

            <form action="{{ route('courses.update', $course) }}" method="POST" class="mt-6">
                @csrf
                @method('PUT')

                @include('course._form')

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Update Course</button>
                    <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>