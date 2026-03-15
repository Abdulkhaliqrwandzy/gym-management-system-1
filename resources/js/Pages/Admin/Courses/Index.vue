<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    courses: Object,
    trainers: Array,
    filters: Object,
});
// filter for update
const search = ref(props.filters.search || '');
const trainerId = ref(props.filters.trainer_id || '');
const difficulty = ref(props.filters.difficulty || '');
const status = ref(props.filters.status || '');

const applyFilters = debounce(() => {
    router.get(route('courses.index'), {
        search: search.value,
        trainer_id: trainerId.value,
        difficulty: difficulty.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, trainerId, difficulty, status], applyFilters);

const deleteCourse = (course) => {
    if (confirm(`Are you sure you want to delete ${course.name}?`)) {
        router.delete(route('courses.destroy', course.id));
    }
};

const difficultyColors = {
    beginner: 'bg-emerald-500/20 text-emerald-400',
    intermediate: 'bg-amber-500/20 text-amber-400',
    advanced: 'bg-red-500/20 text-red-400',
};

</script>

<template>
    <Head title="Courses Management" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-white">
                    Courses Management
                </h2>
                <Link :href="route('courses.create')" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl">
                    Add New Course
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden border shadow-sm bg-slate-800 rounded-2xl border-slate-700">
                    <!-- Filters -->
                    <div class="p-6 border-b border-slate-700">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search courses..."
                                class="text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <select v-model="trainerId" class="text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Trainers</option>
                                <option v-for="trainer in trainers" :key="trainer.id" :value="trainer.id">
                                    {{ trainer.name }}
                                </option>
                            </select>
                            <select v-model="difficulty" class="text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Levels</option>
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                            <select v-model="status" class="text-white shadow-sm rounded-xl bg-slate-700 border-slate-600 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Grid -->
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                            <div v-for="course in courses.data" :key="course.id" class="overflow-hidden transition-shadow border bg-slate-800 border-slate-700 rounded-2xl hover:shadow-lg">
                                <div class="flex items-center justify-center h-40 bg-gradient-to-r from-indigo-500 to-purple-600">
                                    <img v-if="course.image" :src="`/storage/${course.image}`" class="object-cover w-full h-full" />
                                    <span v-else class="text-4xl">🏋️</span>
                                </div>
                                <div class="p-4">
                                    <div class="flex items-start justify-between mb-2">
                                        <h3 class="text-lg font-semibold text-white">{{ course.name }}</h3>
                                        <span :class="difficultyColors[course.difficulty_level]" class="px-2 py-1 text-xs capitalize rounded-full">
                                            {{ course.difficulty_level }}
                                        </span>
                                    </div>
                                    <p class="mb-2 text-sm text-slate-400">by {{ course.trainer?.name || 'Unknown' }}</p>

                                    <div class="space-y-1 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-slate-400">Enrolled</span>
                                            <span class="text-white">{{ course.current_members || 0 }}/{{ course.max_members }}</span>
                                        </div>
                                        <div class="flex justify-between" v-if="course.price_per_session">
                                            <span class="text-slate-400">Price/Session</span>
                                            <span class="text-white">{{ course.price_per_session }} IQD</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between mt-4">
                                        <span :class="course.is_active ? 'text-green-400' : 'text-red-400'" class="text-sm">
                                            {{ course.is_active ? '● Active' : '● Inactive' }}
                                        </span>
                                        <div class="flex space-x-2">
                                            <Link :href="route('courses.show', course.id)" class="text-sm text-slate-400 hover:text-white">View</Link>
                                            <Link :href="route('courses.edit', course.id)" class="text-sm text-indigo-400 hover:text-indigo-300">Edit</Link>
                                            <button @click="deleteCourse(course)" class="text-sm text-red-400 hover:text-red-300">Delete</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="!courses.data?.length" class="py-12 text-center text-slate-400">
                            No courses found
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-slate-700" v-if="courses.links?.length > 3">
                        <div class="flex justify-center space-x-2">
                            <template v-for="link in courses.links" :key="link.label">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    v-html="link.label"
                                    :class="{ 'bg-indigo-600 text-white': link.active, 'bg-slate-700 text-slate-300': !link.active }"
                                    class="px-3 py-1 text-sm border border-slate-600 rounded-xl"
                                />
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
