<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import debounce from 'lodash/debounce';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    courses: Object,
    enrolledCourseIds: Array,
    filters: Object,
});

const page = usePage();
const locale = computed(() => page.props.locale || 'en');

const onlinePaymentCopy = computed(() => {
    const translations = {
        en: {
            title: 'Online Payment',
            descriptionPrefix: 'Pay by card using',
            descriptionSuffix: '.',
            numberLabel: 'Number for all cards:',
        },
        ar: {
            title: 'الدفع الإلكتروني',
            descriptionPrefix: 'ادفع بالبطاقة عبر',
            descriptionSuffix: '.',
            numberLabel: 'الرقم لجميع البطاقات:',
        },
        ku: {
            title: 'پارەدانی ئۆنلاین',
            descriptionPrefix: 'پارە بدە بە کارت لە ڕێگەی',
            descriptionSuffix: '.',
            numberLabel: 'ژمارە بۆ هەموو کارتەکان:',
        },
    };

    return translations[locale.value] || translations.en;
});

const coursesCopy = computed(() => {
    const translations = {
        en: {
            pageTitle: 'Browse Courses',
            searchPlaceholder: 'Search courses...',
            allLevels: 'All Levels',
            beginner: 'Beginner',
            intermediate: 'Intermediate',
            advanced: 'Advanced',
            by: 'by',
            spotsAvailable: 'Spots Available',
            pricePerSession: 'Price/Session',
            courseFull: 'Course Full',
            enrollNow: 'Enroll Now',
            alreadyEnrolled: '✓ Already Enrolled',
            noCoursesFound: 'No courses found',
            confirmEnroll: 'Are you sure you want to enroll in this course?',
        },
        ar: {
            pageTitle: 'الدورات',
            searchPlaceholder: 'ابحث عن الدورات...',
            allLevels: 'كل المستويات',
            beginner: 'مبتدئ',
            intermediate: 'متوسط',
            advanced: 'متقدم',
            by: 'بواسطة',
            spotsAvailable: 'الأماكن المتاحة',
            pricePerSession: 'السعر/الحصة',
            courseFull: 'الدورة ممتلئة',
            enrollNow: 'سجّل الآن',
            alreadyEnrolled: '✓ مسجل بالفعل',
            noCoursesFound: 'لا توجد دورات',
            confirmEnroll: 'هل أنت متأكد أنك تريد التسجيل في هذه الدورة؟',
        },
        ku: {
            pageTitle: 'کۆرسەکان',
            searchPlaceholder: 'بەدوای کۆرس بگەڕێ...',
            allLevels: 'هەموو ئاستەکان',
            beginner: 'سەرەتایی',
            intermediate: 'ناوەندی',
            advanced: 'پێشکەوتوو',
            by: 'لە لایەن',
            spotsAvailable: 'شوێنی بەردەست',
            pricePerSession: 'نرخ/دانیشتن',
            courseFull: 'کۆرس پڕە',
            enrollNow: 'تۆمارکردن',
            alreadyEnrolled: '✓ پێشتر تۆمارکراویت',
            noCoursesFound: 'هیچ کۆرسێک نەدۆزرایەوە',
            confirmEnroll: 'دڵنیایت دەتەوێت لەم کۆرسە تۆمار ببیت؟',
        },
    };

    return translations[locale.value] || translations.en;
});

const difficultyLabel = (level) => {
    const map = {
        beginner: coursesCopy.value.beginner,
        intermediate: coursesCopy.value.intermediate,
        advanced: coursesCopy.value.advanced,
    };

    return map[level] || level;
};

const search = ref(props.filters.search || '');
const difficulty = ref(props.filters.difficulty || '');

