<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    trainer: Object,
    enrollments: Array,
    todayAttendance: Object,
    courses: Array,
    selectedDate: String,
    filters: Object,
});

const courseFilter = ref(props.filters?.course_id || '');
const dateFilter = ref(props.selectedDate);

const applyFilters = () => {
    router.get(route('trainer.attendance'), {
        course_id: courseFilter.value,
        date: dateFilter.value,
    }, {
        preserveState: true,
        replace: true,
    });
};

const isPresent = (userId) => {
    return props.todayAttendance && props.todayAttendance[userId];
};

const markAttendance = (userId, status) => {
    router.post(route('trainer.attendance.mark'), {
        user_id: userId,
        status: status,
    }, {
        preserveScroll: true,
    });
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
};
</script>

<template>
    <Head title="Student Attendance" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">Student Attendance</h2>
                <Link :href="route('trainer.dashboard')" class="text-indigo-400 hover:text-indigo-300">
                    ← Back to Dashboard
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Filters -->
                <div class="bg-slate-800 rounded-2xl shadow-sm p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Select Date</label>
                            <input
                                v-model="dateFilter"
                                type="date"
                                @change="applyFilters"
                                class="w-full bg-slate-700 border-slate-600 text-white rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Filter by Course</label>
                            <select
                                v-model="courseFilter"
                                @change="applyFilters"
                                class="w-full bg-slate-700 border-slate-600 text-white rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            >
                                <option value="">All Courses</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.name }}
                                </option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <div class="bg-indigo-500/20 rounded-xl p-3 w-full">
                                <div class="text-sm text-indigo-400 font-medium">{{ formatDate(selectedDate) }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-slate-800 rounded-2xl shadow-sm p-4">
                        <div class="text-2xl font-bold text-white">{{ enrollments.length }}</div>
                        <div class="text-sm text-slate-400">Total Students</div>
                    </div>
                    <div class="bg-slate-800 rounded-2xl shadow-sm p-4">
                        <div class="text-2xl font-bold text-green-400">{{ Object.keys(todayAttendance || {}).length }}</div>
                        <div class="text-sm text-slate-400">Present Today</div>
                    </div>
                    <div class="bg-slate-800 rounded-2xl shadow-sm p-4">
                        <div class="text-2xl font-bold text-red-400">{{ enrollments.length - Object.keys(todayAttendance || {}).length }}</div>
                        <div class="text-sm text-slate-400">Absent</div>
                    </div>
                </div>

                <!-- Students List -->
                <div class="bg-slate-800 rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-slate-700">
                        <h3 class="font-semibold text-white">Mark Attendance</h3>
                    </div>
                    <div class="divide-y divide-slate-700">
                        <div v-for="enrollment in enrollments" :key="enrollment.id"
                             class="p-4 flex items-center justify-between hover:bg-slate-700/50">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-indigo-500/20 rounded-full flex items-center justify-center">
                                    <span class="text-indigo-400 font-medium">{{ enrollment.user?.name?.charAt(0) }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-white">{{ enrollment.user?.name }}</div>
                                    <div class="text-sm text-slate-400">{{ enrollment.course?.name }}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span v-if="isPresent(enrollment.user_id)"
                                      class="px-3 py-1 bg-green-500/20 text-green-400 text-sm font-medium rounded-full">
                                    ✓ Present
                                </span>
                                <span v-else
                                      class="px-3 py-1 bg-slate-700 text-slate-400 text-sm font-medium rounded-full">
                                    Not marked
                                </span>
                                <div class="flex gap-1 ml-2">
                                    <button
                                        @click="markAttendance(enrollment.user_id, 'present')"
                                        :class="['px-3 py-1 rounded-xl text-sm font-medium transition-colors',
                                                 isPresent(enrollment.user_id)
                                                 ? 'bg-green-600 text-white'
                                                 : 'bg-green-500/20 text-green-400 hover:bg-green-500/30']"
                                    >
                                        Present
                                    </button>
                                    <button
                                        @click="markAttendance(enrollment.user_id, 'absent')"
                                        :class="['px-3 py-1 rounded-xl text-sm font-medium transition-colors',
                                                 !isPresent(enrollment.user_id)
                                                 ? 'bg-red-500/20 text-red-400 hover:bg-red-500/30'
                                                 : 'bg-slate-700 text-slate-300 hover:bg-slate-600']"
                                    >
                                        Absent
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-if="!enrollments?.length" class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-white">No students to mark</h3>
                        <p class="mt-1 text-slate-400">No students are enrolled in the selected course.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
