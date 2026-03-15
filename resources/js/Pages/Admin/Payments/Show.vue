<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    payment: Object,
});

const formatDate = (date) => new Date(date).toLocaleDateString();
const formatDateTime = (date) => new Date(date).toLocaleString();

const statusColors = {
    completed: 'bg-green-500/20 text-green-400',
    pending: 'bg-yellow-500/20 text-yellow-400',
    failed: 'bg-red-500/20 text-red-400',
    refunded: 'bg-slate-500/20 text-slate-400',
};

const updateStatus = (newStatus) => {
    if (confirm(`Are you sure you want to mark this payment as ${newStatus}?`)) {
        router.put(route('payments.update', props.payment.id), {
            status: newStatus,
        });
    }
};
</script>

<template>
    <Head :title="`Payment #${payment.id}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('payments.index')" class="text-slate-400 hover:text-white mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Payment Details
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Payment Info -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl">
                        <div class="p-6 border-b border-slate-700 flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-white">Payment Information</h3>
                            <span :class="statusColors[payment.status]" class="px-3 py-1 rounded-full text-sm capitalize">
                                {{ payment.status }}
                            </span>
                        </div>
                        <div class="p-6">
                            <div class="text-center mb-6">
                                <div class="text-4xl font-bold text-white">{{ payment.amount }} IQD</div>
                                <div class="text-slate-400 capitalize">{{ payment.payment_method?.replace('_', ' ') }}</div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Transaction ID</span>
                                    <span class="text-white font-mono">{{ payment.transaction_id || '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Date</span>
                                    <span class="text-white">{{ formatDateTime(payment.created_at) }}</span>
                                </div>
                            </div>

                            <div v-if="payment.notes" class="mt-6 pt-6 border-t border-slate-700">
                                <h4 class="text-sm font-medium text-slate-300 mb-2">Notes</h4>
                                <p class="text-slate-400">{{ payment.notes }}</p>
                            </div>

                            <!-- Status Actions -->
                            <div class="mt-6 pt-6 border-t border-slate-700" v-if="payment.status === 'pending'">
                                <h4 class="text-sm font-medium text-slate-300 mb-3">Update Status</h4>
                                <div class="flex gap-2">
                                    <button @click="updateStatus('completed')" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-xl text-sm">
                                        Mark Completed
                                    </button>
                                    <button @click="updateStatus('failed')" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-xl text-sm">
                                        Mark Failed
                                    </button>
                                </div>
                            </div>
                            <div class="mt-6 pt-6 border-t border-slate-700" v-if="payment.status === 'completed'">
                                <button @click="updateStatus('refunded')" class="w-full bg-slate-600 hover:bg-slate-500 text-white py-2 px-4 rounded-xl text-sm">
                                    Process Refund
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Member Info -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Member Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center mb-6">
                                <div class="h-16 w-16 rounded-full bg-slate-600 flex items-center justify-center">
                                    <span class="text-xl text-slate-300">{{ payment.membership?.user?.name?.charAt(0).toUpperCase() }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-lg font-medium text-white">{{ payment.membership?.user?.name }}</div>
                                    <div class="text-slate-400">{{ payment.membership?.user?.email }}</div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Phone</span>
                                    <span class="text-white">{{ payment.membership?.user?.phone || '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Membership Info -->
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl md:col-span-2">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Membership Details</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-xl font-semibold text-white">{{ payment.membership?.subscription_plan?.name }}</h4>
                                    <p class="text-slate-400 mt-1">{{ payment.membership?.subscription_plan?.description }}</p>
                                </div>
                                <Link :href="route('memberships.show', payment.membership?.id)" class="text-indigo-400 hover:text-indigo-300 text-sm">
                                    View Membership →
                                </Link>
                            </div>
                            <div class="mt-4 grid grid-cols-3 gap-4">
                                <div>
                                    <span class="text-slate-400 text-sm">Start Date</span>
                                    <div class="text-white">{{ formatDate(payment.membership?.start_date) }}</div>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">End Date</span>
                                    <div class="text-white">{{ formatDate(payment.membership?.end_date) }}</div>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Status</span>
                                    <div class="text-white capitalize">{{ payment.membership?.status }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
