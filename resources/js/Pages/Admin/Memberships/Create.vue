<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    users: Array,
    plans: Array,
});

const form = useForm({
    user_id: '',
    subscription_plan_id: '',
    start_date: new Date().toISOString().split('T')[0],
    status: 'active',
});

const selectedPlan = computed(() => {
    return props.plans.find(p => p.id == form.subscription_plan_id);
});

const calculatedEndDate = computed(() => {
    if (!selectedPlan.value || !form.start_date) return '';
    const start = new Date(form.start_date);
    start.setMonth(start.getMonth() + selectedPlan.value.duration_months);
    return start.toISOString().split('T')[0];
});

const submit = () => {
    form.transform((data) => ({
        ...data,
        end_date: calculatedEndDate.value,
    })).post(route('memberships.store'));
};
</script>

<template>
    <Head title="Create Membership" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('memberships.index')" class="mr-4 text-slate-400 hover:text-white">
                    ← Back
                </Link>
                <h2 class="text-xl font-semibold leading-tight text-white">
                    Create New Membership
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow-sm bg-slate-800 rounded-xl">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <div>
                            <InputLabel for="user_id" value="Member" />
                            <select id="user_id" v-model="form.user_id" class="block w-full mt-1 text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">Select Member</option>
                                <option v-for="user in users" :key="user.id" :value="user.id">
                                    {{ user.name }} ({{ user.email }})
                                </option>
                            </select>
                            <InputError :message="form.errors.user_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="subscription_plan_id" value="Subscription Plan" />
                            <select id="subscription_plan_id" v-model="form.subscription_plan_id" class="block w-full mt-1 text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">Select Plan</option>
                                <option v-for="plan in plans" :key="plan.id" :value="plan.id">
                                    {{ plan.name }} - {{ plan.price }} IQD/{{ plan.duration_months }} month(s)
                                </option>
                            </select>
                            <InputError :message="form.errors.subscription_plan_id" class="mt-2" />
                        </div>

                        <!-- Plan Preview -->
                        <div v-if="selectedPlan" class="p-4 bg-slate-700 rounded-xl">
                            <h4 class="font-medium text-white">Selected Plan: {{ selectedPlan.name }}</h4>
                            <p class="mt-1 text-sm text-slate-400">{{ selectedPlan.description }}</p>
                            <div class="flex justify-between mt-3 text-sm">
                                <span class="text-slate-300">Price:</span>
                                <span class="font-medium text-white">{{ selectedPlan.price }} IQD</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-300">Duration:</span>
                                <span class="font-medium text-white">{{ selectedPlan.duration_months }} month(s)</span>
                            </div>
                            <div v-if="selectedPlan.features?.length" class="mt-3">
                                <span class="text-sm text-slate-300">Features:</span>
                                <ul class="mt-1 text-sm text-slate-400">
                                    <li v-for="(feature, idx) in selectedPlan.features" :key="idx" class="flex items-center">
                                        <span class="mr-1 text-green-400">✓</span> {{ feature }}
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="start_date" value="Start Date" />
                                <TextInput id="start_date" v-model="form.start_date" type="date" class="block w-full mt-1" required />
                                <InputError :message="form.errors.start_date" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel value="End Date (Auto-calculated)" />
                                <TextInput :value="calculatedEndDate" type="date" class="block w-full mt-1 bg-slate-600 text-slate-300" disabled />
                            </div>
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" />
                            <select id="status" v-model="form.status" class="block w-full mt-1 text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                            </select>
                            <InputError :message="form.errors.status" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-700">
                            <Link :href="route('memberships.index')" class="text-slate-400 hover:text-white">
                                Cancel
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Create Membership
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
