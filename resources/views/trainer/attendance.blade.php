@extends('layouts.app')

@section('title', __('messages.nav.attendance'))
@section('page-title', __('messages.nav.attendance'))

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-teal-600 to-emerald-600 rounded-xl p-8 text-white">
        <h2 class="text-2xl font-bold mb-2">{{ __('messages.nav.attendance') }}</h2>
        <p class="text-teal-100">{{ __('messages.trainer.mark_review_attendance') }}</p>
    </div>

    @if(isset($trainer) && $trainer)
        <!-- Filters -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <form method="GET" action="{{ route('trainer.attendance') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">{{ __('messages.attendance.date') }}</label>
                    <input
                        type="date"
                        name="date"
                        value="{{ $filters['date'] ?? $selectedDate ?? now()->format('Y-m-d') }}"
                        class="w-full border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">{{ __('messages.trainer.course') }}</label>
                    <select
                        name="course_id"
                        class="w-full border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option value="">{{ __('messages.trainer.all_courses') }}</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ (string)($filters['course_id'] ?? '') === (string)$course->id ? 'selected' : '' }}>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-filter mr-2"></i>
                        {{ __('messages.apply') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 dark:bg-green-900/20 dark:border-green-900/40 dark:text-green-200 px-4 py-3 rounded-lg flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 dark:bg-red-900/20 dark:border-red-900/40 dark:text-red-200 px-4 py-3 rounded-lg flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Attendance Table -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    {{ __('messages.trainer.attendance_for_date', ['date' => \Carbon\Carbon::parse($filters['date'] ?? $selectedDate ?? now()->format('Y-m-d'))->format('M d, Y')]) }}
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.trainer.student') }}</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.trainer.course') }}</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.status') }}</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($enrollments as $enrollment)
                            @php
                                $record = $todayAttendance[$enrollment->user_id] ?? null;
                                $status = __('messages.attendance.not_marked');
                                $statusClass = 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-100';

                                if ($record) {
                                    if (is_null($record->check_out)) {
                                        $status = __('messages.attendance.present');
                                        $statusClass = 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200';
                                    } else {
                                        $status = __('messages.attendance.absent');
                                        $statusClass = 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200';
                                    }
                                }
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-full flex items-center justify-center text-white font-semibold">
                                            {{ strtoupper(substr($enrollment->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $enrollment->user->name ?? __('messages.unknown') }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $enrollment->user->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ $enrollment->course->name ?? __('messages.unknown_course') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('trainer.attendance.mark') }}">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $enrollment->user_id }}" />
                                            <input type="hidden" name="status" value="present" />
                                            <input type="hidden" name="date" value="{{ $filters['date'] ?? $selectedDate ?? now()->format('Y-m-d') }}" />
                                            <button type="submit" class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                                                {{ __('messages.attendance.present') }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('trainer.attendance.mark') }}">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $enrollment->user_id }}" />
                                            <input type="hidden" name="status" value="absent" />
                                            <input type="hidden" name="date" value="{{ $filters['date'] ?? $selectedDate ?? now()->format('Y-m-d') }}" />
                                            <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">
                                                {{ __('messages.attendance.absent') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                    <p>{{ __('messages.trainer.no_enrolled_students_filters') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-3xl text-yellow-600"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ __('messages.trainer.profile_not_found') }}</h3>
            <p class="text-gray-500 dark:text-gray-400">{{ __('messages.trainer.profile_contact_admin') }}</p>
        </div>
    @endif
</div>
@endsection
