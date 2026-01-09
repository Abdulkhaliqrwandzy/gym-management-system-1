<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    membership: Object,
    enrollments: Array,
    recentAttendance: Array,
    upcomingClasses: Array,
});

const formatDate = (date) => new Date(date).toLocaleDateString();

const getDaysRemaining = (endDate) => {
    if (!endDate) return 0;
    const end = new Date(endDate);
    const today = new Date();
    return Math.max(0, Math.ceil((end - today) / (1000 * 60 * 60 * 24)));
};

const formatTime = (time) => {
    if (!time) return '';
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
    <Head title="Member Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Dashboard</h2>
        </template>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <Link :href="route('member.attendance')" class="bg-gradient-to-br from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white p-6 rounded-2xl text-center transition-all hover:scale-[1.02] shadow-lg shadow-emerald-500/20">
                <div class="w-14 h-14 bg-white/20 rounded-xl mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="font-semibold">Attendance</span>
            </Link>
            <Link :href="route('member.courses')" class="bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white p-6 rounded-2xl text-center transition-all hover:scale-[1.02] shadow-lg shadow-blue-500/20">
                <div class="w-14 h-14 bg-white/20 rounded-xl mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="font-semibold">Browse Courses</span>
            </Link>
            <Link :href="route('member.membership')" class="bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white p-6 rounded-2xl text-center transition-all hover:scale-[1.02] shadow-lg shadow-purple-500/20">
                <div class="w-14 h-14 bg-white/20 rounded-xl mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                </div>
                <span class="font-semibold">My Membership</span>
            </Link>
            <Link :href="route('member.courses')" class="bg-gradient-to-br from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white p-6 rounded-2xl text-center transition-all hover:scale-[1.02] shadow-lg shadow-orange-500/20">
                <div class="w-14 h-14 bg-white/20 rounded-xl mx-auto mb-3 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="font-semibold">My Courses</span>
            </Link>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Membership Status -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Membership Status</h3>
                </div>
                <div class="p-6" v-if="membership">
                    <div class="text-center mb-6">
                        <div class="w-24 h-24 mx-auto rounded-full flex items-center justify-center mb-3" :class="{
                            'bg-emerald-100': getDaysRemaining(membership.end_date) > 7,
                            'bg-amber-100': getDaysRemaining(membership.end_date) <= 7 && getDaysRemaining(membership.end_date) > 0,
                            'bg-red-100': getDaysRemaining(membership.end_date) <= 0,
                        }">
                            <span class="text-4xl font-bold" :class="{
                                'text-emerald-600': getDaysRemaining(membership.end_date) > 7,
                                'text-amber-600': getDaysRemaining(membership.end_date) <= 7 && getDaysRemaining(membership.end_date) > 0,
                                'text-red-600': getDaysRemaining(membership.end_date) <= 0,
                            }">{{ getDaysRemaining(membership.end_date) }}</span>
                        </div>
                        <div class="text-gray-500">days remaining</div>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-500">Plan</span>
                            <span class="text-gray-900 font-medium">{{ membership.subscription_plan?.name }}</span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-500">Status</span>
                            <span :class="membership.status === 'active' ? 'text-emerald-600' : 'text-red-600'" class="capitalize font-medium">
                                {{ membership.status }}
                            </span>
                        </div>
                        <div class="flex justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-500">Valid Until</span>
                            <span class="text-gray-900">{{ formatDate(membership.end_date) }}</span>
                        </div>
                    </div>
                    <Link v-if="getDaysRemaining(membership.end_date) <= 7" :href="route('admin.plans.index')" class="mt-4 block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl text-sm font-medium transition-colors">
                        Renew Membership
                    </Link>
                </div>
                <div class="p-6 text-center" v-else>
                    <div class="w-16 h-16 bg-gray-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <p class="text-gray-500 mb-4">You don't have an active membership</p>
                    <Link :href="route('admin.plans.index')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl text-sm font-medium transition-colors inline-block">
                        View Plans
                    </Link>
                </div>
            </div>

            <!-- My Courses -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">My Courses</h3>
                    <Link :href="route('member.courses')" class="text-indigo-600 hover:text-indigo-700 text-sm transition-colors">View All →</Link>
                </div>
                <div class="divide-y divide-gray-200">
                    <div v-for="enrollment in enrollments" :key="enrollment.id" class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <div class="font-medium text-gray-900">{{ enrollment.course?.name }}</div>
                                <div class="text-sm text-gray-500">{{ enrollment.course?.trainer?.name }}</div>
                            </div>
                            <span :class="{
                                'bg-emerald-100 text-emerald-700': enrollment.status === 'active',
                                'bg-blue-100 text-blue-700': enrollment.status === 'completed',
                            }" class="px-3 py-1 rounded-full text-xs font-medium">
                                {{ enrollment.status }}
                            </span>
                        </div>
                        <div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full transition-all" :style="{ width: `${enrollment.progress || 0}%` }"></div>
                            </div>
                            <div class="text-xs text-gray-500 mt-2">{{ enrollment.progress || 0 }}% complete</div>
                        </div>
                    </div>
                    <div v-if="!enrollments?.length" class="p-8 text-center text-gray-500">
                        No enrolled courses
                    </div>
                </div>
            </div>

            <!-- Recent Attendance -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                    <Link :href="route('member.attendance')" class="text-indigo-600 hover:text-indigo-700 text-sm transition-colors">View All →</Link>
                </div>
                <div class="divide-y divide-gray-200">
                    <div v-for="attendance in recentAttendance" :key="attendance.id" class="p-4 flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <div>
                            <div class="font-medium text-gray-900">{{ formatDate(attendance.date) }}</div>
                            <div class="text-sm text-gray-500">
                                {{ formatTime(attendance.check_in_time) }} - {{ attendance.check_out_time ? formatTime(attendance.check_out_time) : 'Still in' }}
                            </div>
                        </div>
                        <span :class="attendance.check_out_time ? 'text-gray-500' : 'text-emerald-600'" class="text-sm font-medium">
                            {{ attendance.check_out_time ? '✓ Done' : '● In Gym' }}
                        </span>
                    </div>
                    <div v-if="!recentAttendance?.length" class="p-8 text-center text-gray-500">
                        No recent activity
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Schedule -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mt-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Today's Schedule</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 p-6">
                <div v-for="schedule in upcomingClasses" :key="schedule.id" class="bg-gray-50 rounded-xl p-4 border border-gray-200 hover:border-indigo-300 transition-colors">
                    <div class="font-medium text-gray-900 mb-2">{{ schedule.course?.name }}</div>
                    <div class="flex items-center text-sm text-gray-500 mb-1">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ formatTime(schedule.start_time) }} - {{ formatTime(schedule.end_time) }}
                    </div>
                    <div class="flex items-center text-sm text-gray-500 mb-1">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                        {{ schedule.room || 'Main Hall' }}
                    </div>
                    <div class="flex items-center text-sm text-indigo-600">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ schedule.course?.trainer?.name }}
                    </div>
                </div>
                <div v-if="!upcomingClasses?.length" class="col-span-full text-center text-gray-500 py-8">
                    No classes scheduled for today
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
