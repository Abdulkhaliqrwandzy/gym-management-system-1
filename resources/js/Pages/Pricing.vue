<script setup>
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    plans: Array,
});
</script>

<template>
    <Head title="Pricing - Gym Management" />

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
                        <Link :href="route('login')" class="text-slate-400 hover:text-white">Login</Link>
                        <Link :href="route('register')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">Sign Up</Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Choose Your Plan</h1>
                <p class="text-xl opacity-80">Start your fitness journey today with our flexible membership options</p>
            </div>
        </div>

        <!-- Pricing Cards -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div v-for="plan in plans" :key="plan.id" class="bg-slate-800 rounded-2xl shadow-lg overflow-hidden relative transform transition-transform hover:scale-105 border border-slate-700" :class="{ 'ring-2 ring-indigo-500': plan.is_popular }">
                    <div v-if="plan.is_popular" class="absolute top-0 right-0 bg-indigo-500 text-white text-xs px-4 py-1 rounded-bl-xl font-semibold">
                        Most Popular
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-white">{{ plan.name }}</h3>
                        <p class="text-slate-400 mt-2">{{ plan.description }}</p>

                        <div class="mt-6">
                            <span class="text-4xl font-bold text-white">{{ plan.price }} IQD</span>
                            <span class="text-slate-400">/{{ plan.duration_months }} month{{ plan.duration_months > 1 ? 's' : '' }}</span>
                        </div>

                        <ul class="mt-8 space-y-4">
                            <li v-for="(feature, idx) in plan.features" :key="idx" class="flex items-center">
                                <svg class="h-5 w-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-slate-300">{{ feature }}</span>
                            </li>
                        </ul>

                        <Link
                            :href="route('member.subscribe', plan.id)"
                            :class="plan.is_popular ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-slate-700 hover:bg-slate-600 text-white'"
                            class="mt-8 block w-full text-center py-3 rounded-xl font-medium"
                        >
                            Get Started
                        </Link>
                    </div>
                </div>
            </div>

            <div v-if="!plans?.length" class="text-center py-12 text-slate-400">
                No plans available at the moment
            </div>
        </div>

        <!-- Features -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <h2 class="text-3xl font-bold text-center text-white mb-12">What's Included</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl mb-4">🏋️</div>
                    <h3 class="font-semibold text-white">Modern Equipment</h3>
                    <p class="text-slate-400 text-sm mt-2">State-of-the-art fitness equipment</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl mb-4">👨‍🏫</div>
                    <h3 class="font-semibold text-white">Expert Trainers</h3>
                    <p class="text-slate-400 text-sm mt-2">Certified professional trainers</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl mb-4">📚</div>
                    <h3 class="font-semibold text-white">Group Classes</h3>
                    <p class="text-slate-400 text-sm mt-2">Yoga, Pilates, HIIT and more</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl mb-4">🚿</div>
                    <h3 class="font-semibold text-white">Facilities</h3>
                    <p class="text-slate-400 text-sm mt-2">Locker rooms, showers, sauna</p>
                </div>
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
