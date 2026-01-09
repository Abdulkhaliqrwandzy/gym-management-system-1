<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    trainers: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

const applyFilters = debounce(() => {
    router.get(route('trainers.index'), {
        search: search.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, status], applyFilters);

const deleteTrainer = (trainer) => {
    if (confirm(`Are you sure you want to delete ${trainer.name}?`)) {
        router.delete(route('trainers.destroy', trainer.id));
    }
};
</script>

<template>
    <Head title="Trainers Management" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Trainers Management
                </h2>
                <Link :href="route('trainers.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Add New Trainer
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                    <!-- Filters -->
                    <div class="p-6 border-b border-slate-700">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search trainers..."
                                class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <select v-model="status" class="rounded-xl bg-slate-700 border-slate-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Grid -->
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div v-for="trainer in trainers.data" :key="trainer.id" class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden hover:shadow-lg hover:shadow-slate-900/50 transition-shadow">
                                <div class="p-6">
                                    <div class="flex items-center">
                                        <div class="h-16 w-16 rounded-full bg-slate-600 flex items-center justify-center flex-shrink-0">
                                            <img v-if="trainer.image" :src="`/storage/${trainer.image}`" class="h-16 w-16 rounded-full object-cover" />
                                            <span v-else class="text-2xl text-slate-400 font-medium">{{ trainer.name.charAt(0).toUpperCase() }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <h3 class="text-lg font-semibold text-white">{{ trainer.name }}</h3>
                                            <p class="text-sm text-slate-400">{{ trainer.specialty }}</p>
                                        </div>
                                    </div>

                                    <div class="mt-4 space-y-2">
                                        <div class="flex justify-between text-sm">
                                            <span class="text-slate-400">Experience</span>
                                            <span class="text-white">{{ trainer.experience_years }} years</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-slate-400">Courses</span>
                                            <span class="text-white">{{ trainer.courses_count }}</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-slate-400">Members</span>
                                            <span class="text-white">{{ trainer.users_count }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-4 flex items-center justify-between">
                                        <span :class="trainer.is_active ? 'text-green-400' : 'text-red-400'" class="text-sm">
                                            {{ trainer.is_active ? '● Active' : '● Inactive' }}
                                        </span>
                                        <div class="flex space-x-2">
                                            <Link :href="route('trainers.show', trainer.id)" class="text-slate-400 hover:text-white text-sm">View</Link>
                                            <Link :href="route('trainers.edit', trainer.id)" class="text-indigo-400 hover:text-indigo-300 text-sm">Edit</Link>
                                            <button @click="deleteTrainer(trainer)" class="text-red-400 hover:text-red-300 text-sm">Delete</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="!trainers.data?.length" class="text-center py-12 text-slate-400">
                            No trainers found
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-slate-700" v-if="trainers.links?.length > 3">
                        <div class="flex justify-center space-x-2">
                            <template v-for="link in trainers.links" :key="link.label">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    v-html="link.label"
                                    :class="{ 'bg-indigo-600 text-white': link.active, 'bg-slate-700 text-slate-300': !link.active }"
                                    class="px-3 py-1 border border-slate-600 rounded-xl text-sm"
                                />
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
