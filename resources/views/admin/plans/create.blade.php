@extends('layouts.app')

@section('title', 'Create Plan')
@section('page-title', 'Create Subscription Plan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.plans.index') }}" class="text-indigo-600 hover:text-indigo-800 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Plans
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form action="{{ route('admin.plans.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                  <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Plan Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       placeholder="e.g., Basic, Premium, VIP"
                      class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Description (Optional)</label>
                <textarea name="description" id="description" rows="3"
                          placeholder="Brief description of the plan..."
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                      <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Price (IQD)</label>
                    <input type="number" name="price" id="price" value="{{ old('price', 29) }}" min="0" step="0.01" required
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('price') border-red-500 @enderror">
                    @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                      <label for="duration_days" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Duration (days)</label>
                    <input type="number" name="duration_days" id="duration_days" value="{{ old('duration_days', 30) }}" min="1" required
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('duration_days') border-red-500 @enderror">
                    @error('duration_days')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="features" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Features (one per line)</label>
                <textarea name="features" id="features" rows="5"
                          placeholder="Full gym access&#10;Personal trainer session&#10;Free towel service"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('features') border-red-500 @enderror">{{ old('features') }}</textarea>
                @error('features')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ route('admin.plans.index') }}"
                   class="px-6 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                    <i class="fas fa-save mr-2"></i>Create Plan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
