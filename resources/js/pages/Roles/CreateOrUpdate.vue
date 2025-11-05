<script lang="ts" setup>
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { create, edit, index, store, update } from '@/routes/roles';
import { BreadcrumbItem } from '@/types';
import { Form } from '@inertiajs/vue3';
import Button from 'primevue/button';
import { computed } from 'vue';

type Permission = { id: number; name: string; guard_name: string };
type Role = {
    id: number;
    name: string;
    guard_name: string;
    permissions: Permission[];
};

const props = defineProps<{
    role?: Role;
    permissions: Record<string, Permission[]>;
}>();

const isEditing = computed(() => !!props.role);

const submitButtonText = computed(() =>
    isEditing.value ? 'Update Role' : 'Create Role',
);
const processingText = computed(() =>
    isEditing.value ? 'Updating...' : 'Creating...',
);

// Group permissions by module
const groupedPermissions = computed(() => {
    const groups: Record<string, Permission[]> = {};

    // Flatten all permissions from the permissions object
    const allPermissions = Object.values(props.permissions).flat();

    allPermissions.forEach((permission) => {
        // Extract module name from permission name
        // Examples: create_users -> users, view_roles -> roles, import_users -> users
        const parts = permission.name.split('_');

        // The module is typically the last part (users, roles, etc.)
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
    // Return everything except the last part (which is the module)
    return parts.slice(0, -1).join('_');
};

const formBinding = computed(() => {
    if (isEditing.value) {
        return update.form(props.role!.id);
    }
    return store.form();
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Roles',
        href: index().url,
    },
    {
        title: isEditing.value ? props.role!.name : 'New Role',
        href: isEditing.value ? edit(props.role!.id).url : create().url,
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="py-2">
            <div class="mx-auto sm:px-2">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <Form
                            v-bind="formBinding"
                            v-slot="{ errors, processing }"
                            class="flex flex-col gap-6"
                        >
                            <div class="grid grid-cols-1 gap-6">
                                <!-- Role Name -->
                                <div>
                                    <Label for="name">Role Name</Label>
                                    <Input
                                        id="name"
                                        type="text"
                                        :default-value="role?.name"
                                        autofocus
                                        :tabindex="1"
                                        autocomplete="name"
                                        name="name"
                                        placeholder="Role name"
                                    />
                                    <InputError :message="errors.name" />
                                </div>

                                <!-- Permissions -->
                                <div>
                                    <Label for="permissions">Permissions</Label>
                                    <div class="space-y-4">
                                        <div
                                            v-for="(
                                                permissionGroup, moduleName
                                            ) in groupedPermissions"
                                            :key="moduleName"
                                            class="rounded-lg border border-gray-200 bg-gray-50 p-4"
                                        >
                                            <h3
                                                class="mb-3 text-base font-semibold text-gray-900 capitalize"
                                            >
                                                {{ moduleName }}
                                            </h3>
                                            <div class="flex flex-wrap gap-2">
                                                <label
                                                    v-for="permission in permissionGroup"
                                                    :key="permission.id"
                                                    class="inline-flex cursor-pointer items-center gap-2 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm transition-colors hover:bg-gray-50"
                                                    :class="{
                                                        'border-blue-500 bg-blue-50 text-blue-700':
                                                            role?.permissions.some(
                                                                (
                                                                    p: Permission,
                                                                ) =>
                                                                    p.id ===
                                                                    permission.id,
                                                            ),
                                                    }"
                                                >
                                                    <input
                                                        :id="`permission-${permission.id}`"
                                                        type="checkbox"
                                                        :value="permission.id"
                                                        :checked="
                                                            role?.permissions.some(
                                                                (
                                                                    p: Permission,
                                                                ) =>
                                                                    p.id ===
                                                                    permission.id,
                                                            )
                                                        "
                                                        :tabindex="3"
                                                        name="permissions[]"
                                                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                                    />
                                                    <span
                                                        class="font-medium capitalize"
                                                    >
                                                        {{
                                                            getPermissionAction(
                                                                permission.name,
                                                            )
                                                        }}
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <InputError :message="errors.permissions" />
                                </div>

                                <!-- Submit Button -->
                                <div class="flex justify-end space-x-3">
                                    <Button
                                        type="button"
                                        size="small"
                                        severity="danger"
                                        label="Cancel"
                                        @click="router.visit(index().url)"
                                    />
                                    <Button
                                        type="submit"
                                        size="small"
                                        severity="info"
                                        :label="
                                            processing
                                                ? processingText
                                                : submitButtonText
                                        "
                                        iconPos="bottom"
                                        :disabled="processing"
                                    />
                                </div>
                            </div>
                        </Form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
