<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    trainer: Object,
    courses: Array,
});

const formatTime = (time) => {
    if (!time) return '';
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const getDayAbbrev = (day) => {
    const days = { monday: 'Mon', tuesday: 'Tue', wednesday: 'Wed', thursday: 'Thu', friday: 'Fri', saturday: 'Sat', sunday: 'Sun' };
    return days[day] || day;
};
</script>

<template>
    <Head title="My Courses" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">My Courses</h2>
                <Link :href="route('trainer.dashboard')" class="text-indigo-400 hover:text-indigo-300">
                    ← Back to Dashboard
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Courses Grid -->
                <div v-if="courses?.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="course in courses" :key="course.id" class="bg-slate-800 rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                        <!-- Course Header -->
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-4 text-white">
                            <h3 class="text-lg font-bold">{{ course.name }}</h3>
                            <p class="text-sm opacity-80 capitalize">{{ course.difficulty_level }} Level</p>
                        </div>

                        <!-- Course Details -->
                        <div class="p-4 space-y-3">
                            <p class="text-slate-400 text-sm line-clamp-2">{{ course.description || 'No description available' }}</p>

                            <!-- Stats -->
                            <div class="flex justify-between items-center pt-2 border-t border-slate-700">
                                <div class="text-center">
                                    <div class="text-xl font-bold text-indigo-400">{{ course.enrollments_count || 0 }}</div>
                                    <div class="text-xs text-slate-400">Students</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-xl font-bold text-slate-300">{{ course.max_members }}</div>
                                    <div class="text-xs text-slate-400">Max Capacity</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-xl font-bold text-green-400">{{ course.duration || 60 }}</div>
                                    <div class="text-xs text-slate-400">Minutes</div>
                                </div>
                            </div>

                            <!-- Schedule -->
                            <div v-if="course.schedules?.length" class="pt-3 border-t border-slate-700">
                                <div class="text-xs font-medium text-slate-400 mb-2">Schedule</div>
                                <div class="flex flex-wrap gap-1">
                                    <span v-for="schedule in course.schedules" :key="schedule.id"
                                          class="inline-flex items-center px-2 py-1 bg-slate-700 rounded-xl text-xs text-slate-300">
                                        <span class="font-medium">{{ getDayAbbrev(schedule.day_of_week) }}</span>
                                        <span class="mx-1 text-slate-500">|</span>
                                        <span>{{ formatTime(schedule.start_time) }}</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="pt-3 flex gap-2">
                                <Link :href="route('trainer.students', { course_id: course.id })"
                                      class="flex-1 text-center px-3 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 text-sm font-medium">
                                    View Students
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="bg-slate-800 rounded-2xl shadow-sm p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-white">No courses assigned</h3>
                    <p class="mt-1 text-slate-400">You don't have any courses assigned yet.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
