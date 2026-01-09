<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    schedules: Array,
});

const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

const schedulesByDay = computed(() => {
    const grouped = {};
    days.forEach(day => {
        grouped[day] = props.schedules?.filter(s => s.day_of_week === day) || [];
    });
    return grouped;
});

const formatTime = (time) => {
    if (!time) return '';
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
    <Head title="Class Schedule - Gym Management" />

    <div class="min-h-screen bg-slate-900">
        <!-- Header -->
        <nav class="bg-slate-800 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <Link href="/" class="text-xl font-bold text-white">💪 Fit4Life</Link>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Language Switcher -->
                        <div class="flex items-center space-x-1">
                            <a href="/language/en" class="px-2 py-1 text-xs rounded bg-slate-700 text-slate-300 hover:bg-slate-600">EN</a>
                            <a href="/language/ar" class="px-2 py-1 text-xs rounded bg-slate-700 text-slate-300 hover:bg-slate-600">AR</a>
                            <a href="/language/ku" class="px-2 py-1 text-xs rounded bg-slate-700 text-slate-300 hover:bg-slate-600">KU</a>
                        </div>
                        <Link :href="route('courses.browse')" class="text-slate-400 hover:text-white">Courses</Link>
                        <Link :href="route('pricing')" class="text-slate-400 hover:text-white">Pricing</Link>
                        <Link :href="route('login')" class="text-slate-400 hover:text-white">Login</Link>
                        <Link :href="route('register')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">Sign Up</Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl font-bold mb-4">Weekly Class Schedule</h1>
                <p class="text-xl opacity-80">Find the perfect time for your workout</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Desktop Calendar -->
            <div class="hidden md:block bg-slate-800 rounded-2xl shadow-sm overflow-hidden border border-slate-700">
                <div class="grid grid-cols-7 divide-x divide-slate-700">
                    <div v-for="day in days" :key="day" class="min-h-96">
                        <div class="bg-slate-700 p-4 text-center font-semibold text-white capitalize border-b border-slate-600">
                            {{ day }}
                        </div>
                        <div class="p-3 space-y-3">
                            <div
                                v-for="schedule in schedulesByDay[day]"
                                :key="schedule.id"
                                class="p-3 bg-indigo-900/50 border border-indigo-700 rounded-xl"
                            >
                                <div class="font-medium text-white text-sm">{{ schedule.course?.name }}</div>
                                <div class="text-xs text-indigo-400 mt-1">
                                    {{ formatTime(schedule.start_time) }} - {{ formatTime(schedule.end_time) }}
                                </div>
                                <div class="text-xs text-slate-400 mt-1">{{ schedule.course?.trainer?.name }}</div>
                                <div v-if="schedule.room" class="text-xs text-slate-500">{{ schedule.room }}</div>
                            </div>
                            <div v-if="!schedulesByDay[day].length" class="text-center text-slate-500 text-sm py-8">
                                No classes
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile List -->
            <div class="md:hidden space-y-4">
                <div v-for="day in days" :key="day" class="bg-slate-800 rounded-2xl shadow-sm overflow-hidden border border-slate-700">
                    <div class="bg-slate-700 p-4 font-semibold text-white capitalize border-b border-slate-600">
                        {{ day }}
                    </div>
                    <div class="divide-y divide-slate-700">
                        <div v-for="schedule in schedulesByDay[day]" :key="schedule.id" class="p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-medium text-white">{{ schedule.course?.name }}</div>
                                    <div class="text-sm text-slate-400">{{ schedule.course?.trainer?.name }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-indigo-400">
                                        {{ formatTime(schedule.start_time) }} - {{ formatTime(schedule.end_time) }}
                                    </div>
                                    <div v-if="schedule.room" class="text-xs text-slate-500">{{ schedule.room }}</div>
                                </div>
                            </div>
                        </div>
                        <div v-if="!schedulesByDay[day].length" class="p-4 text-center text-slate-500">
                            No classes scheduled
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="bg-indigo-600 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold mb-4">Want to Join a Class?</h2>
                <p class="text-xl opacity-80 mb-8">Become a member and get access to all our classes</p>
                <Link :href="route('pricing')" class="inline-block bg-white text-indigo-600 px-8 py-3 rounded-xl font-medium hover:bg-slate-100">
                    View Membership Plans
                </Link>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-slate-950 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-slate-400">© 2026 Fit4Life. All rights reserved.</p>
            </div>
        </footer>
    </div>
</template>
