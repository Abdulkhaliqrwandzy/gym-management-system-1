@extends('layouts.app')

@section('title', 'Edit Plan')
@section('page-title', 'Edit Subscription Plan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.plans.index') }}" class="text-indigo-600 hover:text-indigo-800 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Plans
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="flex items-center mb-6 pb-6 border-b border-gray-100 dark:border-gray-700">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-tags text-white text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $plan->name }}</h3>
                <p class="text-gray-500 dark:text-gray-400">{{ number_format($plan->price, 2) }} IQD / {{ $plan->duration_days }} days</p>
            </div>
        </div>

        <form action="{{ route('admin.plans.update', $plan) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                  <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Plan Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $plan->name) }}" required
                      class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Description (Optional)</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description', $plan->description) }}</textarea>
                @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                      <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Price (IQD)</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $plan->price) }}" min="0" step="0.01" required
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('price') border-red-500 @enderror">
                    @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                      <label for="duration_days" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Duration (days)</label>
                    <input type="number" name="duration_days" id="duration_days" value="{{ old('duration_days', $plan->duration_days) }}" min="1" required
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('duration_days') border-red-500 @enderror">
                    @error('duration_days')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="features" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Features (one per line)</label>
                <textarea name="features" id="features" rows="5"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('features') border-red-500 @enderror">{{ old('features', is_array($plan->features) ? implode("\n", $plan->features) : '') }}</textarea>
                @error('features')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ $plan->is_active ? 'checked' : '' }}
                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:border-gray-700 rounded">
                <label for="is_active" class="ml-2 block text-sm text-gray-700 dark:text-gray-200">Plan is Active</label>
            </div>

            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ route('admin.plans.index') }}"
                   class="px-6 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                    <i class="fas fa-save mr-2"></i>Update Plan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
