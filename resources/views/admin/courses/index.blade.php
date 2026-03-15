@extends('layouts.app')

@section('title', __('messages.nav.courses'))
@section('page-title', __('messages.nav.courses'))

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-gray-600 dark:text-gray-300">{{ __('messages.nav.courses') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <!-- Export Button -->
            <a href="{{ route('admin.courses.export') }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition shadow-lg">
                <i class="fas fa-file-word mr-2"></i>
                {{ __('messages.export_word') }}
            </a>
            <!-- Import Button -->
            <button type="button" onclick="document.getElementById('importModal').classList.remove('hidden')"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-lg">
                <i class="fas fa-file-import mr-2"></i>
                {{ __('messages.import_word') }}
            </button>
            <a href="{{ route('admin.courses.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                <i class="fas fa-plus mr-2"></i>
                {{ __('messages.create') }}
            </a>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
        <form action="{{ route('admin.courses.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 flex-wrap">
            <div class="flex-1 min-w-[200px]">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="{{ __('messages.search') }}..."
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="relative">
                    <input type="number" name="min_price" value="{{ request('min_price') }}"
                           placeholder="{{ __('messages.min_price') }}"
                           min="0" step="0.01"
                           class="w-32 pl-8 pr-2 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <i class="fas fa-dollar-sign absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
                <span class="text-gray-500 dark:text-gray-400">-</span>
                <div class="relative">
                    <input type="number" name="max_price" value="{{ request('max_price') }}"
                           placeholder="{{ __('messages.max_price') }}"
                           min="0" step="0.01"
                           class="w-32 pl-8 pr-2 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <i class="fas fa-dollar-sign absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                {{ __('messages.filter') }}
            </button>
            @if(request('search') || request('min_price') || request('max_price'))
            <a href="{{ route('admin.courses.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                {{ __('messages.clear') }}
            </a>
            @endif
        </form>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
    @endif

    <!-- Import Modal -->
    <div id="importModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border border-gray-200 dark:border-gray-700 w-96 shadow-lg rounded-xl bg-white dark:bg-gray-800">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('messages.import_word') }}</h3>
                    <button onclick="document.getElementById('importModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.courses.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">{{ __('messages.import_word') }}</label>
                        <input type="file" name="file" accept=".doc,.htm,.html" required
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Supported formats: .doc (exported from this system)</p>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')"
                                class="px-4 py-2 bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                            <i class="fas fa-upload mr-2"></i>Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-md transition">
            <div class="h-3 {{ $course->is_active ? 'bg-gradient-to-r from-green-400 to-green-600' : 'bg-gray-300' }}"></div>
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $course->name }}</h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2
                            {{ $course->difficulty_level === 'beginner' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : '' }}
                            {{ $course->difficulty_level === 'intermediate' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200' : '' }}
                            {{ $course->difficulty_level === 'advanced' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200' : '' }}">
                            {{ ucfirst($course->difficulty_level) }}
                        </span>
                    </div>
                    <span class="text-2xl font-bold text-indigo-600">{{ number_format($course->price, 0) }} IQD</span>
                </div>

                @if($course->description)
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-2">{{ $course->description }}</p>
                @endif

                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                    <div class="flex items-center">
                        <i class="fas fa-user-tie w-5 text-indigo-500"></i>
                        <span class="ml-2">{{ $course->trainer->name ?? 'No trainer' }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock w-5 text-indigo-500"></i>
                        <span class="ml-2">{{ $course->duration_minutes }} minutes</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-users w-5 text-indigo-500"></i>
                        <span class="ml-2">Capacity: {{ $course->capacity }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-6 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $course->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.courses.edit', $course) }}"
                           class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium border border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:border-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-200 dark:hover:bg-indigo-900/30 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-gray-900" title="{{ __('messages.edit') }}">
                            <i class="fas fa-edit"></i>
                            <span class="text-sm font-medium">{{ __('messages.edit') }}</span>
                        </a>
                        <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this course?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 dark:border-red-800 dark:bg-red-900/20 dark:text-red-200 dark:hover:bg-red-900/30 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-gray-900" title="{{ __('messages.delete') }}">
                                <i class="fas fa-trash"></i>
                                <span class="text-sm font-medium">{{ __('messages.delete') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
            <i class="fas fa-dumbbell text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">No courses found</p>
            <a href="{{ route('admin.courses.create') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800">
                Add your first course
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($courses->hasPages())
    <div class="flex justify-center">
        {{ $courses->links() }}
    </div>
    @endif
</div>
@endsection
