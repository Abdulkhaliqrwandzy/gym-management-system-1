<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    trainer: Object,
});

const form = useForm({
    name: props.trainer.name,
    email: props.trainer.email,
    phone: props.trainer.phone,
    specialty: props.trainer.specialty,
    experience_years: props.trainer.experience_years,
    bio: props.trainer.bio || '',
    certifications: props.trainer.certifications || [],
    image: null,
    is_active: props.trainer.is_active,
});

const newCertification = ref('');
const imagePreview = ref(props.trainer.image ? `/storage/${props.trainer.image}` : null);

const addCertification = () => {
    if (newCertification.value.trim()) {
        form.certifications.push(newCertification.value.trim());
        newCertification.value = '';
    }
};

const removeCertification = (index) => {
    form.certifications.splice(index, 1);
};

const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('trainers.update', props.trainer.id), {
        _method: 'PUT',
    });
};
</script>

<template>
    <Head title="Edit Trainer" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('trainers.index')" class="text-slate-400 hover:text-white mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Edit Trainer: {{ trainer.name }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <!-- Profile Image -->
                        <div class="flex items-center space-x-6">
                            <div class="h-24 w-24 rounded-full bg-slate-600 flex items-center justify-center overflow-hidden">
                                <img v-if="imagePreview" :src="imagePreview" class="h-24 w-24 object-cover" />
                                <span v-else class="text-3xl text-slate-400">{{ trainer.name.charAt(0).toUpperCase() }}</span>
                            </div>
                            <div>
                                <InputLabel value="Profile Image" />
                                <input type="file" @change="handleImageChange" accept="image/*" class="mt-1 text-sm" />
                                <InputError :message="form.errors.image" class="mt-2" />
                            </div>
                        </div>

                        <!-- Basic Information -->
                        <div class="border-t border-slate-700 pt-6">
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
                                    <InputLabel for="phone" value="Phone" />
                                    <TextInput id="phone" v-model="form.phone" type="text" class="mt-1 block w-full" required />
                                    <InputError :message="form.errors.phone" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="specialty" value="Specialty" />
                                    <TextInput id="specialty" v-model="form.specialty" type="text" class="mt-1 block w-full" required />
                                    <InputError :message="form.errors.specialty" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="experience_years" value="Years of Experience" />
                                    <TextInput id="experience_years" v-model="form.experience_years" type="number" min="0" class="mt-1 block w-full" required />
                                    <InputError :message="form.errors.experience_years" class="mt-2" />
                                </div>

                                <div>
                                    <InputLabel for="is_active" value="Status" />
                                    <select id="is_active" v-model="form.is_active" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option :value="true">Active</option>
                                        <option :value="false">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-6">
                                <InputLabel for="bio" value="Bio" />
                                <textarea id="bio" v-model="form.bio" rows="4" class="mt-1 block w-full rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                <InputError :message="form.errors.bio" class="mt-2" />
                            </div>
                        </div>

                        <!-- Certifications -->
                        <div class="border-t border-slate-700 pt-6">
                            <h3 class="text-lg font-medium text-white mb-4">Certifications</h3>

                            <div class="flex space-x-2 mb-4">
                                <TextInput v-model="newCertification" type="text" class="flex-1" placeholder="Add certification..." @keyup.enter="addCertification" />
                                <button type="button" @click="addCertification" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 rounded-xl text-sm text-white">Add</button>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <span v-for="(cert, index) in form.certifications" :key="index" class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-indigo-900 text-indigo-200">
                                    {{ cert }}
                                    <button type="button" @click="removeCertification(index)" class="ml-2 text-indigo-400 hover:text-indigo-300">&times;</button>
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-700">
                            <Link :href="route('trainers.index')" class="text-slate-400 hover:text-white">
                                Cancel
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Update Trainer
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
