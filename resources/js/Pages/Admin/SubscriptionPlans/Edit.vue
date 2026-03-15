<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    plan: Object,
});

const form = useForm({
    name: props.plan.name,
    description: props.plan.description || '',
    price: props.plan.price,
    duration_months: props.plan.duration_months,
    features: props.plan.features?.length ? props.plan.features : [''],
    is_active: props.plan.is_active,
    is_popular: props.plan.is_popular || false,
});

const addFeature = () => {
    form.features.push('');
};

const removeFeature = (index) => {
    form.features.splice(index, 1);
};

const submit = () => {
    form.put(route('subscription-plans.update', props.plan.id));
};
</script>

<template>
    <Head title="Edit Subscription Plan" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('subscription-plans.index')" class="text-slate-400 hover:text-slate-300 mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Edit Plan: {{ plan.name }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <div>
                            <InputLabel for="name" value="Plan Name" />
                            <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required placeholder="e.g., Basic, Premium, VIP" />
                            <InputError :message="form.errors.name" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="description" value="Description" />
                            <textarea id="description" v-model="form.description" rows="3" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Brief description of this plan"></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="price" value="Price (IQD)" />
                                <TextInput id="price" v-model="form.price" type="number" min="0" step="0.01" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.price" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="duration_months" value="Duration (months)" />
                                <select id="duration_months" v-model="form.duration_months" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option :value="1">1 Month</option>
                                    <option :value="3">3 Months</option>
                                    <option :value="6">6 Months</option>
                                    <option :value="12">12 Months</option>
                                </select>
                                <InputError :message="form.errors.duration_months" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <InputLabel value="Features" />
                            <div class="mt-2 space-y-2">
                                <div v-for="(feature, index) in form.features" :key="index" class="flex gap-2">
                                    <TextInput v-model="form.features[index]" type="text" class="flex-1" placeholder="Feature description" />
                                    <button type="button" @click="removeFeature(index)" v-if="form.features.length > 1" class="text-red-600 hover:text-red-900 px-2">
                                        ✕
                                    </button>
                                </div>
                            </div>
                            <button type="button" @click="addFeature" class="mt-2 text-indigo-400 hover:text-indigo-300 text-sm">
                                + Add Feature
                            </button>
                            <InputError :message="form.errors.features" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="is_active" value="Status" />
                                <select id="is_active" v-model="form.is_active" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option :value="true">Active</option>
                                    <option :value="false">Inactive</option>
                                </select>
                            </div>

                            <div>
                                <InputLabel for="is_popular" value="Mark as Popular" />
                                <select id="is_popular" v-model="form.is_popular" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option :value="false">No</option>
                                    <option :value="true">Yes</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-700">
                            <Link :href="route('subscription-plans.index')" class="text-slate-400 hover:text-white">
                                Cancel
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Update Plan
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
