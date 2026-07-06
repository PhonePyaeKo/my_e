@extends('layouts.auth')
@section('content')
    <div class="text-center">
        <img class="mx-auto h-14 w-auto"
            src="{{ $settings['site_logo'] ?? asset('/default_image.png') }}"
            alt="{{ $settings['site_name'] ?? 'Logo' }}">
        <div class="mt-4 text-2xl font-bold tracking-tight text-gray-900">
            Customer login
        </div>
        <div class="mt-1 text-sm text-gray-600">
            Sign in to your account.
        </div>
    </div>

    <div class="mt-8 bg-white px-6 py-8 shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl sm:px-8">
        @if (session('status'))
            <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul role="list" class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-900">
                    {{ __('labels.login.fields.email') }}
                </label>
                <div class="mt-2">
                    <input type="email" name="email" id="email" autocomplete="email" value="{{ old('email') }}" required
                        class="block w-full rounded-md bg-white border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[var(--default-background)]">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-900">
                    {{ __('labels.login.fields.password') }}
                </label>
                <div class="mt-2">
                    <input type="password" name="password" id="password" autocomplete="current-password" required
                        class="block w-full rounded-md bg-white border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[var(--default-background)]">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-[var(--default-background)] focus:ring-[var(--default-background)]">
                    Remember me
                </label>

                <a href="{{ route('password.request') }}" class="text-sm font-medium custom-color hover:opacity-80">
                    Forgot password?
                </a>
            </div>

            <button type="submit"
                class="w-full rounded-md custom-bg px-4 py-2 text-sm font-semibold text-white shadow-sm hover:opacity-90">
                Sign in
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            Don’t have an account?
            <a href="{{ route('register') }}" class="font-medium custom-color hover:opacity-80">Create one</a>
        </div>
    </div>
@endsection
