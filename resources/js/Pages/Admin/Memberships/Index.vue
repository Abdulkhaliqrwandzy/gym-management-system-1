<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    memberships: Object,
    plans: Array,
    filters: Object,
});

const search = ref(props.filters.search || '');
const planId = ref(props.filters.plan_id || '');
const status = ref(props.filters.status || '');

const applyFilters = debounce(() => {
    router.get(route('memberships.index'), {
        search: search.value,
        plan_id: planId.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, planId, status], applyFilters);

const deleteMembership = (membership) => {
    if (confirm('Are you sure you want to delete this membership?')) {
        router.delete(route('memberships.destroy', membership.id));
    }
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString();
};

const getDaysRemaining = (endDate) => {
    const end = new Date(endDate);
    const today = new Date();
    const diff = Math.ceil((end - today) / (1000 * 60 * 60 * 24));
    return diff;
};

const statusColors = {
    active: 'bg-green-500/20 text-green-400',
    expired: 'bg-red-500/20 text-red-400',
    cancelled: 'bg-slate-500/20 text-slate-400',
    pending: 'bg-yellow-500/20 text-yellow-400',
};
</script>

<template>
    <Head title="Memberships Management" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Memberships Management
                </h2>
                <Link :href="route('memberships.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Add New Membership
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="text-2xl font-bold text-white">{{ memberships.total || 0 }}</div>
                        <div class="text-sm text-slate-400">Total Memberships</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="text-2xl font-bold text-green-400">{{ memberships.data?.filter(m => m.status === 'active').length || 0 }}</div>
                        <div class="text-sm text-slate-400">Active</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="text-2xl font-bold text-yellow-400">{{ memberships.data?.filter(m => getDaysRemaining(m.end_date) <= 7 && getDaysRemaining(m.end_date) > 0).length || 0 }}</div>
                        <div class="text-sm text-slate-400">Expiring Soon</div>
                    </div>
                    <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="text-2xl font-bold text-red-400">{{ memberships.data?.filter(m => m.status === 'expired').length || 0 }}</div>
                        <div class="text-sm text-slate-400">Expired</div>
                    </div>
                </div>

                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-xl">
                    <!-- Filters -->
                    <div class="p-6 border-b border-slate-700">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search by member name..."
                                class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <select v-model="planId" class="rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Plans</option>
                                <option v-for="plan in plans" :key="plan.id" :value="plan.id">
                                    {{ plan.name }}
                                </option>
                            </select>
                            <select v-model="status" class="rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="expired">Expired</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>

                    <!-- Table -->
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Plan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Period</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Days Left</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-400 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-slate-800 divide-y divide-slate-700">
                            <tr v-for="membership in memberships.data" :key="membership.id" class="hover:bg-slate-700/50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-full bg-slate-600 flex items-center justify-center">
                                            <span class="text-slate-300">{{ membership.user?.name?.charAt(0).toUpperCase() }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-white">{{ membership.user?.name }}</div>
                                            <div class="text-sm text-slate-400">{{ membership.user?.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-white">{{ membership.subscription_plan?.name }}</div>
                                    <div class="text-sm text-slate-400">{{ membership.subscription_plan?.price }} IQD</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                    <div>{{ formatDate(membership.start_date) }}</div>
                                    <div>to {{ formatDate(membership.end_date) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="{
                                            'text-green-600': getDaysRemaining(membership.end_date) > 7,
                                            'text-yellow-600': getDaysRemaining(membership.end_date) <= 7 && getDaysRemaining(membership.end_date) > 0,
                                            'text-red-600': getDaysRemaining(membership.end_date) <= 0,
                                        }"
                                        class="text-sm font-medium"
                                    >
                                        {{ getDaysRemaining(membership.end_date) > 0 ? getDaysRemaining(membership.end_date) + ' days' : 'Expired' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="statusColors[membership.status]" class="px-2 py-1 rounded-full text-xs capitalize">
                                        {{ membership.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <Link :href="route('memberships.show', membership.id)" class="text-slate-400 hover:text-white">View</Link>
                                    <Link :href="route('memberships.edit', membership.id)" class="text-indigo-400 hover:text-indigo-300">Edit</Link>
                                    <button @click="deleteMembership(membership)" class="text-red-400 hover:text-red-300">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="!memberships.data?.length" class="p-6 text-center text-slate-400">
                        No memberships found
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-slate-700" v-if="memberships.links?.length > 3">
                        <div class="flex justify-center space-x-2">
                            <template v-for="link in memberships.links" :key="link.label">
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
