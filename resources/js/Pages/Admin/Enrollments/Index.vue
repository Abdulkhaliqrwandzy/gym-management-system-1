<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    enrollments: Object,
    courses: Array,
    filters: Object,
});

const search = ref(props.filters.search || '');
const courseId = ref(props.filters.course_id || '');
const status = ref(props.filters.status || '');

const applyFilters = debounce(() => {
    router.get(route('enrollments.index'), {
        search: search.value,
        course_id: courseId.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, courseId, status], applyFilters);

const deleteEnrollment = (enrollment) => {
    if (confirm('Are you sure you want to delete this enrollment?')) {
        router.delete(route('enrollments.destroy', enrollment.id));
    }
};

const formatDate = (date) => new Date(date).toLocaleDateString();

const statusColors = {
    active: 'bg-green-900/50 text-green-400',
    completed: 'bg-indigo-900/50 text-indigo-400',
    cancelled: 'bg-slate-700 text-slate-400',
    pending: 'bg-yellow-900/50 text-yellow-400',
};
</script>

<template>
    <Head title="Course Enrollments" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Course Enrollments
                </h2>
                <Link :href="route('enrollments.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Add Enrollment
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-white">{{ enrollments.total || 0 }}</div>
                        <div class="text-sm text-slate-400">Total Enrollments</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-green-400">{{ enrollments.data?.filter(e => e.status === 'active').length || 0 }}</div>
                        <div class="text-sm text-slate-400">Active</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-indigo-400">{{ enrollments.data?.filter(e => e.status === 'completed').length || 0 }}</div>
                        <div class="text-sm text-slate-400">Completed</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-slate-400">{{ enrollments.data?.filter(e => e.status === 'cancelled').length || 0 }}</div>
                        <div class="text-sm text-slate-400">Cancelled</div>
                    </div>
                </div>

                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl">
                    <!-- Filters -->
                    <div class="p-6 border-b border-slate-700">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search by member name..."
                                class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <select v-model="courseId" class="rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Courses</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.name }}
                                </option>
                            </select>
                            <select v-model="status" class="rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>

                    <!-- Table -->
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Course</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Enrolled</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Progress</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-400 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                            <tr v-for="enrollment in enrollments.data" :key="enrollment.id" class="hover:bg-slate-700/50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-slate-600 flex items-center justify-center">
                                            <span class="text-slate-300 text-sm">{{ enrollment.user?.name?.charAt(0).toUpperCase() }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-white">{{ enrollment.user?.name }}</div>
                                            <div class="text-sm text-slate-400">{{ enrollment.user?.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-white">{{ enrollment.course?.name }}</div>
                                    <div class="text-sm text-slate-400">{{ enrollment.course?.trainer?.name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                    {{ formatDate(enrollment.enrollment_date) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="w-full bg-slate-600 rounded-full h-2">
                                        <div class="bg-indigo-500 h-2 rounded-full" :style="{ width: `${enrollment.progress || 0}%` }"></div>
                                    </div>
                                    <div class="text-xs text-slate-400 mt-1">{{ enrollment.progress || 0 }}%</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="statusColors[enrollment.status]" class="px-2 py-1 rounded-full text-xs capitalize">
                                        {{ enrollment.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <Link :href="route('enrollments.show', enrollment.id)" class="text-slate-400 hover:text-white">View</Link>
                                    <Link :href="route('enrollments.edit', enrollment.id)" class="text-indigo-400 hover:text-indigo-300">Edit</Link>
                                    <button @click="deleteEnrollment(enrollment)" class="text-red-400 hover:text-red-300">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="!enrollments.data?.length" class="p-6 text-center text-slate-400">
                        No enrollments found
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-slate-700" v-if="enrollments.links?.length > 3">
                        <div class="flex justify-center space-x-2">
                            <template v-for="link in enrollments.links" :key="link.label">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    v-html="link.label"
                                    :class="{ 'bg-indigo-600 text-white': link.active, 'bg-slate-700 text-slate-300': !link.active }"
                                    class="px-3 py-1 border border-slate-600 rounded-xl text-sm"
                                />
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
