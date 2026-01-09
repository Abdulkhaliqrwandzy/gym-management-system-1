@extends('layouts.app')

@section('title', 'Edit Membership')
@section('page-title', 'Edit Membership')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.memberships.index') }}" class="text-indigo-600 hover:text-indigo-800 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Memberships
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="flex items-center mb-6 pb-6 border-b border-gray-100 dark:border-gray-700">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xl font-semibold">
                {{ strtoupper(substr($membership->user->name ?? 'U', 0, 1)) }}
            </div>
            <div class="ml-4">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $membership->user->name ?? 'Unknown' }}</h3>
                <p class="text-gray-500 dark:text-gray-400">{{ $membership->subscriptionPlan->name ?? 'N/A' }}</p>
            </div>
        </div>

        <form action="{{ route('admin.memberships.update', $membership) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Status</label>
                <select name="status" id="status" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('status') border-red-500 @enderror">
                    <option value="pending" {{ old('status', $membership->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="active" {{ old('status', $membership->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ old('status', $membership->status) === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="cancelled" {{ old('status', $membership->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Start Date</label>
                    <input type="date" name="start_date" id="start_date"
                           value="{{ old('start_date', $membership->start_date?->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('start_date') border-red-500 @enderror">
                    @error('start_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                      <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">End Date</label>
                    <input type="date" name="end_date" id="end_date"
                           value="{{ old('end_date', $membership->end_date?->format('Y-m-d')) }}" required
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 @error('end_date') border-red-500 @enderror">
                    @error('end_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ route('admin.memberships.index') }}"
                   class="px-6 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                    <i class="fas fa-save mr-2"></i>Update Membership
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
