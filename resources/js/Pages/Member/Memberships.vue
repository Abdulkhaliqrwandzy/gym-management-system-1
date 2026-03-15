<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    memberships: Array,
    activeMembership: Object,
});

const formatDate = (date) => new Date(date).toLocaleDateString();

const getDaysRemaining = (endDate) => {
    const end = new Date(endDate);
    const today = new Date();
    return Math.max(0, Math.ceil((end - today) / (1000 * 60 * 60 * 24)));
};

const statusColors = {
    active: 'bg-emerald-500/20 text-emerald-400',
    expired: 'bg-red-500/20 text-red-400',
    cancelled: 'bg-slate-500/20 text-slate-400',
    pending: 'bg-amber-500/20 text-amber-400',
};
</script>

<template>
    <Head title="My Memberships" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-white leading-tight">My Memberships</h2>
        </template>

        <!-- Active Membership -->
        <div v-if="activeMembership" class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 p-6 text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                <div class="relative flex justify-between items-start">
                    <div>
                        <div class="text-sm opacity-80">Current Plan</div>
                        <h3 class="text-2xl font-bold">{{ activeMembership.subscription_plan?.name }}</h3>
                    </div>
                    <span class="bg-white/20 px-4 py-1 rounded-full text-sm font-medium">Active</span>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-3 gap-4 text-center mb-6">
                    <div class="bg-slate-700/50 rounded-xl p-4">
                        <div class="text-3xl font-bold" :class="{
                            'text-emerald-400': getDaysRemaining(activeMembership.end_date) > 7,
                            'text-amber-400': getDaysRemaining(activeMembership.end_date) <= 7 && getDaysRemaining(activeMembership.end_date) > 0,
                            'text-red-400': getDaysRemaining(activeMembership.end_date) <= 0,
                        }">
                            {{ getDaysRemaining(activeMembership.end_date) }}
                        </div>
                        <div class="text-slate-400 text-sm mt-1">Days Left</div>
                    </div>
                    <div class="bg-slate-700/50 rounded-xl p-4">
                        <div class="text-xl font-bold text-white">{{ formatDate(activeMembership.start_date) }}</div>
                        <div class="text-slate-400 text-sm mt-1">Start Date</div>
                    </div>
                    <div class="bg-slate-700/50 rounded-xl p-4">
                        <div class="text-xl font-bold text-white">{{ formatDate(activeMembership.end_date) }}</div>
                        <div class="text-slate-400 text-sm mt-1">End Date</div>
                    </div>
                </div>

                <div v-if="activeMembership.subscription_plan?.features?.length" class="border-t border-slate-700 pt-6">
                    <h4 class="font-medium text-white mb-3">Plan Features</h4>
                    <div class="grid grid-cols-2 gap-2">
                        <div v-for="(feature, idx) in activeMembership.subscription_plan.features" :key="idx" class="flex items-center text-sm text-slate-300">
                            <svg class="h-4 w-4 text-emerald-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            {{ feature }}
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex gap-4">
                    <Link :href="route('pricing')" class="flex-1 text-center bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-medium transition-colors">
                        {{ getDaysRemaining(activeMembership.end_date) <= 7 ? 'Renew Now' : 'Upgrade Plan' }}
                    </Link>
                </div>
            </div>
        </div>

        <!-- No Active Membership -->
        <div v-else class="bg-slate-800 rounded-2xl border border-slate-700 mb-6 p-8 text-center">
            <div class="w-20 h-20 bg-slate-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                <span class="text-4xl">🎫</span>
            </div>
            <h3 class="text-xl font-semibold text-white mb-2">No Active Membership</h3>
            <p class="text-slate-400 mb-6">Subscribe to a plan to access all gym facilities</p>
            <Link :href="route('pricing')" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-medium transition-colors">
                View Plans
            </Link>
        </div>

        <!-- Membership History -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
            <div class="p-6 border-b border-slate-700">
                <h3 class="text-lg font-semibold text-white">Membership History</h3>
            </div>
            <div class="divide-y divide-slate-700">
                <div v-for="membership in memberships" :key="membership.id" class="p-6 flex justify-between items-center hover:bg-slate-700/50 transition-colors">
                    <div>
                        <div class="font-medium text-white">{{ membership.subscription_plan?.name }}</div>
                        <div class="text-sm text-slate-400">
                            {{ formatDate(membership.start_date) }} - {{ formatDate(membership.end_date) }}
                        </div>
                    </div>
                    <div class="text-right">
                        <span :class="statusColors[membership.status]" class="px-3 py-1 rounded-full text-xs capitalize font-medium">
                            {{ membership.status }}
                        </span>
                        <div class="text-sm text-emerald-400 mt-1 font-medium">{{ membership.subscription_plan?.price }} IQD</div>
                    </div>
                </div>
                <div v-if="!memberships?.length" class="p-8 text-center text-slate-500">
                    No membership history
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
