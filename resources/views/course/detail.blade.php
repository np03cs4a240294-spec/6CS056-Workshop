<x-layouts.app title="Course Details">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
            <p class="mt-1 text-sm text-gray-500">Course details</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back
            </a>
            <a href="{{ route('courses.edit', $course) }}"
               class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit Course
            </a>
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Owner</p>
                <p class="text-base font-medium text-gray-900">{{ $course->user->name }}</p>
            </div>
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Duration</p>
                <p class="text-base font-medium text-gray-900">{{ $course->duration }} weeks</p>
            </div>
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Fee</p>
                <p class="text-base font-medium text-gray-900">Rs. {{ number_format($course->fee, 2) }}</p>
            </div>
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="text-base font-medium text-gray-900">{{ $course->difficulty }}</p>
            </div>
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Active</p>
                @if($course->is_active)
                    <span class="mt-1 inline-block rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Yes</span>
                @else
                    <span class="mt-1 inline-block rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">No</span>
                @endif
            </div>
            <div class="rounded-lg border border-gray-100 p-4 md:col-span-2">
                <p class="text-sm text-gray-500">Description</p>
                <p class="text-base text-gray-900">{{ $course->description ?? 'No description' }}</p>
            </div>
        </div>
    </div>
</x-layouts.app>