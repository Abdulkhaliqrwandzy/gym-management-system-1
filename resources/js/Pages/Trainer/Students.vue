<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    trainer: Object,
    students: Object,
    courses: Array,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const courseId = ref(props.filters?.course_id || '');

const applyFilters = debounce(() => {
    router.get(route('trainer.students'), {
        search: search.value,
        course_id: courseId.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, courseId], applyFilters);

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};
</script>

<template>
    <Head title="My Students" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">My Students</h2>
                <Link :href="route('trainer.dashboard')" class="text-indigo-400 hover:text-indigo-300">
                    ← Back to Dashboard
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Filters -->
                <div class="bg-slate-800 rounded-2xl shadow-sm p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Search Students</label>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search by name or email..."
                                class="w-full bg-slate-700 border-slate-600 text-white placeholder-slate-400 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Filter by Course</label>
                            <select
                                v-model="courseId"
                                class="w-full bg-slate-700 border-slate-600 text-white rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            >
                                <option value="">All Courses</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Students Table -->
                <div class="bg-slate-800 rounded-2xl shadow-sm overflow-hidden">
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Course</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Enrolled Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                            <tr v-for="enrollment in students.data" :key="enrollment.id" class="hover:bg-slate-700/50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-indigo-500/20 rounded-full flex items-center justify-center">
                                            <span class="text-indigo-400 font-medium">{{ enrollment.user?.name?.charAt(0) }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-white">{{ enrollment.user?.name }}</div>
                                            <div class="text-sm text-slate-400">{{ enrollment.user?.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium bg-indigo-500/20 text-indigo-400 rounded-full">
                                        {{ enrollment.course?.name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                    {{ formatDate(enrollment.enrolled_at || enrollment.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium bg-green-500/20 text-green-400 rounded-full capitalize">
                                        {{ enrollment.status }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Empty State -->
                    <div v-if="!students.data?.length" class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-white">No students found</h3>
                        <p class="mt-1 text-slate-400">No students are enrolled in your courses yet.</p>
                    </div>

                    <!-- Pagination -->
                    <div v-if="students.data?.length" class="px-6 py-4 border-t border-slate-700 flex justify-between items-center">
                        <div class="text-sm text-slate-400">
                            Showing {{ students.from }} to {{ students.to }} of {{ students.total }} students
                        </div>
                        <div class="flex gap-2">
                            <Link v-if="students.prev_page_url" :href="students.prev_page_url"
                                  class="px-3 py-1 border border-slate-600 text-slate-300 rounded-xl hover:bg-slate-700/50">Previous</Link>
                            <Link v-if="students.next_page_url" :href="students.next_page_url"
                                  class="px-3 py-1 border border-slate-600 text-slate-300 rounded-xl hover:bg-slate-700/50">Next</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
