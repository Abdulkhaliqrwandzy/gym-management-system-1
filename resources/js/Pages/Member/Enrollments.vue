<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    enrollments: Array,
});

const formatDate = (date) => new Date(date).toLocaleDateString();

const cancelEnrollment = (enrollmentId) => {
    if (confirm('Are you sure you want to cancel this enrollment?')) {
        router.delete(route('member.unenroll', enrollmentId));
    }
};

const statusColors = {
    active: 'bg-green-500/20 text-green-400',
    completed: 'bg-blue-500/20 text-blue-400',
    cancelled: 'bg-slate-500/20 text-slate-400',
    pending: 'bg-yellow-500/20 text-yellow-400',
};
</script>

<template>
    <Head title="My Enrollments" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    My Course Enrollments
                </h2>
                <Link :href="route('member.courses')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Browse Courses
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="enrollment in enrollments" :key="enrollment.id" class="bg-slate-800 overflow-hidden shadow-lg rounded-2xl">
                        <div class="h-32 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center relative">
                            <img v-if="enrollment.course?.image" :src="`/storage/${enrollment.course.image}`" class="h-full w-full object-cover" />
                            <span v-else class="text-4xl">🏋️</span>
                            <span :class="statusColors[enrollment.status]" class="absolute top-2 right-2 px-2 py-1 rounded-full text-xs capitalize">
                                {{ enrollment.status }}
                            </span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-white">{{ enrollment.course?.name }}</h3>
                            <p class="text-sm text-slate-400">by {{ enrollment.course?.trainer?.name }}</p>

                            <div class="mt-4">
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-slate-400">Progress</span>
                                    <span class="font-medium text-white">{{ enrollment.progress || 0 }}%</span>
                                </div>
                                <div class="w-full bg-slate-700 rounded-full h-2">
                                    <div class="bg-indigo-600 h-2 rounded-full" :style="{ width: `${enrollment.progress || 0}%` }"></div>
                                </div>
                            </div>

                            <div class="mt-4 space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Enrolled</span>
                                    <span class="text-white">{{ formatDate(enrollment.enrollment_date) }}</span>
                                </div>
                                <div v-if="enrollment.completion_date" class="flex justify-between">
                                    <span class="text-slate-400">Completed</span>
                                    <span class="text-white">{{ formatDate(enrollment.completion_date) }}</span>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-t border-slate-700 flex gap-2" v-if="enrollment.status === 'active'">
                                <Link :href="route('courses.browse')" class="flex-1 text-center bg-slate-700 hover:bg-slate-600 text-white py-2 rounded-xl text-sm">
                                    View Course
                                </Link>
                                <button @click="cancelEnrollment(enrollment.id)" class="text-red-400 hover:text-red-300 px-4 py-2 text-sm">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="!enrollments?.length" class="bg-slate-800 overflow-hidden shadow-lg rounded-2xl p-12 text-center">
                    <div class="text-4xl mb-4">📚</div>
                    <h3 class="text-lg font-medium text-white mb-2">No Course Enrollments</h3>
                    <p class="text-slate-400 mb-4">You haven't enrolled in any courses yet.</p>
                    <Link :href="route('member.courses')" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl text-sm font-medium">
                        Browse Courses
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
