<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    attendances: Object,
    filters: Object,
    todayStats: Object,
});

const search = ref(props.filters.search || '');
const date = ref(props.filters.date || new Date().toISOString().split('T')[0]);
const status = ref(props.filters.status || '');

const applyFilters = debounce(() => {
    router.get(route('attendance.index'), {
        search: search.value,
        date: date.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, date, status], applyFilters);

const deleteAttendance = (attendance) => {
    if (confirm('Are you sure you want to delete this attendance record?')) {
        router.delete(route('attendance.destroy', attendance.id));
    }
};

const formatTime = (time) => {
    if (!time) return '-';
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const formatDate = (date) => new Date(date).toLocaleDateString();

const calculateDuration = (checkIn, checkOut) => {
    if (!checkIn || !checkOut) return '-';
    const start = new Date(`2000-01-01 ${checkIn}`);
    const end = new Date(`2000-01-01 ${checkOut}`);
    const diff = (end - start) / (1000 * 60);
    const hours = Math.floor(diff / 60);
    const minutes = Math.round(diff % 60);
    return hours > 0 ? `${hours}h ${minutes}m` : `${minutes}m`;
};
</script>

<template>
    <Head title="Attendance Management" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Attendance Management
                </h2>
                <div class="flex gap-2">
                    <Link :href="route('attendance.daily-report')" class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-xl text-sm font-medium">
                        Daily Report
                    </Link>
                    <Link :href="route('attendance.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                        Mark Attendance
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Today's Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-white">{{ todayStats?.total || 0 }}</div>
                        <div class="text-sm text-slate-400">Total Check-ins Today</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-emerald-400">{{ todayStats?.present || 0 }}</div>
                        <div class="text-sm text-slate-400">Currently In</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-indigo-400">{{ todayStats?.checkedOut || 0 }}</div>
                        <div class="text-sm text-slate-400">Checked Out</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-slate-300">{{ todayStats?.avgDuration || '-' }}</div>
                        <div class="text-sm text-slate-400">Avg Duration</div>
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
                            <input
                                v-model="date"
                                type="date"
                                class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <select v-model="status" class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="present">Currently In</option>
                                <option value="checked_out">Checked Out</option>
                            </select>
                        </div>
                    </div>

                    <!-- Table -->
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Check In</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Check Out</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Duration</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-400 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                            <tr v-for="attendance in attendances.data" :key="attendance.id" class="hover:bg-slate-700/50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-slate-600 flex items-center justify-center">
                                            <span class="text-slate-300 text-sm">{{ attendance.user?.name?.charAt(0).toUpperCase() }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-white">{{ attendance.user?.name }}</div>
                                            <div class="text-sm text-slate-400">{{ attendance.user?.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                    {{ formatDate(attendance.date) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                    {{ formatTime(attendance.check_in_time) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                    {{ formatTime(attendance.check_out_time) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                    {{ calculateDuration(attendance.check_in_time, attendance.check_out_time) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="attendance.check_out_time ? 'bg-slate-600 text-slate-300' : 'bg-emerald-900/50 text-emerald-400'"
                                        class="px-2 py-1 rounded-full text-xs"
                                    >
                                        {{ attendance.check_out_time ? 'Checked Out' : 'In Gym' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <Link :href="route('attendance.edit', attendance.id)" class="text-indigo-400 hover:text-indigo-300">Edit</Link>
                                    <button @click="deleteAttendance(attendance)" class="text-red-400 hover:text-red-300">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="!attendances.data?.length" class="p-6 text-center text-slate-400">
                        No attendance records found
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-slate-700" v-if="attendances.links?.length > 3">
                        <div class="flex justify-center space-x-2">
                            <template v-for="link in attendances.links" :key="link.label">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    v-html="link.label"
                                    :class="{ 'bg-indigo-600 text-white': link.active, 'bg-slate-700 text-slate-300': !link.active }"
                                    class="px-3 py-1 border border-slate-600 rounded-xl text-sm hover:bg-slate-600"
                                />
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
