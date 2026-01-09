<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    attendances: Array,
    stats: Object,
});

const currentMonth = ref(new Date().getMonth());
const currentYear = ref(new Date().getFullYear());

const formatDate = (date) => new Date(date).toLocaleDateString();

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

const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

const filteredAttendances = computed(() => {
    return props.attendances?.filter(a => {
        const date = new Date(a.date);
        return date.getMonth() === currentMonth.value && date.getFullYear() === currentYear.value;
    }) || [];
});

const prevMonth = () => {
    if (currentMonth.value === 0) {
        currentMonth.value = 11;
        currentYear.value--;
    } else {
        currentMonth.value--;
    }
};

const nextMonth = () => {
    if (currentMonth.value === 11) {
        currentMonth.value = 0;
        currentYear.value++;
    } else {
        currentMonth.value++;
    }
};
</script>

<template>
    <Head title="My Attendance" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">My Attendance History</h2>
                <Link :href="route('member.check-in')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    ✓ Check In Now
                </Link>
            </div>
        </template>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-6">
                <div class="text-3xl font-bold text-white">{{ stats?.totalVisits || 0 }}</div>
                <div class="text-sm text-slate-400 mt-1">Total Visits</div>
            </div>
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-6">
                <div class="text-3xl font-bold text-blue-400">{{ stats?.thisMonth || 0 }}</div>
                <div class="text-sm text-slate-400 mt-1">This Month</div>
            </div>
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-6">
                <div class="text-3xl font-bold text-emerald-400">{{ stats?.avgDuration || '-' }}</div>
                <div class="text-sm text-slate-400 mt-1">Avg Duration</div>
            </div>
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-6">
                <div class="text-3xl font-bold text-orange-400">{{ stats?.streak || 0 }} 🔥</div>
                <div class="text-sm text-slate-400 mt-1">Day Streak</div>
            </div>
        </div>

        <!-- Month Selector & Table -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
            <div class="p-6 border-b border-slate-700 flex justify-between items-center">
                <button @click="prevMonth" class="text-slate-400 hover:text-white px-4 py-2 rounded-lg hover:bg-slate-700 transition-colors">
                    ← Previous
                </button>
                <h3 class="text-lg font-semibold text-white">
                    {{ monthNames[currentMonth] }} {{ currentYear }}
                </h3>
                <button @click="nextMonth" class="text-slate-400 hover:text-white px-4 py-2 rounded-lg hover:bg-slate-700 transition-colors">
                    Next →
                </button>
            </div>

            <!-- Attendance Table -->
            <table class="min-w-full divide-y divide-slate-700">
                <thead class="bg-slate-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase">Day</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase">Check In</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase">Check Out</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase">Duration</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    <tr v-for="attendance in filteredAttendances" :key="attendance.id" class="hover:bg-slate-700/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                            {{ formatDate(attendance.date) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                            {{ new Date(attendance.date).toLocaleDateString('en-US', { weekday: 'long' }) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-400 font-medium">
                            {{ formatTime(attendance.check_in_time) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                            {{ formatTime(attendance.check_out_time) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-400">
                            {{ calculateDuration(attendance.check_in_time, attendance.check_out_time) }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="!filteredAttendances.length" class="p-8 text-center text-slate-500">
                No attendance records for {{ monthNames[currentMonth] }} {{ currentYear }}
            </div>
        </div>
    </AuthenticatedLayout>
</template>
