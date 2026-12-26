<x-layouts.app title="Student Details">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
            <p class="mt-1 text-sm text-gray-500">Student details</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back
            </a>
            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit Student
            </a>
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-base font-medium text-gray-900">{{ $student->email }}</p>
            </div>
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Phone</p>
                <p class="text-base font-medium text-gray-900">{{ $student->phone }}</p>
            </div>
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? '—' }}</p>
            </div>
            <div class="rounded-lg border border-gray-100 p-4">
                <p class="text-sm text-gray-500">Age</p>
                <p class="text-base font-medium text-gray-900">{{ $student->age ?? '—' }}</p>
            </div>
            <div class="rounded-lg border border-gray-100 p-4 md:col-span-2">
                <p class="text-sm text-gray-500">Address</p>
                <p class="text-base text-gray-900">{{ $student->address ?? 'No address' }}</p>
            </div>
        </div>
    </div>
</x-layouts.app>