<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    plans: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

const applyFilters = debounce(() => {
    router.get(route('subscription-plans.index'), {
        search: search.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, status], applyFilters);

const deletePlan = (plan) => {
    if (confirm(`Are you sure you want to delete ${plan.name}?`)) {
        router.delete(route('subscription-plans.destroy', plan.id));
    }
};
</script>

<template>
    <Head title="Subscription Plans" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Subscription Plans
                </h2>
                <Link :href="route('subscription-plans.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Add New Plan
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Filters -->
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl mb-6">
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search plans..."
                                class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <select v-model="status" class="rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Plans Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="plan in plans.data" :key="plan.id" class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl relative">
                        <div v-if="plan.is_popular" class="absolute top-0 right-0 bg-amber-500 text-white text-xs px-3 py-1 rounded-bl-xl font-semibold">
                            Popular
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-white">{{ plan.name }}</h3>
                            <p class="text-slate-400 text-sm mt-1">{{ plan.description }}</p>

                            <div class="mt-4">
                                <span class="text-3xl font-bold text-white">{{ plan.price }} IQD</span>
                                <span class="text-slate-400">/{{ plan.duration_months }} month{{ plan.duration_months > 1 ? 's' : '' }}</span>
                            </div>

                            <div class="mt-6 space-y-3">
                                <div v-if="plan.features" class="space-y-2">
                                    <div v-for="(feature, index) in plan.features" :key="index" class="flex items-center text-sm text-slate-300">
                                        <svg class="h-4 w-4 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        {{ feature }}
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t border-slate-700">
                                <div class="flex items-center justify-between mb-4">
                                    <span :class="plan.is_active ? 'text-green-400' : 'text-red-400'" class="text-sm">
                                        {{ plan.is_active ? '● Active' : '● Inactive' }}
                                    </span>
                                    <span class="text-slate-400 text-sm">{{ plan.memberships_count || 0 }} subscribers</span>
                                </div>
                                <div class="flex space-x-2">
                                    <Link :href="route('subscription-plans.edit', plan.id)" class="flex-1 text-center bg-slate-700 hover:bg-slate-600 text-white py-2 px-4 rounded-xl text-sm font-medium">
                                        Edit
                                    </Link>
                                    <button @click="deletePlan(plan)" class="text-red-400 hover:text-red-300 py-2 px-4 text-sm font-medium">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="!plans.data?.length" class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl p-12 text-center text-slate-400">
                    No subscription plans found
                </div>

                <!-- Pagination -->
                <div class="mt-6 flex justify-center" v-if="plans.links?.length > 3">
                    <div class="flex space-x-2">
                        <template v-for="link in plans.links" :key="link.label">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                :class="{ 'bg-indigo-600 text-white': link.active, 'bg-slate-700 text-slate-300': !link.active }"
                                class="px-3 py-1 border border-slate-600 rounded-xl text-sm hover:bg-slate-600"
                            />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
