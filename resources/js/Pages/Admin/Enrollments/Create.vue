<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    users: Array,
    courses: Array,
});

const form = useForm({
    user_id: '',
    course_id: '',
    enrollment_date: new Date().toISOString().split('T')[0],
    status: 'active',
    notes: '',
});

const submit = () => {
    form.post(route('enrollments.store'));
};
</script>

<template>
    <Head title="Create Enrollment" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('enrollments.index')" class="text-slate-400 hover:text-white mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Create Enrollment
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
                            <InputLabel for="course_id" value="Course" />
                            <select id="course_id" v-model="form.course_id" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">Select Course</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.name }} - {{ course.trainer?.name }} ({{ course.current_members || 0 }}/{{ course.max_members }})
                                </option>
                            </select>
                            <InputError :message="form.errors.course_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="enrollment_date" value="Enrollment Date" />
                            <TextInput id="enrollment_date" v-model="form.enrollment_date" type="date" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.enrollment_date" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" />
                            <select id="status" v-model="form.status" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                            </select>
                            <InputError :message="form.errors.status" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="notes" value="Notes (Optional)" />
                            <textarea id="notes" v-model="form.notes" rows="3" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Any additional notes..."></textarea>
                            <InputError :message="form.errors.notes" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-700">
                            <Link :href="route('enrollments.index')" class="text-slate-400 hover:text-white">
                                Cancel
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Create Enrollment
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
