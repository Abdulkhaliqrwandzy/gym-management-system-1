<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    attendances: Array,
    date: String,
    stats: Object,
});

const selectedDate = ref(props.date);

watch(selectedDate, (newDate) => {
    router.get(route('attendance.daily-report'), { date: newDate }, {
        preserveState: true,
        replace: true,
    });
});

const formatTime = (time) => {
    if (!time) return '-';
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const calculateDuration = (checkIn, checkOut) => {
    if (!checkIn || !checkOut) return '-';
    const start = new Date(`2000-01-01 ${checkIn}`);
    const end = new Date(`2000-01-01 ${checkOut}`);
    const diff = (end - start) / (1000 * 60);
    const hours = Math.floor(diff / 60);
    const minutes = Math.round(diff % 60);
    return hours > 0 ? `${hours}h ${minutes}m` : `${minutes}m`;
};

const exportReport = () => {
    window.location.href = route('attendance.daily-report', { date: selectedDate.value, export: 'csv' });
};
</script>

<template>
    <Head title="Daily Attendance Report" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <Link :href="route('attendance.index')" class="text-slate-400 hover:text-white mr-4">
                        ← Back
                    </Link>
                    <h2 class="font-semibold text-xl text-white leading-tight">
                        Daily Attendance Report
                    </h2>
                </div>
                <button @click="exportReport" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Export CSV
                </button>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Date Selector -->
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl mb-6 p-6">
                    <div class="flex items-center gap-4">
                        <label class="font-medium text-slate-300">Select Date:</label>
                        <input
                            v-model="selectedDate"
                            type="date"
                            class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        />
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-white">{{ stats?.total || 0 }}</div>
                        <div class="text-sm text-slate-400">Total Check-ins</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-emerald-400">{{ stats?.present || 0 }}</div>
                        <div class="text-sm text-slate-400">Currently In</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-indigo-400">{{ stats?.checkedOut || 0 }}</div>
                        <div class="text-sm text-slate-400">Checked Out</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-slate-300">{{ stats?.avgDuration || '-' }}</div>
                        <div class="text-sm text-slate-400">Avg Duration</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-6">
                        <div class="text-2xl font-bold text-purple-400">{{ stats?.peakHour || '-' }}</div>
                        <div class="text-sm text-slate-400">Peak Hour</div>
                    </div>
                </div>

                <!-- Attendance List -->
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl">
                    <div class="p-6 border-b border-slate-700">
                        <h3 class="text-lg font-semibold text-white">
                            Attendance for {{ new Date(selectedDate).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                        </h3>
                    </div>
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Check In</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Check Out</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Duration</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                            <tr v-for="(attendance, index) in attendances" :key="attendance.id" class="hover:bg-slate-700/50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                    {{ index + 1 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-slate-600 flex items-center justify-center">
                                            <span class="text-slate-300 text-sm">{{ attendance.user?.name?.charAt(0).toUpperCase() }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-white">{{ attendance.user?.name }}</div>
                                        </div>
                                    </div>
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
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="!attendances?.length" class="p-6 text-center text-slate-400">
                        No attendance records for this date
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
