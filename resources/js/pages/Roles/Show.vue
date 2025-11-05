<script lang="ts" setup>
import { useAuth } from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import roles, { edit, index } from '@/routes/roles';
import { Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

type Permission = { id: number; name: string; guard_name: string };
type Role = {
    id: number;
    name: string;
    guard_name: string;
    permissions: Permission[];
    created_at: string;
    updated_at: string;
};

const authUser = useAuth();
const props = defineProps<{
    role: Role;
}>();

// Group permissions by module
const groupedPermissions = computed(() => {
    const groups: Record<string, Permission[]> = {};

    props.role.permissions.forEach((permission) => {
        // Extract module name from permission name
        const parts = permission.name.split('_');
        const moduleName = parts[parts.length - 1];

        if (!groups[moduleName]) {
            groups[moduleName] = [];
        }

        groups[moduleName].push(permission);
    });

    // Sort groups alphabetically
    return Object.keys(groups)
        .sort()
        .reduce(
            (acc, key) => {
                acc[key] = groups[key].sort((a, b) =>
                    a.name.localeCompare(b.name),
                );
                return acc;
            },
            {} as Record<string, Permission[]>,
        );
});

// Helper function to get action from permission name
const getPermissionAction = (permissionName: string) => {
    const parts = permissionName.split('_');
    return parts.slice(0, -1).join(' ');
};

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

<template>
    <AppLayout title="Role Details">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl leading-tight font-semibold text-gray-800">
                    Role Details: {{ role.name }}
                </h2>
                <div class="flex space-x-2">
                    <Link
                        v-if="authUser.hasAnyPermission(['edit_roles'])"
                        :href="edit(role.id)"
                        class="rounded bg-blue-500 px-4 py-2 font-bold text-white hover:bg-blue-700"
                    >
                        Edit Role
                    </Link>
                    <Link
                        :href="index()"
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
                        <div class="grid grid-cols-1 gap-8">
                            <!-- Role Information -->
                            <div>
                                <h3
                                    class="mb-4 text-lg font-medium text-gray-900"
                                >
                                    Role Information
                                </h3>
                                <dl
                                    class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-4"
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

                            <!-- Permissions Grouped by Module -->
                            <div>
                                <h3
                                    class="mb-4 text-lg font-medium text-gray-900"
                                >
                                    Permissions ({{ role.permissions.length }})
                                </h3>

                                <div
                                    v-if="role.permissions.length > 0"
                                    class="space-y-4"
                                >
                                    <div
                                        v-for="(
                                            permissions, moduleName
                                        ) in groupedPermissions"
                                        :key="moduleName"
                                        class="rounded-lg border border-gray-200 bg-gray-50 p-4"
                                    >
                                        <div
                                            class="mb-3 flex items-center justify-between"
                                        >
                                            <h4
                                                class="text-base font-semibold text-gray-900 capitalize"
                                            >
                                                {{ moduleName }}
                                            </h4>
                                            <span class="text-xs text-gray-500">
                                                {{
                                                    permissions.length
                                                }}
                                                permission{{
                                                    permissions.length !== 1
                                                        ? 's'
                                                        : ''
                                                }}
                                            </span>
                                        </div>

                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                v-for="permission in permissions"
                                                :key="permission.id"
                                                class="inline-flex items-center gap-2 rounded-md border border-blue-200 bg-blue-50 px-3 py-1.5 text-sm"
                                            >
                                                <svg
                                                    class="h-4 w-4 text-blue-600"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M5 13l4 4L19 7"
                                                    />
                                                </svg>
                                                <span
                                                    class="font-medium text-blue-900 capitalize"
                                                >
                                                    {{
                                                        getPermissionAction(
                                                            permission.name,
                                                        )
                                                    }}
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    v-else
                                    class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center"
                                >
                                    <svg
                                        class="mx-auto h-12 w-12 text-gray-400"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                        />
                                    </svg>
                                    <p
                                        class="mt-2 text-sm text-gray-500 italic"
                                    >
                                        No permissions assigned to this role.
                                    </p>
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
                                        class="rounded bg-red-500 px-4 py-2 font-bold text-white transition-colors hover:bg-red-700"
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
