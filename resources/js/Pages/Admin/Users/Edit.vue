<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
    trainers: Array,
    subscriptionPlans: Array,
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
    phone: props.user.phone || '',
    address: props.user.address || '',
    date_of_birth: props.user.date_of_birth || '',
    gender: props.user.gender || '',
    emergency_contact: props.user.emergency_contact || '',
    medical_notes: props.user.medical_notes || '',
    trainer_id: props.user.trainer_id || '',
    subscription_plan_id: props.user.subscription_plan_id || '',
    role: props.user.roles?.[0]?.name || 'member',
    is_active: props.user.is_active,
});

const submit = () => {
    form.put(route('users.update', props.user.id));
};
</script>

<template>
    <Head title="Edit User" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('users.index')" class="text-slate-400 hover:text-white mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Edit User: {{ user.name }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <!-- Basic Information -->
                        <div class="border-b border-slate-700 pb-6">
                            <h3 class="text-lg font-medium text-white mb-4">Basic Information</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <InputLabel for="name" value="Full Name" />
                                    <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required />
                                    <InputError :message="form.errors.name" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="email" value="Email" />
                                    <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full" required />
                                    <InputError :message="form.errors.email" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="password" value="New Password (leave blank to keep current)" />
                                    <TextInput id="password" v-model="form.password" type="password" class="mt-1 block w-full" />
                                    <InputError :message="form.errors.password" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="password_confirmation" value="Confirm Password" />
                                    <TextInput id="password_confirmation" v-model="form.password_confirmation" type="password" class="mt-1 block w-full" />
                                </div>

                                <div>
                                    <InputLabel for="phone" value="Phone" />
                                    <TextInput id="phone" v-model="form.phone" type="text" class="mt-1 block w-full" />
                                    <InputError :message="form.errors.phone" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="role" value="Role" />
                                    <select id="role" v-model="form.role" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="member">Member</option>
                                        <option value="trainer">Trainer</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                    <InputError :message="form.errors.role" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="is_active" value="Status" />
                                    <select id="is_active" v-model="form.is_active" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option :value="true">Active</option>
                                        <option :value="false">Inactive</option>
                                    </select>
                                    <InputError :message="form.errors.is_active" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Personal Information -->
                        <div class="border-b border-slate-700 pb-6">
                            <h3 class="text-lg font-medium text-white mb-4">Personal Information</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <InputLabel for="date_of_birth" value="Date of Birth" />
                                    <TextInput id="date_of_birth" v-model="form.date_of_birth" type="date" class="mt-1 block w-full" />
                                    <InputError :message="form.errors.date_of_birth" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="gender" value="Gender" />
                                    <select id="gender" v-model="form.gender" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <InputError :message="form.errors.gender" class="mt-2" />
                                </div>

                                <div class="md:col-span-2">
                                    <InputLabel for="address" value="Address" />
                                    <TextInput id="address" v-model="form.address" type="text" class="mt-1 block w-full" />
                                    <InputError :message="form.errors.address" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="emergency_contact" value="Emergency Contact" />
                                    <TextInput id="emergency_contact" v-model="form.emergency_contact" type="text" class="mt-1 block w-full" />
                                    <InputError :message="form.errors.emergency_contact" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Membership Information (for members) -->
                        <div class="border-b border-slate-700 pb-6" v-if="form.role === 'member'">
                            <h3 class="text-lg font-medium text-white mb-4">Membership Information</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <InputLabel for="trainer_id" value="Assigned Trainer" />
                                    <select id="trainer_id" v-model="form.trainer_id" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">No Trainer Assigned</option>
                                        <option v-for="trainer in trainers" :key="trainer.id" :value="trainer.id">
                                            {{ trainer.name }}
                                        </option>
                                    </select>
                                    <InputError :message="form.errors.trainer_id" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="subscription_plan_id" value="Subscription Plan" />
                                    <select id="subscription_plan_id" v-model="form.subscription_plan_id" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">No Plan Selected</option>
                                        <option v-for="plan in subscriptionPlans" :key="plan.id" :value="plan.id">
                                            {{ plan.name }} - {{ plan.price }} IQD
                                        </option>
                                    </select>
                                    <InputError :message="form.errors.subscription_plan_id" class="mt-2" />
                                </div>

                                <div class="md:col-span-2">
                                    <InputLabel for="medical_notes" value="Medical Notes" />
                                    <textarea id="medical_notes" v-model="form.medical_notes" rows="3" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                    <InputError :message="form.errors.medical_notes" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <Link :href="route('users.index')" class="text-slate-400 hover:text-white">
                                Cancel
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Update User
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
