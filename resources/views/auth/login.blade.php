<x-layouts.app title="Log in">
    <h1>Log in</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" />

        <button type="submit" class="btn">Log in</button>
        <a href="{{ route('register') }}">Create an account</a>
    </form>
</x-layouts.app>