const applyFilters = debounce(() => {
    router.get(route('member.courses'), {
        search: search.value,
        difficulty: difficulty.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, difficulty], applyFilters);

const enrollInCourse = (courseId) => {
    if (confirm(coursesCopy.value.confirmEnroll)) {
        router.post(route('member.enroll', courseId));
    }
};

const difficultyColors = {
    beginner: 'bg-emerald-500/20 text-emerald-400',
    intermediate: 'bg-amber-500/20 text-amber-400',
    advanced: 'bg-red-500/20 text-red-400',
};
</script>

<template>
    <Head :title="coursesCopy.pageTitle" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-white leading-tight">{{ coursesCopy.pageTitle }}</h2>
        </template>

        <!-- Online Payment Info -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 mb-6">
            <div class="p-6">
                <h3 class="text-white font-semibold mb-2">{{ onlinePaymentCopy.title }}</h3>
                <p class="text-slate-300 text-sm">
                    {{ onlinePaymentCopy.descriptionPrefix }}
                    <span class="font-semibold text-white">FIB</span>,
                    <span class="font-semibold text-white">Q Card</span>,
                    <span class="font-semibold text-white">FastPay</span>{{ onlinePaymentCopy.descriptionSuffix }}
                </p>
                <p class="text-slate-300 text-sm mt-1">
                    {{ onlinePaymentCopy.numberLabel }}
                    <span class="font-semibold text-emerald-400">0751 892 4189</span>
                </p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 mb-6">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input
                        v-model="search"
                        type="text"
                        :placeholder="coursesCopy.searchPlaceholder"
                        class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <select v-model="difficulty" class="rounded-xl bg-slate-700 border-slate-600 text-white focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">{{ coursesCopy.allLevels }}</option>
                        <option value="beginner">{{ coursesCopy.beginner }}</option>
                        <option value="intermediate">{{ coursesCopy.intermediate }}</option>
                        <option value="advanced">{{ coursesCopy.advanced }}</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="course in courses.data" :key="course.id" class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden hover:border-indigo-500/50 transition-colors">
                <div class="h-40 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 flex items-center justify-center relative">
                    <img v-if="course.image" :src="`/storage/${course.image}`" class="h-full w-full object-cover" />
                    <span v-else class="text-5xl">🏋️</span>
                    <div class="absolute inset-0 bg-black/20"></div>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-lg font-semibold text-white">{{ course.name }}</h3>
                        <span :class="difficultyColors[course.difficulty_level]" class="px-3 py-1 rounded-full text-xs capitalize font-medium">
                            {{ difficultyLabel(course.difficulty_level) }}
                        </span>
                    </div>
                    <p class="text-sm text-indigo-400 mb-2">{{ coursesCopy.by }} {{ course.trainer?.name }}</p>
                    <p class="text-sm text-slate-400 line-clamp-2">{{ course.description }}</p>

                    <div class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between p-2 bg-slate-700/50 rounded-lg">
                            <span class="text-slate-400">{{ coursesCopy.spotsAvailable }}</span>
                            <span class="text-white font-medium">{{ course.max_members - (course.current_members || 0) }}</span>
                        </div>
                        <div class="flex justify-between p-2 bg-slate-700/50 rounded-lg" v-if="course.price_per_session">
                            <span class="text-slate-400">{{ coursesCopy.pricePerSession }}</span>
                            <span class="text-emerald-400 font-medium">{{ course.price_per_session }} IQD</span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button
                            v-if="!enrolledCourseIds?.includes(course.id)"
                            @click="enrollInCourse(course.id)"
                            :disabled="course.current_members >= course.max_members"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-600 disabled:cursor-not-allowed text-white py-3 rounded-xl text-sm font-medium transition-colors"
                        >
                            {{ course.current_members >= course.max_members ? coursesCopy.courseFull : coursesCopy.enrollNow }}
                        </button>
                        <div v-else class="w-full text-center bg-emerald-500/20 text-emerald-400 py-3 rounded-xl text-sm font-medium">
                            {{ coursesCopy.alreadyEnrolled }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="!courses.data?.length" class="bg-slate-800 rounded-2xl border border-slate-700 p-12 text-center text-slate-500">
            {{ coursesCopy.noCoursesFound }}
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center" v-if="courses.links?.length > 3">
            <div class="flex space-x-2">
                <template v-for="link in courses.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                        :class="{ 'bg-indigo-600 text-white border-indigo-600': link.active, 'bg-slate-700 text-slate-300 border-slate-600': !link.active }"
                        class="px-3 py-1 border rounded-lg text-sm transition-colors"
                    />
                </template>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
