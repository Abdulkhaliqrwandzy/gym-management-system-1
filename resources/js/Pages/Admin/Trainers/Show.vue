<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    trainer: Object,
});
</script>

<template>
    <Head :title="`Trainer: ${trainer.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <Link :href="route('trainers.index')" class="text-slate-400 hover:text-white mr-4">
                        ← Back
                    </Link>
                    <h2 class="font-semibold text-xl text-white leading-tight">
                        Trainer Details
                    </h2>
                </div>
                <Link :href="route('trainers.edit', trainer.id)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Edit Trainer
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Trainer Info Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700 p-6">
                            <div class="flex flex-col items-center">
                                <div class="h-32 w-32 rounded-full bg-slate-600 flex items-center justify-center overflow-hidden mb-4">
                                    <img v-if="trainer.image" :src="`/storage/${trainer.image}`" class="h-32 w-32 object-cover" />
                                    <span v-else class="text-4xl text-slate-400 font-medium">{{ trainer.name.charAt(0).toUpperCase() }}</span>
                                </div>
                                <h3 class="text-xl font-semibold text-white">{{ trainer.name }}</h3>
                                <p class="text-indigo-400">{{ trainer.specialty }}</p>
                                <span :class="trainer.is_active ? 'text-green-600' : 'text-red-600'" class="mt-2 text-sm">
                                    {{ trainer.is_active ? '● Active' : '● Inactive' }}
                                </span>
                            </div>

                            <div class="mt-6 space-y-4 border-t border-slate-700 pt-6">
                                <div>
                                    <span class="text-slate-400 text-sm">Email</span>
                                    <p class="text-white">{{ trainer.email }}</p>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Phone</span>
                                    <p class="text-white">{{ trainer.phone }}</p>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Experience</span>
                                    <p class="text-white">{{ trainer.experience_years }} years</p>
                                </div>
                            </div>

                            <div class="mt-6 border-t border-slate-700 pt-6" v-if="trainer.certifications?.length">
                                <span class="text-slate-400 text-sm">Certifications</span>
                                <div class="flex flex-wrap gap-2 mt-2">
                                    <span v-for="cert in trainer.certifications" :key="cert" class="px-2 py-1 bg-indigo-900 text-indigo-200 text-xs rounded-full">
                                        {{ cert }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-6 border-t border-slate-700 pt-6" v-if="trainer.bio">
                                <span class="text-slate-400 text-sm">Bio</span>
                                <p class="text-white mt-1">{{ trainer.bio }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Courses -->
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                            <div class="p-6 border-b border-slate-700">
                                <h3 class="text-lg font-semibold text-white">Courses ({{ trainer.courses?.length || 0 }})</h3>
                            </div>
                            <div class="divide-y divide-slate-700">
                                <div v-for="course in trainer.courses" :key="course.id" class="p-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-medium text-white">{{ course.name }}</h4>
                                            <p class="text-sm text-slate-400">{{ course.difficulty_level }} • Max {{ course.max_members }} members</p>
                                        </div>
                                        <span :class="course.is_active ? 'bg-green-900 text-green-200' : 'bg-slate-700 text-slate-300'" class="px-2 py-1 rounded-full text-xs">
                                            {{ course.is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <div class="mt-2 flex flex-wrap gap-2" v-if="course.schedules?.length">
                                        <span v-for="schedule in course.schedules" :key="schedule.id" class="text-xs bg-slate-700 text-slate-300 px-2 py-1 rounded-xl">
                                            {{ schedule.day_of_week }} {{ schedule.start_time }} - {{ schedule.end_time }}
                                        </span>
                                    </div>
                                </div>
                                <div v-if="!trainer.courses?.length" class="p-4 text-slate-400 text-center">
                                    No courses assigned
                                </div>
                            </div>
                        </div>

                        <!-- Members -->
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                            <div class="p-6 border-b border-slate-700">
                                <h3 class="text-lg font-semibold text-white">Assigned Members</h3>
                            </div>
                            <div class="divide-y divide-slate-700">
                                <div v-for="user in trainer.users" :key="user.id" class="p-4 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-full bg-slate-600 flex items-center justify-center">
                                            <span class="text-slate-300">{{ user.name.charAt(0).toUpperCase() }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-white">{{ user.name }}</div>
                                            <div class="text-sm text-slate-400">{{ user.email }}</div>
                                        </div>
                                    </div>
                                    <Link :href="route('users.show', user.id)" class="text-indigo-400 hover:text-indigo-300 text-sm">
                                        View
                                    </Link>
                                </div>
                                <div v-if="!trainer.users?.length" class="p-4 text-slate-400 text-center">
                                    No members assigned
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
