<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    course: Object,
    trainers: Array,
});

const form = useForm({
    name: props.course.name,
    description: props.course.description,
    trainer_id: props.course.trainer_id,
    max_members: props.course.max_members,
    price_per_session: props.course.price_per_session || '',
    difficulty_level: props.course.difficulty_level,
    image: null,
    is_active: props.course.is_active,
});

const imagePreview = ref(props.course.image ? `/storage/${props.course.image}` : null);

const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('courses.update', props.course.id), {
        _method: 'PUT',
    });
};
</script>

<template>
    <Head title="Edit Course" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('courses.index')" class="text-slate-400 hover:text-white mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Edit Course: {{ course.name }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <!-- Course Image -->
                        <div>
                            <InputLabel value="Course Image" class="text-slate-300" />
                            <div class="mt-2 flex items-center space-x-6">
                                <div class="h-32 w-48 bg-slate-700 rounded-xl flex items-center justify-center overflow-hidden">
                                    <img v-if="imagePreview" :src="imagePreview" class="h-full w-full object-cover" />
                                    <span v-else class="text-4xl">🏋️</span>
                                </div>
                                <input type="file" @change="handleImageChange" accept="image/*" class="text-sm text-slate-300" />
                            </div>
                            <InputError :message="form.errors.image" class="mt-2" />
                        </div>

                        <!-- Course Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <InputLabel for="name" value="Course Name" class="text-slate-300" />
                                <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full bg-slate-700 border-slate-600 text-white placeholder-slate-400" required />
                                <InputError :message="form.errors.name" class="mt-2" />
                            </div>

                            <div class="md:col-span-2">
                                <InputLabel for="description" value="Description" class="text-slate-300" />
                                <textarea id="description" v-model="form.description" rows="4" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                                <InputError :message="form.errors.description" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="trainer_id" value="Trainer" class="text-slate-300" />
                                <select id="trainer_id" v-model="form.trainer_id" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select Trainer</option>
                                    <option v-for="trainer in trainers" :key="trainer.id" :value="trainer.id">
                                        {{ trainer.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.trainer_id" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="difficulty_level" value="Difficulty Level" class="text-slate-300" />
                                <select id="difficulty_level" v-model="form.difficulty_level" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="beginner">Beginner</option>
                                    <option value="intermediate">Intermediate</option>
                                    <option value="advanced">Advanced</option>
                                </select>
                                <InputError :message="form.errors.difficulty_level" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="max_members" value="Maximum Members" class="text-slate-300" />
                                <TextInput id="max_members" v-model="form.max_members" type="number" min="1" class="mt-1 block w-full bg-slate-700 border-slate-600 text-white placeholder-slate-400" required />
                                <InputError :message="form.errors.max_members" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="price_per_session" value="Price per Session ($)" class="text-slate-300" />
                                <TextInput id="price_per_session" v-model="form.price_per_session" type="number" min="0" step="0.01" class="mt-1 block w-full bg-slate-700 border-slate-600 text-white placeholder-slate-400" />
                                <InputError :message="form.errors.price_per_session" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="is_active" value="Status" class="text-slate-300" />
                                <select id="is_active" v-model="form.is_active" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option :value="true">Active</option>
                                    <option :value="false">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-700">
                            <Link :href="route('courses.index')" class="text-slate-400 hover:text-white">
                                Cancel
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Update Course
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
