<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    course: Object,
});

const difficultyColors = {
    beginner: 'bg-emerald-500/20 text-emerald-400',
    intermediate: 'bg-amber-500/20 text-amber-400',
    advanced: 'bg-red-500/20 text-red-400',
};
</script>

<template>
    <Head :title="`Course: ${course.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <Link :href="route('courses.index')" class="text-slate-400 hover:text-white mr-4">
                        ← Back
                    </Link>
                    <h2 class="font-semibold text-xl text-white leading-tight">
                        Course Details
                    </h2>
                </div>
                <Link :href="route('courses.edit', course.id)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Edit Course
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Course Info Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                            <div class="h-48 bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                                <img v-if="course.image" :src="`/storage/${course.image}`" class="h-full w-full object-cover" />
                                <span v-else class="text-6xl">🏋️</span>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-semibold text-white">{{ course.name }}</h3>
                                    <span :class="difficultyColors[course.difficulty_level]" class="px-2 py-1 rounded-full text-xs capitalize">
                                        {{ course.difficulty_level }}
                                    </span>
                                </div>

                                <span :class="course.is_active ? 'text-green-400' : 'text-red-400'" class="text-sm">
                                    {{ course.is_active ? '● Active' : '● Inactive' }}
                                </span>

                                <p class="mt-4 text-slate-400">{{ course.description }}</p>

                                <div class="mt-6 space-y-3 border-t border-slate-700 pt-6">
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Trainer</span>
                                        <span class="text-white">{{ course.trainer?.name || 'Not assigned' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Capacity</span>
                                        <span class="text-white">{{ course.current_members || 0 }}/{{ course.max_members }}</span>
                                    </div>
                                    <div class="flex justify-between" v-if="course.price_per_session">
                                        <span class="text-slate-400">Price/Session</span>
                                        <span class="text-white">{{ course.price_per_session }} IQD</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Schedule -->
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                            <div class="p-6 border-b border-slate-700 flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-white">Schedule</h3>
                                <Link :href="route('schedules.create')" class="text-indigo-400 hover:text-indigo-300 text-sm">
                                    + Add Schedule
                                </Link>
                            </div>
                            <div class="divide-y divide-slate-700">
                                <div v-for="schedule in course.schedules" :key="schedule.id" class="p-4 flex justify-between items-center">
                                    <div>
                                        <div class="font-medium text-white capitalize">{{ schedule.day_of_week }}</div>
                                        <div class="text-sm text-slate-400">{{ schedule.start_time }} - {{ schedule.end_time }}</div>
                                    </div>
                                    <span :class="schedule.is_active ? 'text-green-400' : 'text-red-400'" class="text-sm">
                                        {{ schedule.is_active ? '● Active' : '● Inactive' }}
                                    </span>
                                </div>
                                <div v-if="!course.schedules?.length" class="p-4 text-slate-400 text-center">
                                    No schedules set
                                </div>
                            </div>
                        </div>

                        <!-- Enrolled Members -->
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                            <div class="p-6 border-b border-slate-700">
                                <h3 class="text-lg font-semibold text-white">Enrolled Members ({{ course.enrollments?.length || 0 }})</h3>
                            </div>
                            <div class="divide-y divide-slate-700">
                                <div v-for="enrollment in course.enrollments" :key="enrollment.id" class="p-4 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-full bg-slate-600 flex items-center justify-center">
                                            <span class="text-slate-300">{{ enrollment.user?.name?.charAt(0).toUpperCase() }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-white">{{ enrollment.user?.name }}</div>
                                            <div class="text-sm text-slate-400">
                                                Enrolled: {{ new Date(enrollment.enrollment_date).toLocaleDateString() }}
                                            </div>
                                        </div>
                                    </div>
                                    <span
                                        :class="{
                                            'bg-emerald-500/20 text-emerald-400': enrollment.status === 'active',
                                            'bg-indigo-500/20 text-indigo-400': enrollment.status === 'completed',
                                            'bg-slate-500/20 text-slate-400': enrollment.status === 'cancelled',
                                        }"
                                        class="px-2 py-1 rounded-full text-xs"
                                    >
                                        {{ enrollment.status }}
                                    </span>
                                </div>
                                <div v-if="!course.enrollments?.length" class="p-4 text-slate-400 text-center">
                                    No enrollments yet
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
