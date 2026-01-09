<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    trainer: Object,
    todaySchedule: Array,
    courses: Array,
    stats: Object,
});

const formatTime = (time) => {
    if (!time) return '';
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const formatDate = (date) => new Date(date).toLocaleDateString();
</script>

<template>
    <Head title="Trainer Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Trainer Dashboard</h2>
        </template>

        <!-- Welcome Banner -->
        <div class="mb-8 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 rounded-2xl p-8 relative overflow-hidden">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative">
                <h2 class="text-3xl font-bold text-white mb-2">Welcome back, {{ trainer?.name || 'Trainer' }}! 💪</h2>
                <p class="text-white/80">Here's your schedule for today</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <Link :href="route('trainer.courses')"
                  class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm hover:border-indigo-300 transition-all flex items-center gap-4">
                <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">My Courses</div>
                    <div class="text-sm text-gray-500">{{ stats?.totalCourses || 0 }} courses</div>
                </div>
            </Link>
            <Link :href="route('trainer.students')"
                  class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm hover:border-emerald-300 transition-all flex items-center gap-4">
                <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">My Students</div>
                    <div class="text-sm text-gray-500">{{ stats?.totalStudents || 0 }} enrolled</div>
                </div>
            </Link>
            <Link :href="route('trainer.schedule')"
                  class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm hover:border-purple-300 transition-all flex items-center gap-4">
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Schedule</div>
                    <div class="text-sm text-gray-500">{{ stats?.weeklyClasses || 0 }} weekly</div>
                </div>
            </Link>
            <Link :href="route('trainer.attendance')"
                  class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm hover:border-orange-300 transition-all flex items-center gap-4">
                <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Attendance</div>
                    <div class="text-sm text-gray-500">Mark today</div>
                </div>
            </Link>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                <div class="text-3xl font-bold text-gray-900">{{ stats?.totalCourses || 0 }}</div>
                <div class="text-sm text-gray-500 mt-1">My Courses</div>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                <div class="text-3xl font-bold text-indigo-600">{{ stats?.totalStudents || 0 }}</div>
                <div class="text-sm text-gray-500 mt-1">Total Students</div>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                <div class="text-3xl font-bold text-emerald-600">{{ stats?.todayClasses || 0 }}</div>
                <div class="text-sm text-gray-500 mt-1">Classes Today</div>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                <div class="text-3xl font-bold text-purple-600">{{ stats?.weeklyClasses || 0 }}</div>
                <div class="text-sm text-gray-500 mt-1">Classes This Week</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Today's Schedule -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Today's Schedule</h3>
                        <p class="text-sm text-gray-500">{{ new Date().toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' }) }}</p>
                    </div>
                    <Link :href="route('trainer.schedule')" class="text-indigo-600 hover:text-indigo-700 text-sm transition-colors">View All →</Link>
                </div>
                <div class="divide-y divide-gray-200">
                    <div v-for="schedule in todaySchedule" :key="schedule.id" class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="font-medium text-gray-900">{{ schedule.course?.name }}</div>
                                <div class="text-sm text-indigo-600 font-medium mt-1">
                                    {{ formatTime(schedule.start_time) }} - {{ formatTime(schedule.end_time) }}
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">{{ schedule.room || 'Main Hall' }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-if="!todaySchedule?.length" class="p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <p class="text-gray-500">No classes scheduled for today</p>
                    </div>
                </div>
            </div>

            <!-- My Courses -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">My Courses</h3>
                    <Link :href="route('trainer.courses')" class="text-indigo-600 hover:text-indigo-700 text-sm transition-colors">View All →</Link>
                </div>
                <div class="divide-y divide-gray-200">
                    <div v-for="course in courses?.slice(0, 5)" :key="course.id" class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <div class="font-medium text-gray-900">{{ course.name }}</div>
                                <div class="text-sm text-gray-500 capitalize">{{ course.difficulty_level }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900">{{ course.enrollments_count || 0 }}/{{ course.max_members }}</div>
                                <div class="text-xs text-gray-500">students</div>
                            </div>
                        </div>
                        <div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full transition-all"
                                     :style="{ width: `${Math.min(((course.enrollments_count || 0) / course.max_members) * 100, 100)}%` }"></div>
                            </div>
                        </div>
                    </div>
                    <div v-if="!courses?.length" class="p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <p class="text-gray-500">No courses assigned</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
