<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    users: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const role = ref(props.filters.role || '');
const status = ref(props.filters.status || '');

const applyFilters = debounce(() => {
    router.get(route('users.index'), {
        search: search.value,
        role: role.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, role, status], applyFilters);

const deleteUser = (user) => {
    if (confirm(`Are you sure you want to delete ${user.name}?`)) {
        router.delete(route('users.destroy', user.id));
    }
};

const toggleStatus = (user) => {
    router.patch(route('users.toggle-status', user.id));
};
</script>

<template>
    <Head title="Users Management" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">Users Management</h2>
                <Link :href="route('users.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    + Add New User
                </Link>
            </div>
        </template>

        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
            <!-- Filters -->
            <div class="p-6 border-b border-slate-700">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search users..."
                        class="rounded-xl bg-slate-700 border-slate-600 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <select v-model="role" class="rounded-xl bg-slate-700 border-slate-600 text-white focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All Roles</option>
                        <option value="admin">Admin</option>
                        <option value="trainer">Trainer</option>
                        <option value="member">Member</option>
                    </select>
                    <select v-model="status" class="rounded-xl bg-slate-700 border-slate-600 text-white focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-700">
                    <thead class="bg-slate-700/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Joined</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-slate-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-slate-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                            <span class="text-white font-medium">{{ user.name.charAt(0).toUpperCase() }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">{{ user.name }}</div>
                                        <div class="text-sm text-slate-400">{{ user.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    :class="{
                                        'bg-purple-500/20 text-purple-400': user.roles?.[0]?.name === 'admin',
                                        'bg-blue-500/20 text-blue-400': user.roles?.[0]?.name === 'trainer',
                                        'bg-emerald-500/20 text-emerald-400': user.roles?.[0]?.name === 'member',
                                    }"
                                    class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
                                >
                                    {{ user.roles?.[0]?.name || 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                {{ user.phone || '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button @click="toggleStatus(user)" :class="user.is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400'" class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full cursor-pointer hover:opacity-80 transition-opacity">
                                    {{ user.is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                {{ user.join_date ? new Date(user.join_date).toLocaleDateString() : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <Link :href="route('users.show', user.id)" class="text-slate-400 hover:text-white transition-colors">View</Link>
                                <Link :href="route('users.edit', user.id)" class="text-indigo-400 hover:text-indigo-300 transition-colors">Edit</Link>
                                <button @click="deleteUser(user)" class="text-red-400 hover:text-red-300 transition-colors">Delete</button>
                            </td>
                        </tr>
                        <tr v-if="!users.data?.length">
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">No users found</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-slate-700" v-if="users.links?.length > 3">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-slate-400">
                        Showing {{ users.from }} to {{ users.to }} of {{ users.total }} results
                    </div>
                    <div class="flex space-x-2">
                        <template v-for="link in users.links" :key="link.label">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                :class="{ 'bg-indigo-600 text-white border-indigo-600': link.active, 'bg-slate-700 text-slate-300 border-slate-600 hover:bg-slate-600': !link.active }"
                                class="px-3 py-1 border rounded-lg text-sm transition-colors"
                            />
                            <span v-else v-html="link.label" class="px-3 py-1 text-slate-500 text-sm" />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
