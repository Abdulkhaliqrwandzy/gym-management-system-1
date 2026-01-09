<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    trainer: Object,
    schedules: Object,
});

const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

const formatTime = (time) => {
    if (!time) return '';
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const capitalizeFirst = (str) => str.charAt(0).toUpperCase() + str.slice(1);

const isToday = (day) => {
    const today = new Date().toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase();
    return today === day;
};
</script>

<template>
    <Head title="My Schedule" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">My Schedule</h2>
                <Link :href="route('trainer.dashboard')" class="text-indigo-400 hover:text-indigo-300">
                    ← Back to Dashboard
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Weekly Schedule Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <div v-for="day in days" :key="day"
                         :class="['bg-slate-800 rounded-2xl shadow-sm overflow-hidden', { 'ring-2 ring-indigo-500': isToday(day) }]">
                        <!-- Day Header -->
                        <div :class="['p-4', isToday(day) ? 'bg-indigo-600 text-white' : 'bg-slate-700/50']">
                            <h3 class="font-bold text-lg text-white">{{ capitalizeFirst(day) }}</h3>
                            <p v-if="isToday(day)" class="text-sm opacity-80">Today</p>
                        </div>

                        <!-- Classes for this day -->
                        <div class="divide-y divide-slate-700">
                            <div v-for="schedule in (schedules[day] || [])" :key="schedule.id" class="p-4 hover:bg-slate-700/50">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="font-medium text-white">{{ schedule.course?.name }}</div>
                                        <div class="text-sm text-indigo-400 font-medium mt-1">
                                            {{ formatTime(schedule.start_time) }} - {{ formatTime(schedule.end_time) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2 flex items-center gap-2 text-xs text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ schedule.room || 'Main Hall' }}
                                </div>
                            </div>

                            <!-- No classes -->
                            <div v-if="!schedules[day]?.length" class="p-6 text-center text-slate-500">
                                <svg class="mx-auto h-8 w-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                </svg>
                                <p class="text-sm">No classes</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Stats -->
                <div class="mt-8 bg-slate-800 rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Weekly Summary</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center p-4 bg-slate-700 rounded-xl">
                            <div class="text-2xl font-bold text-indigo-400">
                                {{ Object.values(schedules).flat().length }}
                            </div>
                            <div class="text-sm text-slate-400">Total Classes</div>
                        </div>
                        <div class="text-center p-4 bg-slate-700 rounded-xl">
                            <div class="text-2xl font-bold text-green-400">
                                {{ Object.keys(schedules).filter(day => schedules[day]?.length).length }}
                            </div>
                            <div class="text-sm text-slate-400">Active Days</div>
                        </div>
                        <div class="text-center p-4 bg-slate-700 rounded-xl">
                            <div class="text-2xl font-bold text-purple-400">
                                {{ [...new Set(Object.values(schedules).flat().map(s => s.course?.id))].length }}
                            </div>
                            <div class="text-sm text-slate-400">Different Courses</div>
                        </div>
                        <div class="text-center p-4 bg-slate-700 rounded-xl">
                            <div class="text-2xl font-bold text-orange-400">
                                {{ schedules[days.find(d => isToday(d))]?.length || 0 }}
                            </div>
                            <div class="text-sm text-slate-400">Classes Today</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
