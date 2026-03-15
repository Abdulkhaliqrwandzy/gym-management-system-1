@extends('layouts.app')

@section('title', __('messages.dashboard'))
@section('header', __('messages.dashboard'))

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">{{ __('messages.welcome') }}, {{ auth()->user()->name }}! 👋</h2>
                <p class="text-primary-100 mt-1">Here's what's happening at your gym today.</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-dumbbell text-6xl text-white/20"></i>
            </div>
        </div>
    </div>

    @if(auth()->user()->hasRole('admin'))
    <!-- Admin Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('messages.total_members') }}</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['totalMembers'] ?? 0 }}</p>
                    <p class="text-sm text-green-500 mt-2"><i class="fas fa-arrow-up mr-1"></i>{{ $stats['activeMembers'] ?? 0 }} {{ __('messages.active') }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('messages.active_trainers') }}</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['activeTrainers'] ?? 0 }}</p>
                    <p class="text-sm text-gray-400 mt-2">Professional staff</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-user-tie text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('messages.active_courses') }}</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['activeCourses'] ?? 0 }}</p>
                    <p class="text-sm text-gray-400 mt-2">Running programs</p>
                </div>
                <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('messages.monthly_revenue') }}</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['monthlyRevenue'] ?? 0, 2) }} IQD</p>
                    <p class="text-sm text-green-500 mt-2"><i class="fas fa-arrow-up mr-1"></i>This month</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('messages.active_memberships') }}</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['activeMemberships'] ?? 0 }}</p>
                </div>
                <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-id-card text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('messages.today_attendance') }}</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['todayAttendance'] ?? 0 }}</p>
                </div>
                <div class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-clipboard-check text-teal-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('messages.pending_payments') }}</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['pendingPayments'] ?? 0 }}</p>
                </div>
                <div class="w-14 h-14 bg-yellow-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Members -->
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-800">{{ __('messages.recent_members') }}</h3>
                <a href="{{ route('admin.users.index') }}" class="text-primary-600 text-sm hover:underline">{{ __('messages.all') }}</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentMembers ?? [] as $member)
                <div class="px-6 py-4 flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-semibold text-sm">{{ substr($member->name, 0, 1) }}</span>
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="font-medium text-gray-800">{{ $member->name }}</p>
                        <p class="text-sm text-gray-500">{{ $member->email }}</p>
                    </div>
                    <span class="text-xs text-gray-400">{{ $member->created_at->diffForHumans() }}</span>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-users text-4xl text-gray-300 mb-3"></i>
                    <p>{{ __('messages.messages.no_data') }}</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Expiring Memberships -->
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-800">{{ __('messages.expiring_memberships') }}</h3>
                <a href="{{ route('admin.memberships.index') }}" class="text-primary-600 text-sm hover:underline">{{ __('messages.all') }}</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($expiringMemberships ?? [] as $membership)
                <div class="px-6 py-4 flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                        <span class="text-white font-semibold text-sm">{{ substr($membership->user->name ?? 'U', 0, 1) }}</span>
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="font-medium text-gray-800">{{ $membership->user->name ?? 'Unknown' }}</p>
                        <p class="text-sm text-gray-500">{{ $membership->subscriptionPlan->name ?? 'No Plan' }}</p>
                    </div>
                    <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-600 rounded-full">
                        {{ \Carbon\Carbon::parse($membership->end_date)->diffForHumans() }}
                    </span>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-calendar-check text-4xl text-gray-300 mb-3"></i>
                    <p>{{ __('messages.messages.no_data') }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    @if(auth()->user()->hasRole('member'))
    <!-- Member Dashboard -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Membership Status</p>
                    @if($membership ?? false)
                    <p class="text-xl font-bold text-green-600 mt-1">Active</p>
                    <p class="text-sm text-gray-400 mt-2">Expires {{ \Carbon\Carbon::parse($membership->end_date)->format('M d, Y') }}</p>
                    @else
                    <p class="text-xl font-bold text-red-600 mt-1">No Membership</p>
                    <a href="{{ route('member.membership') }}" class="text-sm text-primary-600 mt-2 hover:underline">Get a plan →</a>
                    @endif
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-id-card text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">My Enrollments</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $enrollmentCount ?? 0 }}</p>
                    <p class="text-sm text-gray-400 mt-2">Active courses</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">This Month</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $attendanceCount ?? 0 }}</p>
                    <p class="text-sm text-gray-400 mt-2">Gym visits</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- My Courses -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">My Enrolled Courses</h3>
            <a href="{{ route('member.courses') }}" class="text-primary-600 text-sm hover:underline">Browse courses</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($enrollments ?? [] as $enrollment)
            <div class="px-6 py-4 flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dumbbell text-white"></i>
                </div>
                <div class="ml-4 flex-1">
                    <p class="font-medium text-gray-800">{{ $enrollment->course->name ?? 'Course' }}</p>
                    <p class="text-sm text-gray-500">with {{ $enrollment->course->trainer->name ?? 'Trainer' }}</p>
                </div>
                <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-600 rounded-full">
                    {{ ucfirst($enrollment->status) }}
                </span>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-3"></i>
                <p>You haven't enrolled in any courses yet</p>
                <a href="{{ route('member.courses') }}" class="text-primary-600 hover:underline mt-2 inline-block">Browse available courses →</a>
            </div>
            @endforelse
        </div>
    </div>
    @endif
</div>
@endsection
