<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    currentAttendance: Object,
});

const isCheckedIn = ref(!!props.currentAttendance);
const loading = ref(false);

const handleCheckIn = () => {
    loading.value = true;
    router.post(route('member.check-in.store'), {}, {
        onFinish: () => {
            loading.value = false;
            isCheckedIn.value = true;
        }
    });
};

const handleCheckOut = () => {
    loading.value = true;
    router.post(route('member.check-out'), {}, {
        onFinish: () => {
            loading.value = false;
            isCheckedIn.value = false;
        }
    });
};

const formatTime = (time) => {
    if (!time) return '';
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const currentTime = ref(new Date().toLocaleTimeString());
setInterval(() => {
    currentTime.value = new Date().toLocaleTimeString();
}, 1000);
</script>

<template>
    <Head title="Check In/Out" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('dashboard')" class="text-slate-400 hover:text-slate-300 mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Gym Check In/Out
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-800 overflow-hidden shadow-lg rounded-2xl">
                    <div class="p-8 text-center">
                        <!-- Current Time -->
                        <div class="text-6xl font-mono font-bold text-white mb-2">
                            {{ currentTime }}
                        </div>
                        <div class="text-slate-400 mb-8">
                            {{ new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                        </div>

                        <!-- Status -->
                        <div v-if="isCheckedIn" class="mb-8">
                            <div class="inline-flex items-center px-4 py-2 bg-green-500/20 text-green-400 rounded-full">
                                <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse mr-2"></span>
                                Currently Checked In
                            </div>
                            <div class="text-slate-400 mt-2">
                                Since {{ formatTime(currentAttendance?.check_in_time) }}
                            </div>
                        </div>
                        <div v-else class="mb-8">
                            <div class="inline-flex items-center px-4 py-2 bg-slate-700 text-slate-400 rounded-full">
                                Not Checked In
                            </div>
                        </div>

                        <!-- Action Button -->
                        <button
                            v-if="!isCheckedIn"
                            @click="handleCheckIn"
                            :disabled="loading"
                            class="w-48 h-48 rounded-full bg-green-600 hover:bg-green-700 text-white text-2xl font-bold shadow-lg transition-transform transform hover:scale-105 disabled:opacity-50"
                        >
                            {{ loading ? 'Please wait...' : 'CHECK IN' }}
                        </button>
                        <button
                            v-else
                            @click="handleCheckOut"
                            :disabled="loading"
                            class="w-48 h-48 rounded-full bg-red-600 hover:bg-red-700 text-white text-2xl font-bold shadow-lg transition-transform transform hover:scale-105 disabled:opacity-50"
                        >
                            {{ loading ? 'Please wait...' : 'CHECK OUT' }}
                        </button>

                        <div class="mt-8 text-sm text-slate-400">
                            <p v-if="!isCheckedIn">Press the button to check in to the gym</p>
                            <p v-else>Don't forget to check out when you leave!</p>
                        </div>
                    </div>
                </div>

                <!-- Tips -->
                <div class="bg-indigo-500/20 rounded-2xl p-6 mt-6">
                    <h3 class="font-medium text-indigo-300 mb-2">💡 Tips</h3>
                    <ul class="text-sm text-indigo-200 space-y-1">
                        <li>• Check in when you arrive at the gym</li>
                        <li>• Remember to check out when leaving</li>
                        <li>• Your attendance history helps track your progress</li>
                    </ul>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
