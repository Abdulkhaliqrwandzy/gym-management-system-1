<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    payments: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const paymentMethod = ref(props.filters.payment_method || '');

const applyFilters = debounce(() => {
    router.get(route('payments.index'), {
        search: search.value,
        status: status.value,
        payment_method: paymentMethod.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, status, paymentMethod], applyFilters);

const deletePayment = (payment) => {
    if (confirm('Are you sure you want to delete this payment?')) {
        router.delete(route('payments.destroy', payment.id));
    }
};

const formatDate = (date) => new Date(date).toLocaleDateString();

const statusColors = {
    completed: 'bg-green-500/20 text-green-400',
    pending: 'bg-yellow-500/20 text-yellow-400',
    failed: 'bg-red-500/20 text-red-400',
    refunded: 'bg-slate-500/20 text-slate-400',
};
</script>

<template>
    <Head title="Payments Management" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Payments Management
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="text-2xl font-bold text-white">{{ payments.total || 0 }}</div>
                        <div class="text-sm text-slate-400">Total Payments</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="text-2xl font-bold text-green-400">
                            IQD {{ payments.data?.filter(p => p.status === 'completed').reduce((sum, p) => sum + parseFloat(p.amount), 0).toFixed(2) || '0.00' }}
                        </div>
                        <div class="text-sm text-slate-400">Total Revenue</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="text-2xl font-bold text-yellow-400">{{ payments.data?.filter(p => p.status === 'pending').length || 0 }}</div>
                        <div class="text-sm text-slate-400">Pending</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="text-2xl font-bold text-red-400">{{ payments.data?.filter(p => p.status === 'failed').length || 0 }}</div>
                        <div class="text-sm text-slate-400">Failed</div>
                    </div>
                </div>

                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl">
                    <!-- Filters -->
                    <div class="p-6 border-b border-slate-700">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search by member name or transaction ID..."
                                class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <select v-model="status" class="rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Failed</option>
                                <option value="refunded">Refunded</option>
                            </select>
                            <select v-model="paymentMethod" class="rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Methods</option>
                                <option value="cash">Cash</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="debit_card">Debit Card</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>
                    </div>

                    <!-- Table -->
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Transaction</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Method</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-400 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                            <tr v-for="payment in payments.data" :key="payment.id">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-mono text-white">{{ payment.transaction_id || `#${payment.id}` }}</div>
                                    <div class="text-sm text-slate-400">{{ payment.membership?.subscription_plan?.name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-slate-600 flex items-center justify-center">
                                            <span class="text-slate-300 text-sm">{{ payment.membership?.user?.name?.charAt(0).toUpperCase() }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-white">{{ payment.membership?.user?.name }}</div>
                                            <div class="text-sm text-slate-400">{{ payment.membership?.user?.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-white">IQD {{ payment.amount }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400 capitalize">
                                    {{ payment.payment_method?.replace('_', ' ') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                    {{ formatDate(payment.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="statusColors[payment.status]" class="px-2 py-1 rounded-full text-xs capitalize">
                                        {{ payment.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <Link :href="route('payments.show', payment.id)" class="text-slate-400 hover:text-white">View</Link>
                                    <button @click="deletePayment(payment)" class="text-red-400 hover:text-red-300">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="!payments.data?.length" class="p-6 text-center text-slate-400">
                        No payments found
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-slate-700" v-if="payments.links?.length > 3">
                        <div class="flex justify-center space-x-2">
                            <template v-for="link in payments.links" :key="link.label">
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
