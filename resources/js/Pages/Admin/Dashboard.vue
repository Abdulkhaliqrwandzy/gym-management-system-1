<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recentMembers: Array,
    recentPayments: Array,
    expiringMemberships: Array,
});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(amount || 0);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Overview</h1>
        </template>

        <!-- Welcome Banner -->
        <div class="mb-8 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 rounded-2xl p-6 sm:p-8 relative overflow-hidden">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative">
                <h2 class="text-2xl sm:text-3xl font-bold text-white mb-2">Welcome back, Admin! 👋</h2>
                <p class="text-white/80 text-sm sm:text-base">Here's what's happening with your gym today.</p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
            <!-- Total Members -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm hover:border-indigo-300 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-100 px-2 py-1 rounded-full">
                        {{ stats?.activeMembers || 0 }} active
                    </span>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-1">{{ stats?.totalMembers || 0 }}</h3>
                <p class="text-gray-500 text-sm">Total Members</p>
            </div>

            <!-- Active Trainers -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm hover:border-purple-300 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-1">{{ stats?.activeTrainers || 0 }}</h3>
                <p class="text-gray-500 text-sm">Active Trainers</p>
            </div>

            <!-- Active Courses -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm hover:border-cyan-300 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-1">{{ stats?.activeCourses || 0 }}</h3>
                <p class="text-gray-500 text-sm">Active Courses</p>
            </div>

            <!-- Monthly Revenue -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm hover:border-emerald-300 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-1">{{ formatCurrency(stats?.monthlyRevenue) }}</h3>
                <p class="text-gray-500 text-sm">Monthly Revenue</p>
            </div>
        </div>

        <!-- Secondary Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-white">{{ stats?.activeMemberships || 0 }}</h3>
                        <p class="text-blue-100 text-sm">Active Memberships</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-2xl p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-white">{{ stats?.todayAttendance || 0 }}</h3>
                        <p class="text-emerald-100 text-sm">Today's Check-ins</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-white">{{ stats?.pendingPayments || 0 }}</h3>
                        <p class="text-amber-100 text-sm">Pending Payments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Members -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Members</h3>
                    <Link :href="route('admin.users.index')" class="text-sm text-indigo-600 hover:text-indigo-700 transition-colors">
                        View All →
                    </Link>
                </div>
                <div class="divide-y divide-gray-200">
                    <div v-for="member in recentMembers" :key="member.id" class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                {{ member.name?.charAt(0)?.toUpperCase() }}
                            </div>
                            <div>
                                <p class="text-gray-900 font-medium">{{ member.name }}</p>
                                <p class="text-gray-500 text-sm">{{ member.email }}</p>
                            </div>
                        </div>
                        <span class="text-gray-500 text-sm">{{ formatDate(member.created_at) }}</span>
                    </div>
                    <div v-if="!recentMembers?.length" class="p-8 text-center text-gray-500">
                        No recent members
                    </div>
                </div>
            </div>

            <!-- Expiring Memberships -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Expiring Soon</h3>
                    <Link :href="route('admin.memberships.index')" class="text-sm text-indigo-600 hover:text-indigo-700 transition-colors">
                        View All →
                    </Link>
                </div>
                <div class="divide-y divide-gray-200">
                    <div v-for="membership in expiringMemberships" :key="membership.id" class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-orange-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                {{ membership.user?.name?.charAt(0)?.toUpperCase() }}
                            </div>
                            <div>
                                <p class="text-gray-900 font-medium">{{ membership.user?.name }}</p>
                                <p class="text-gray-500 text-sm">{{ membership.subscription_plan?.name }}</p>
                            </div>
                        </div>
                        <span class="text-red-600 text-sm font-medium">{{ formatDate(membership.end_date) }}</span>
                    </div>
                    <div v-if="!expiringMemberships?.length" class="p-8 text-center text-gray-500">
                        No memberships expiring soon
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
