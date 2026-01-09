<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    schedule: Object,
    courses: Array,
});

const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

const form = useForm({
    course_id: props.schedule.course_id,
    day_of_week: props.schedule.day_of_week,
    start_time: props.schedule.start_time,
    end_time: props.schedule.end_time,
    room: props.schedule.room || '',
    is_active: props.schedule.is_active,
});

const submit = () => {
    form.put(route('schedules.update', props.schedule.id));
};
</script>

<template>
    <Head title="Edit Schedule" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('schedules.index')" class="text-slate-400 hover:text-slate-300 mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Edit Schedule
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <div>
                            <InputLabel for="course_id" value="Course" />
                            <select id="course_id" v-model="form.course_id" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">Select Course</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.name }} ({{ course.trainer?.name || 'No trainer' }})
                                </option>
                            </select>
                            <InputError :message="form.errors.course_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="day_of_week" value="Day of Week" />
                            <select id="day_of_week" v-model="form.day_of_week" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">Select Day</option>
                                <option v-for="day in days" :key="day" :value="day" class="capitalize">
                                    {{ day.charAt(0).toUpperCase() + day.slice(1) }}
                                </option>
                            </select>
                            <InputError :message="form.errors.day_of_week" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="start_time" value="Start Time" />
                                <TextInput id="start_time" v-model="form.start_time" type="time" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.start_time" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="end_time" value="End Time" />
                                <TextInput id="end_time" v-model="form.end_time" type="time" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.end_time" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <InputLabel for="room" value="Room (Optional)" />
                            <TextInput id="room" v-model="form.room" type="text" class="mt-1 block w-full" placeholder="e.g., Room A, Studio 1" />
                            <InputError :message="form.errors.room" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="is_active" value="Status" />
                            <select id="is_active" v-model="form.is_active" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option :value="true">Active</option>
                                <option :value="false">Inactive</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-700">
                            <Link :href="route('schedules.index')" class="text-slate-400 hover:text-white">
                                Cancel
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Update Schedule
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
