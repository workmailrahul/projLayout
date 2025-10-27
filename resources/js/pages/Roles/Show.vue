<template>
    <AppLayout title="Role Details">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl leading-tight font-semibold text-gray-800">
                    Role Details: {{ role.name }}
                </h2>
                <div class="flex space-x-2">
                    <Link
                        v-if="$page.props.auth.user.can.edit_roles"
                        :href="route('roles.edit', role.id)"
                        class="rounded bg-blue-500 px-4 py-2 font-bold text-white hover:bg-blue-700"
                    >
                        Edit Role
                    </Link>
                    <Link
                        :href="route('roles.index')"
                        class="rounded bg-gray-500 px-4 py-2 font-bold text-white hover:bg-gray-700"
                    >
                        Back to Roles
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                            <!-- Role Information -->
                            <div>
                                <h3
                                    class="mb-4 text-lg font-medium text-gray-900"
                                >
                                    Role Information
                                </h3>
                                <dl
                                    class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2"
                                >
                                    <div>
                                        <dt
                                            class="text-sm font-medium text-gray-500"
                                        >
                                            Name
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            {{ role.name }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt
                                            class="text-sm font-medium text-gray-500"
                                        >
                                            Guard Name
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            {{ role.guard_name }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt
                                            class="text-sm font-medium text-gray-500"
                                        >
                                            Created At
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            {{ formatDate(role.created_at) }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt
                                            class="text-sm font-medium text-gray-500"
                                        >
                                            Updated At
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            {{ formatDate(role.updated_at) }}
                                        </dd>
                                    </div>
                                </dl>
                            </div>

                            <!-- Permissions -->
                            <div>
                                <h3
                                    class="mb-4 text-lg font-medium text-gray-900"
                                >
                                    Permissions ({{ role.permissions.length }})
                                </h3>
                                <div
                                    v-if="role.permissions.length > 0"
                                    class="space-y-3"
                                >
                                    <div
                                        v-for="permission in role.permissions"
                                        :key="permission.id"
                                        class="flex items-center justify-between rounded-lg bg-gray-50 p-3"
                                    >
                                        <span class="text-sm text-gray-900">{{
                                            permission.name
                                        }}</span>
                                        <span
                                            class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800"
                                        >
                                            {{ permission.guard_name }}
                                        </span>
                                    </div>
                                </div>
                                <div
                                    v-else
                                    class="text-sm text-gray-500 italic"
                                >
                                    No permissions assigned to this role.
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-8 border-t border-gray-200 pt-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <button
                                        v-if="
                                            authUser.hasAnyPermission([
                                                'delete_roles',
                                            ])
                                        "
                                        @click="deleteRole"
                                        class="rounded bg-red-500 px-4 py-2 font-bold text-white hover:bg-red-700"
                                    >
                                        Delete Role
                                    </button>
                                </div>
                                <div class="text-sm text-gray-500">
                                    Last updated:
                                    {{ formatDate(role.updated_at) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script lang="ts" setup>
import { useAuth } from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import roles from '@/routes/roles';
import { Link, router } from '@inertiajs/vue3';

type Permission = { id: number; name: string; guard_name: string };
type Role = {
    id: number;
    name: string;
    guard_name: string;
    permissions: Permission[];
};
const authUser = useAuth();
const props = defineProps<{
    role: Role;
}>();

const deleteRole = () => {
    if (
        confirm(
            'Are you sure you want to delete this role? This action cannot be undone.',
        )
    ) {
        router.delete(roles.destroy.url(props.role.id));
    }
};

const formatDate = (date: string | number | Date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>
