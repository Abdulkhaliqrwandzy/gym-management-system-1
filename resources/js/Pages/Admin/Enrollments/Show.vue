<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    enrollment: Object,
});

const formatDate = (date) => date ? new Date(date).toLocaleDateString() : '-';

const statusColors = {
    active: 'bg-green-900/50 text-green-400',
    completed: 'bg-indigo-900/50 text-indigo-400',
    cancelled: 'bg-slate-700 text-slate-400',
    pending: 'bg-yellow-900/50 text-yellow-400',
};
</script>

<template>
    <Head :title="`Enrollment: ${enrollment.user?.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <Link :href="route('enrollments.index')" class="text-slate-400 hover:text-white mr-4">
                        ← Back
                    </Link>
                    <h2 class="font-semibold text-xl text-white leading-tight">
                        Enrollment Details
                    </h2>
                </div>
                <Link :href="route('enrollments.edit', enrollment.id)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Edit Enrollment
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Member Info -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Member Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center mb-6">
                                <div class="h-16 w-16 rounded-full bg-slate-600 flex items-center justify-center">
                                    <span class="text-xl text-slate-300">{{ enrollment.user?.name?.charAt(0).toUpperCase() }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-lg font-medium text-white">{{ enrollment.user?.name }}</div>
                                    <div class="text-slate-400">{{ enrollment.user?.email }}</div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Phone</span>
                                    <span class="text-white">{{ enrollment.user?.phone || '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enrollment Status -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl">
                        <div class="p-6 border-b border-slate-700 flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-white">Enrollment Status</h3>
                            <span :class="statusColors[enrollment.status]" class="px-3 py-1 rounded-full text-sm capitalize">
                                {{ enrollment.status }}
                            </span>
                        </div>
                        <div class="p-6">
                            <div class="mb-6">
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-400">Progress</span>
                                    <span class="font-medium text-white">{{ enrollment.progress || 0 }}%</span>
                                </div>
                                <div class="w-full bg-slate-600 rounded-full h-3">
                                    <div class="bg-indigo-500 h-3 rounded-full" :style="{ width: `${enrollment.progress || 0}%` }"></div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Enrolled Date</span>
                                    <span class="text-white">{{ formatDate(enrollment.enrollment_date) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Completion Date</span>
                                    <span class="text-white">{{ formatDate(enrollment.completion_date) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course Info -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl md:col-span-2">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Course Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-xl font-semibold text-white">{{ enrollment.course?.name }}</h4>
                                    <p class="text-slate-400 mt-1">{{ enrollment.course?.description }}</p>
                                </div>
                                <Link :href="route('courses.show', enrollment.course?.id)" class="text-indigo-400 hover:text-indigo-300 text-sm">
                                    View Course →
                                </Link>
                            </div>
                            <div class="mt-4 grid grid-cols-4 gap-4">
                                <div>
                                    <span class="text-slate-400 text-sm">Trainer</span>
                                    <div class="text-white">{{ enrollment.course?.trainer?.name || '-' }}</div>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Difficulty</span>
                                    <div class="text-white capitalize">{{ enrollment.course?.difficulty_level }}</div>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Price/Session</span>
                                    <div class="text-white">{{ enrollment.course?.price_per_session || 'Free' }} IQD</div>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Current Members</span>
                                    <div class="text-white">{{ enrollment.course?.current_members || 0 }}/{{ enrollment.course?.max_members }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div v-if="enrollment.notes" class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl md:col-span-2">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Notes</h3>
                        </div>
                        <div class="p-6">
                            <p class="text-slate-300">{{ enrollment.notes }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
