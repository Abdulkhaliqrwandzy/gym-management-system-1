<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    courses: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const difficulty = ref(props.filters.difficulty || '');

const applyFilters = debounce(() => {
    router.get(route('courses.browse'), {
        search: search.value,
        difficulty: difficulty.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, difficulty], applyFilters);

const difficultyColors = {
    beginner: 'bg-green-900/50 text-green-400',
    intermediate: 'bg-yellow-900/50 text-yellow-400',
    advanced: 'bg-red-900/50 text-red-400',
};
</script>

<template>
    <Head title="Browse Courses - Gym Management" />

    <div class="min-h-screen bg-slate-900">
        <!-- Header -->
        <nav class="bg-slate-800 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <Link href="/" class="text-xl font-bold text-white">💪 Fit4Life</Link>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Language Switcher -->
                        <div class="flex items-center space-x-1">
                            <a href="/language/en" class="px-2 py-1 text-xs rounded bg-slate-700 text-slate-300 hover:bg-slate-600">EN</a>
                            <a href="/language/ar" class="px-2 py-1 text-xs rounded bg-slate-700 text-slate-300 hover:bg-slate-600">AR</a>
                            <a href="/language/ku" class="px-2 py-1 text-xs rounded bg-slate-700 text-slate-300 hover:bg-slate-600">KU</a>
                        </div>
                        <Link :href="route('pricing')" class="text-slate-400 hover:text-white">Pricing</Link>
                        <Link :href="route('login')" class="text-slate-400 hover:text-white">Login</Link>
                        <Link :href="route('register')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">Sign Up</Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl font-bold mb-4">Our Courses</h1>
                <p class="text-xl opacity-80">Discover classes that fit your fitness goals</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Filters -->
            <div class="bg-slate-800 rounded-2xl shadow-sm p-6 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search courses..."
                        class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <select v-model="difficulty" class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All Levels</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
            </div>

            <!-- Courses Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="course in courses.data" :key="course.id" class="bg-slate-800 rounded-2xl shadow-sm overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="h-48 bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                        <img v-if="course.image" :src="`/storage/${course.image}`" class="h-full w-full object-cover" />
                        <span v-else class="text-6xl">🏋️</span>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-semibold text-white">{{ course.name }}</h3>
                            <span :class="difficultyColors[course.difficulty_level]" class="px-2 py-1 rounded-full text-xs capitalize">
                                {{ course.difficulty_level }}
                            </span>
                        </div>
                        <p class="text-slate-400 mb-2">by {{ course.trainer?.name }}</p>
                        <p class="text-slate-400 text-sm line-clamp-2">{{ course.description }}</p>

                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-sm text-slate-400">
                                {{ course.max_members - (course.current_members || 0) }} spots left
                            </div>
                            <div v-if="course.price_per_session" class="text-lg font-semibold text-white">
                                {{ course.price_per_session }} IQD/session
                            </div>
                            <div v-else class="text-lg font-semibold text-green-400">
                                Free
                            </div>
                        </div>

                        <Link :href="route('register')" class="mt-4 block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-xl text-sm font-medium">
                            Join Now
                        </Link>
                    </div>
                </div>
            </div>

            <div v-if="!courses.data?.length" class="text-center py-12 text-slate-400">
                No courses found
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center" v-if="courses.links?.length > 3">
                <div class="flex space-x-2">
                    <template v-for="link in courses.links" :key="link.label">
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

        <!-- CTA -->
        <div class="bg-indigo-600 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold mb-4">Ready to Start Your Fitness Journey?</h2>
                <p class="text-xl opacity-80 mb-8">Join today and get access to all our courses and facilities</p>
                <Link :href="route('pricing')" class="inline-block bg-white text-indigo-600 px-8 py-3 rounded-xl font-medium hover:bg-slate-100">
                    View Membership Plans
                </Link>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-slate-950 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-slate-400">© 2026 Fit4Life. All rights reserved.</p>
            </div>
        </footer>
    </div>
</template>
