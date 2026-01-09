<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    attendance: Object,
    users: Array,
});

const form = useForm({
    user_id: props.attendance.user_id,
    date: props.attendance.date,
    check_in_time: props.attendance.check_in_time,
    check_out_time: props.attendance.check_out_time || '',
    notes: props.attendance.notes || '',
});

const submit = () => {
    form.put(route('attendance.update', props.attendance.id));
};
</script>

<template>
    <Head title="Edit Attendance" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('attendance.index')" class="text-slate-400 hover:text-white mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Edit Attendance
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <div>
                            <InputLabel for="user_id" value="Member" />
                            <select id="user_id" v-model="form.user_id" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">Select Member</option>
                                <option v-for="user in users" :key="user.id" :value="user.id">
                                    {{ user.name }} ({{ user.email }})
                                </option>
                            </select>
                            <InputError :message="form.errors.user_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="date" value="Date" />
                            <TextInput id="date" v-model="form.date" type="date" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.date" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="check_in_time" value="Check In Time" />
                                <TextInput id="check_in_time" v-model="form.check_in_time" type="time" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.check_in_time" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="check_out_time" value="Check Out Time (Optional)" />
                                <TextInput id="check_out_time" v-model="form.check_out_time" type="time" class="mt-1 block w-full" />
                                <InputError :message="form.errors.check_out_time" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <InputLabel for="notes" value="Notes (Optional)" />
                            <textarea id="notes" v-model="form.notes" rows="3" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Any additional notes..."></textarea>
                            <InputError :message="form.errors.notes" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-700">
                            <Link :href="route('attendance.index')" class="text-slate-400 hover:text-white">
                                Cancel
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Update Attendance
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
