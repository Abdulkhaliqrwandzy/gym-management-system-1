<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    membership: Object,
});

const formatDate = (date) => new Date(date).toLocaleDateString();

const getDaysRemaining = (endDate) => {
    const end = new Date(endDate);
    const today = new Date();
    return Math.ceil((end - today) / (1000 * 60 * 60 * 24));
};

const statusColors = {
    active: 'bg-green-500/20 text-green-400',
    expired: 'bg-red-500/20 text-red-400',
    cancelled: 'bg-slate-500/20 text-slate-400',
    pending: 'bg-yellow-500/20 text-yellow-400',
};
</script>

<template>
    <Head :title="`Membership: ${membership.user?.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <Link :href="route('memberships.index')" class="text-slate-400 hover:text-white mr-4">
                        ← Back
                    </Link>
                    <h2 class="font-semibold text-xl text-white leading-tight">
                        Membership Details
                    </h2>
                </div>
                <Link :href="route('memberships.edit', membership.id)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Edit Membership
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Member Info -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Member Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center mb-6">
                                <div class="h-16 w-16 rounded-full bg-slate-600 flex items-center justify-center">
                                    <span class="text-xl text-slate-300">{{ membership.user?.name?.charAt(0).toUpperCase() }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-lg font-medium text-white">{{ membership.user?.name }}</div>
                                    <div class="text-slate-400">{{ membership.user?.email }}</div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Phone</span>
                                    <span class="text-white">{{ membership.user?.phone || '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Member Since</span>
                                    <span class="text-white">{{ formatDate(membership.user?.created_at) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Membership Info -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl">
                        <div class="p-6 border-b border-slate-700 flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-white">Membership Status</h3>
                            <span :class="statusColors[membership.status]" class="px-3 py-1 rounded-full text-sm capitalize">
                                {{ membership.status }}
                            </span>
                        </div>
                        <div class="p-6">
                            <div class="text-center mb-6">
                                <div class="text-4xl font-bold" :class="{
                                    'text-green-400': getDaysRemaining(membership.end_date) > 7,
                                    'text-yellow-400': getDaysRemaining(membership.end_date) <= 7 && getDaysRemaining(membership.end_date) > 0,
                                    'text-red-400': getDaysRemaining(membership.end_date) <= 0,
                                }">
                                    {{ getDaysRemaining(membership.end_date) > 0 ? getDaysRemaining(membership.end_date) : 0 }}
                                </div>
                                <div class="text-slate-400">days remaining</div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Start Date</span>
                                    <span class="text-white">{{ formatDate(membership.start_date) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">End Date</span>
                                    <span class="text-white">{{ formatDate(membership.end_date) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Plan Info -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl md:col-span-2">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Subscription Plan</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-xl font-semibold text-white">{{ membership.subscription_plan?.name }}</h4>
                                    <p class="text-slate-400 mt-1">{{ membership.subscription_plan?.description }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-white">{{ membership.subscription_plan?.price }} IQD</div>
                                    <div class="text-slate-400">per {{ membership.subscription_plan?.duration_months }} month(s)</div>
                                </div>
                            </div>
                            <div v-if="membership.subscription_plan?.features?.length" class="mt-6">
                                <h5 class="text-sm font-medium text-slate-300 mb-2">Plan Features:</h5>
                                <ul class="grid grid-cols-2 gap-2">
                                    <li v-for="(feature, idx) in membership.subscription_plan.features" :key="idx" class="flex items-center text-sm text-slate-300">
                                        <svg class="h-4 w-4 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        {{ feature }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Payments History -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl md:col-span-2">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Payment History</h3>
                        </div>
                        <div class="divide-y divide-slate-700">
                            <div v-for="payment in membership.payments" :key="payment.id" class="p-4 flex justify-between items-center hover:bg-slate-700/50">
                                <div>
                                    <div class="font-medium text-white">{{ payment.amount }} IQD</div>
                                    <div class="text-sm text-slate-400">{{ formatDate(payment.created_at) }}</div>
                                </div>
                                <div class="text-right">
                                    <span
                                        :class="{
                                            'bg-green-500/20 text-green-400': payment.status === 'completed',
                                            'bg-yellow-500/20 text-yellow-400': payment.status === 'pending',
                                            'bg-red-500/20 text-red-400': payment.status === 'failed',
                                        }"
                                        class="px-2 py-1 rounded-full text-xs"
                                    >
                                        {{ payment.status }}
                                    </span>
                                    <div class="text-sm text-slate-400 mt-1 capitalize">{{ payment.payment_method }}</div>
                                </div>
                            </div>
                            <div v-if="!membership.payments?.length" class="p-6 text-center text-slate-400">
                                No payments recorded
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
