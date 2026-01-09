<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    schedules: Object,
    courses: Array,
    filters: Object,
});

const search = ref(props.filters.search || '');
const courseId = ref(props.filters.course_id || '');
const dayOfWeek = ref(props.filters.day_of_week || '');

const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

const applyFilters = debounce(() => {
    router.get(route('schedules.index'), {
        search: search.value,
        course_id: courseId.value,
        day_of_week: dayOfWeek.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, courseId, dayOfWeek], applyFilters);

const deleteSchedule = (schedule) => {
    if (confirm('Are you sure you want to delete this schedule?')) {
        router.delete(route('schedules.destroy', schedule.id));
    }
};

// Group schedules by day for calendar view
const schedulesByDay = computed(() => {
    const grouped = {};
    days.forEach(day => {
        grouped[day] = props.schedules.data?.filter(s => s.day_of_week === day) || [];
    });
    return grouped;
});
</script>

<template>
    <Head title="Schedules Management" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Schedules Management
                </h2>
                <Link :href="route('schedules.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Add New Schedule
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Filters -->
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl mb-6">
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search schedules..."
                                class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <select v-model="courseId" class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Courses</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.name }}
                                </option>
                            </select>
                            <select v-model="dayOfWeek" class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Days</option>
                                <option v-for="day in days" :key="day" :value="day" class="capitalize">
                                    {{ day.charAt(0).toUpperCase() + day.slice(1) }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Weekly Calendar View -->
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl">
                    <div class="p-6 border-b border-slate-700">
                        <h3 class="text-lg font-semibold text-white">Weekly Schedule</h3>
                    </div>
                    <div class="grid grid-cols-7 divide-x divide-slate-700">
                        <div v-for="day in days" :key="day" class="min-h-64">
                            <div class="bg-slate-700/50 p-3 text-center font-medium text-white capitalize border-b border-slate-700">
                                {{ day }}
                            </div>
                            <div class="p-2 space-y-2">
                                <div
                                    v-for="schedule in schedulesByDay[day]"
                                    :key="schedule.id"
                                    class="p-2 rounded-xl text-sm"
                                    :class="schedule.is_active ? 'bg-indigo-900/50 border border-indigo-700' : 'bg-slate-700 border border-slate-600'"
                                >
                                    <div class="font-medium text-white text-xs truncate">{{ schedule.course?.name }}</div>
                                    <div class="text-slate-400 text-xs">{{ schedule.start_time }} - {{ schedule.end_time }}</div>
                                    <div class="text-slate-500 text-xs">{{ schedule.room || 'No room' }}</div>
                                    <div class="mt-1 flex space-x-1">
                                        <Link :href="route('schedules.edit', schedule.id)" class="text-indigo-400 hover:text-indigo-300 text-xs">Edit</Link>
                                        <button @click="deleteSchedule(schedule)" class="text-red-400 hover:text-red-300 text-xs">Delete</button>
                                    </div>
                                </div>
                                <div v-if="!schedulesByDay[day].length" class="text-slate-500 text-xs text-center py-4">
                                    No classes
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table View -->
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl mt-6">
                    <div class="p-6 border-b border-slate-700">
                        <h3 class="text-lg font-semibold text-white">Schedule List</h3>
                    </div>
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Course</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Day</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Room</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-400 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                            <tr v-for="schedule in schedules.data" :key="schedule.id">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-white">{{ schedule.course?.name }}</div>
                                    <div class="text-sm text-slate-400">{{ schedule.course?.trainer?.name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white capitalize">
                                    {{ schedule.day_of_week }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                    {{ schedule.start_time }} - {{ schedule.end_time }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                    {{ schedule.room || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="schedule.is_active ? 'bg-green-900/50 text-green-400' : 'bg-red-900/50 text-red-400'" class="px-2 py-1 rounded-full text-xs">
                                        {{ schedule.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <Link :href="route('schedules.edit', schedule.id)" class="text-indigo-400 hover:text-indigo-300">Edit</Link>
                                    <button @click="deleteSchedule(schedule)" class="text-red-400 hover:text-red-300">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="!schedules.data?.length" class="p-6 text-center text-slate-400">
                        No schedules found
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-slate-700" v-if="schedules.links?.length > 3">
                        <div class="flex justify-center space-x-2">
                            <template v-for="link in schedules.links" :key="link.label">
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
