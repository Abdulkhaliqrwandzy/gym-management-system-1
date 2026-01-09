<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
});
</script>

<template>
    <Head :title="`User: ${user.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <Link :href="route('users.index')" class="text-slate-400 hover:text-white mr-4">
                        ← Back
                    </Link>
                    <h2 class="font-semibold text-xl text-white leading-tight">
                        User Details
                    </h2>
                </div>
                <Link :href="route('users.edit', user.id)" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    Edit User
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- User Info Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700 p-6">
                            <div class="flex flex-col items-center">
                                <div class="h-24 w-24 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center mb-4">
                                    <span class="text-3xl text-white font-medium">{{ user.name.charAt(0).toUpperCase() }}</span>
                                </div>
                                <h3 class="text-xl font-semibold text-white">{{ user.name }}</h3>
                                <p class="text-slate-400">{{ user.email }}</p>
                                <span
                                    :class="{
                                        'bg-purple-500/20 text-purple-400': user.roles?.[0]?.name === 'admin',
                                        'bg-blue-500/20 text-blue-400': user.roles?.[0]?.name === 'trainer',
                                        'bg-emerald-500/20 text-emerald-400': user.roles?.[0]?.name === 'member',
                                    }"
                                    class="mt-2 px-3 py-1 rounded-full text-sm font-medium"
                                >
                                    {{ user.roles?.[0]?.name || 'No Role' }}
                                </span>
                                <span :class="user.is_active ? 'text-green-600' : 'text-red-600'" class="mt-2 text-sm">
                                    {{ user.is_active ? '● Active' : '● Inactive' }}
                                </span>
                            </div>

                            <div class="mt-6 space-y-4 border-t border-slate-700 pt-6">
                                <div>
                                    <span class="text-slate-400 text-sm">Phone</span>
                                    <p class="text-white">{{ user.phone || '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Address</span>
                                    <p class="text-white">{{ user.address || '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Date of Birth</span>
                                    <p class="text-white">{{ user.date_of_birth ? new Date(user.date_of_birth).toLocaleDateString() : '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Gender</span>
                                    <p class="text-white capitalize">{{ user.gender || '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Joined</span>
                                    <p class="text-white">{{ user.join_date ? new Date(user.join_date).toLocaleDateString() : '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Emergency Contact</span>
                                    <p class="text-white">{{ user.emergency_contact || '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Trainer & Plan -->
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700 p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Membership Details</h3>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <span class="text-slate-400 text-sm">Assigned Trainer</span>
                                    <p class="text-white">{{ user.trainer?.name || 'No trainer assigned' }}</p>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-sm">Subscription Plan</span>
                                    <p class="text-white">{{ user.subscription_plan?.name || 'No plan selected' }}</p>
                                </div>
                            </div>
                            <div class="mt-4" v-if="user.medical_notes">
                                <span class="text-slate-400 text-sm">Medical Notes</span>
                                <p class="text-white">{{ user.medical_notes }}</p>
                            </div>
                        </div>

                        <!-- Memberships -->
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                            <div class="p-6 border-b border-slate-700">
                                <h3 class="text-lg font-semibold text-white">Membership History</h3>
                            </div>
                            <div class="divide-y divide-slate-700">
                                <div v-for="membership in user.memberships" :key="membership.id" class="p-4 flex justify-between items-center">
                                    <div>
                                        <div class="font-medium text-white">{{ membership.subscription_plan?.name }}</div>
                                        <div class="text-sm text-slate-400">
                                            {{ new Date(membership.start_date).toLocaleDateString() }} - {{ new Date(membership.end_date).toLocaleDateString() }}
                                        </div>
                                    </div>
                                    <span
                                        :class="{
                                            'bg-emerald-500/20 text-emerald-400': membership.status === 'active',
                                            'bg-red-500/20 text-red-400': membership.status === 'expired',
                                            'bg-yellow-500/20 text-yellow-400': membership.status === 'pending',
                                            'bg-slate-500/20 text-slate-400': membership.status === 'cancelled',
                                        }"
                                        class="px-2 py-1 rounded-full text-xs font-medium"
                                    >
                                        {{ membership.status }}
                                    </span>
                                </div>
                                <div v-if="!user.memberships?.length" class="p-4 text-slate-500 text-center">
                                    No membership history
                                </div>
                            </div>
                        </div>

                        <!-- Course Enrollments -->
                        <div class="bg-slate-800 overflow-hidden shadow-sm rounded-2xl border border-slate-700">
                            <div class="p-6 border-b border-slate-700">
                                <h3 class="text-lg font-semibold text-white">Course Enrollments</h3>
                            </div>
                            <div class="divide-y divide-slate-700">
                                <div v-for="enrollment in user.enrollments" :key="enrollment.id" class="p-4 flex justify-between items-center">
                                    <div>
                                        <div class="font-medium text-white">{{ enrollment.course?.name }}</div>
                                        <div class="text-sm text-slate-400">
                                            Enrolled: {{ new Date(enrollment.enrollment_date).toLocaleDateString() }}
                                        </div>
                                    </div>
                                    <span
                                        :class="{
                                            'bg-emerald-500/20 text-emerald-400': enrollment.status === 'active',
                                            'bg-blue-500/20 text-blue-400': enrollment.status === 'completed',
                                            'bg-slate-500/20 text-slate-400': enrollment.status === 'cancelled',
                                        }"
                                        class="px-2 py-1 rounded-full text-xs font-medium"
                                    >
                                        {{ enrollment.status }}
                                    </span>
                                </div>
                                <div v-if="!user.enrollments?.length" class="p-4 text-slate-500 text-center">
                                    No course enrollments
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
