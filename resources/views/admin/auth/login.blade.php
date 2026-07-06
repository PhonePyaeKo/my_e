@extends('layouts.auth')
@section('content')
    <div class="text-center">
        <img class="mx-auto w-auto h-14" src="{{ $settings['site_logo'] ?? asset('/default_image.png') }}"
            alt="{{ $settings['site_name'] ?? 'Logo' }}">
        <div class="mt-4 text-2xl font-bold tracking-tight text-gray-900">
            Admin login
        </div>
        <div class="mt-1 text-sm text-gray-600">
            Sign in to access the dashboard.
        </div>
    </div>

    <div class="px-6 py-8 mt-8 bg-white ring-1 shadow-sm ring-gray-900/5 sm:rounded-xl sm:px-8">
        @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-50 rounded-md">
                <ul role="list" class="pl-5 space-y-1 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-900">Email</label>
                <div class="mt-2">
                    <input type="email" name="email" id="email" autocomplete="email" value="{{ old('email') }}"
                        required
                        class="block w-full rounded-md bg-white border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[var(--default-background)]">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-900">Password</label>
                <div class="mt-2">
                    <input type="password" name="password" id="password" autocomplete="current-password" required
                        class="block w-full rounded-md bg-white border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-[var(--default-background)]">
                </div>
            </div>

            <div class="flex justify-between items-center">
                <label class="flex gap-2 items-center text-sm text-gray-700">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-[var(--default-background)] focus:ring-[var(--default-background)]">
                    Remember me
                </label>
            </div>

            <button type="submit"
                class="px-4 py-2 w-full text-sm font-semibold text-white rounded-md shadow-sm custom-bg hover:opacity-90">
                Sign in
            </button>
        </form>
    </div>
@endsection
