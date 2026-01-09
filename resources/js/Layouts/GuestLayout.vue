<script setup>
import { Link } from '@inertiajs/vue3';

import { ref } from 'vue';

const logoCandidates = [
    '/images/logo.png',
    '/images/logo.webp',
    '/images/logo.jpg',
    '/images/logo.jpeg',
    '/images/logo.svg',
    '/images/favicon.ico',
    '/favicon.ico',
];

const logoIndex = ref(0);
const logoSrc = ref(logoCandidates[logoIndex.value]);

const onLogoError = () => {
    if (logoIndex.value < logoCandidates.length - 1) {
        logoIndex.value += 1;
        logoSrc.value = logoCandidates[logoIndex.value];
    }
};
</script>

<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-900">
        <!-- Language Switcher -->
        <div class="absolute top-4 right-4 flex items-center space-x-1">
            <a href="/language/en" class="px-3 py-1.5 text-sm rounded-lg bg-slate-800 text-slate-300 hover:bg-slate-700 border border-slate-700">EN</a>
            <a href="/language/ar" class="px-3 py-1.5 text-sm rounded-lg bg-slate-800 text-slate-300 hover:bg-slate-700 border border-slate-700">AR</a>
            <a href="/language/ku" class="px-3 py-1.5 text-sm rounded-lg bg-slate-800 text-slate-300 hover:bg-slate-700 border border-slate-700">KU</a>
        </div>

        <!-- Logo -->
        <div class="mb-6">
            <Link href="/" class="flex items-center space-x-2">
                <img
                    :src="logoSrc"
                    @error="onLogoError"
                    alt="Logo"
                    class="w-12 h-12 rounded-xl object-contain bg-white"
                />
                <span class="text-2xl font-bold text-white">Fit4Life</span>
            </Link>
        </div>

        <div
            class="w-full sm:max-w-md px-6 py-8 bg-slate-800 shadow-xl overflow-hidden sm:rounded-xl border border-slate-700"
        >
            <slot />
        </div>
    </div>
</template>
