@if (session('success'))
    <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="alert">
        {{ session('success') }}
    </div>
@endif