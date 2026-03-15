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
    price_per_session: props.course.price_per_session || 0,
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
                <Link :href="route('courses.index')" class="mr-4 text-slate-400 hover:text-white">
                    ← Back
                </Link>
                <h2 class="text-xl font-semibold leading-tight text-white">
                    Edit Course: {{ course.name }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden border shadow-sm bg-slate-800 rounded-2xl border-slate-700">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <!-- Course Image -->
                        <div>
                            <InputLabel value="Course Image" class="text-slate-300" />
                            <div class="flex items-center mt-2 space-x-6">
                                <div class="flex items-center justify-center w-48 h-32 overflow-hidden bg-slate-700 rounded-xl">
                                    <img v-if="imagePreview" :src="imagePreview" class="object-cover w-full h-full" />
                                    <span v-else class="text-4xl">🏋️</span>
                                </div>
                                <input type="file" @change="handleImageChange" accept="image/*" class="text-sm text-slate-300" />
                            </div>
                            <InputError :message="form.errors.image" class="mt-2" />
                        </div>

                        <!-- Course Details -->
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <InputLabel for="name" value="Course Name" class="text-slate-300" />
                                <TextInput id="name" v-model="form.name" type="text" class="block w-full mt-1 text-white bg-slate-700 border-slate-600 placeholder-slate-400" required />
                                <InputError :message="form.errors.name" class="mt-2" />
                            </div>

                            <div class="md:col-span-2">
                                <InputLabel for="description" value="Description" class="text-slate-300" />
                                <textarea id="description" v-model="form.description" rows="4" class="block w-full mt-1 text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                                <InputError :message="form.errors.description" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="trainer_id" value="Trainer" class="text-slate-300" />
                                <select id="trainer_id" v-model="form.trainer_id" class="block w-full mt-1 text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select Trainer</option>
                                    <option v-for="trainer in trainers" :key="trainer.id" :value="trainer.id">
                                        {{ trainer.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.trainer_id" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="difficulty_level" value="Difficulty Level" class="text-slate-300" />
                                <select id="difficulty_level" v-model="form.difficulty_level" class="block w-full mt-1 text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="beginner">Beginner</option>
                                    <option value="intermediate">Intermediate</option>
                                    <option value="advanced">Advanced</option>
                                </select>
                                <InputError :message="form.errors.difficulty_level" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="max_members" value="Maximum Members" class="text-slate-300" />
                                <TextInput id="max_members" v-model="form.max_members" type="number" min="1" class="block w-full mt-1 text-white bg-slate-700 border-slate-600 placeholder-slate-400" required />
                                <InputError :message="form.errors.max_members" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="price_per_session" value="Price per Session (IQD)" class="text-slate-300" />
                                <input
                                    id="price_per_session"
                                    v-model="form.price_per_session"
                                    type="number"
                                    step="any"
                                    placeholder="Enter price"
                                    class="block w-full px-3 py-2 mt-1 text-white border shadow-sm rounded-xl bg-slate-700 border-slate-600 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                                />
                                <InputError :message="form.errors.price_per_session" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="is_active" value="Status" class="text-slate-300" />
                                <select id="is_active" v-model="form.is_active" class="block w-full mt-1 text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500">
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
