@extends('layouts.admin')
@section('content')
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-xs ring-1 ring-gray-900/5 sm:rounded-xl my-4 md:my-8">
            <div class="px-4 py-6 sm:p-8">
                <div class="sm:flex sm:items-center">
                    <div class="sm:flex-auto">
                        <div class="text-base font-semibold text-gray-900">{{ __('labels.permission.title') }}</div>
                        <p class="mt-2 text-sm text-gray-700">{{ __('labels.permission.description') }}</p>
                    </div>
                </div>
                
                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($permissions as $group => $permissionGroup)
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-gray-900 truncate">
                                        {{ \Illuminate\Support\Str::headline($group) }}
                                    </div>
                                    <div class="mt-0.5 text-xs text-gray-500">
                                        {{ $permissionGroup->count() }} {{ $permissionGroup->count() === 1 ? 'permission' : 'permissions' }}
                                    </div>
                                </div>
                                <div class="shrink-0 rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">
                                    {{ $permissionGroup->count() }}
                                </div>
                            </div>

                            <div class="mt-4 space-y-2">
                                @foreach ($permissionGroup as $row)
                                    <div class="flex items-start gap-3 rounded-md border border-gray-100 bg-gray-50 px-3 py-2">
                                        <svg class="mt-0.5 size-4 shrink-0 text-[var(--default-background)]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.07 7.12a1 1 0 0 1-1.42.003L3.29 8.92a1 1 0 1 1 1.42-1.405l3.2 3.23 6.36-6.41a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd" />
                                        </svg>
                                        <div class="min-w-0">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $row->display_name ?: $row->name }}
                                            </div>
                                            <div class="mt-0.5 text-xs text-gray-500 font-mono break-all">
                                                {{ $row->name }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection