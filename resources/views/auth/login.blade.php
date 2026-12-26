<x-layouts.app title="Login">
    <div class="mx-auto mt-8 w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900">Log in</h1>
        <p class="mt-1 text-sm text-gray-500">Enter your email and password to continue.</p>

        <form action="{{ route('login') }}" method="POST" class="mt-6">
            @csrf

            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />

            <button type="submit"
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Log in
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Create an account</a>
        </p>
    </div>
</x-layouts.app>