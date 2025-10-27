<script lang="ts" setup>
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import { index, update } from '@/routes/roles';
import { Form, Head, Link } from '@inertiajs/vue3';

type Permission = { id: number; name: string; guard_name: string };
type Role = {
    id: number;
    name: string;
    guard_name: string;
    permissions: Permission[];
};

defineProps<{
    role: Role;
    permissions: Record<string, Permission[]>;
}>();
</script>

<template>
    <AppLayout title="Edit Role">
        <Head title="Edit Role" />
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl leading-tight font-semibold text-gray-800">
                    Edit Role: {{ role.name }}
                </h2>
                <Link
                    :href="index()"
                    class="rounded bg-gray-500 px-4 py-2 font-bold text-white hover:bg-gray-700"
                >
                    Back to Roles
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <Form
                            v-bind="update.form(role.id)"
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
                                        :default-value="role.name"
                                        required
                                        autofocus
                                        :tabindex="1"
                                        autocomplete="name"
                                        name="name"
                                        placeholder="Role name"
                                    />
                                    <InputError :message="errors.name" />
                                </div>

                                <!-- Guard Name -->
                                <div>
                                    <Label for="guard_name">Guard Name</Label>
                                    <Select
                                        id="guard_name"
                                        :default-value="role.guard_name"
                                        name="guard_name"
                                        required
                                        :tabindex="2"
                                        autocomplete="guard_name"
                                        placeholder="Select Guard Name"
                                        :options="[
                                            { label: 'Web', value: 'web' },
                                        ]"
                                    />
                                    <InputError :message="errors.guard_name" />
                                </div>

                                <!-- Permissions -->
                                <div>
                                    <Label for="permissions">Permissions</Label>
                                    <div
                                        v-for="(
                                            permissionGroup, groupName
                                        ) in permissions"
                                        :key="groupName"
                                        class="mb-6"
                                    >
                                        <h3
                                            class="mb-3 text-lg font-medium text-gray-900 capitalize"
                                        >
                                            {{ groupName }} Permissions
                                        </h3>
                                        <div
                                            class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4"
                                        >
                                            <label
                                                v-for="permission in permissionGroup"
                                                :key="permission.id"
                                                class="flex cursor-pointer items-center space-x-2 rounded-lg border border-gray-200 p-3 hover:bg-gray-50"
                                            >
                                                <input
                                                    :id="`permission-${permission.id}`"
                                                    type="checkbox"
                                                    :value="permission.id"
                                                    :checked="
                                                        role.permissions.some(
                                                            (p: Permission) =>
                                                                p.id ===
                                                                permission.id,
                                                        )
                                                    "
                                                    :tabindex="3"
                                                    name="permissions[]"
                                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                                />
                                                <span
                                                    class="text-sm text-gray-700"
                                                >
                                                    {{ permission.name }}
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    <InputError :message="errors.permissions" />
                                </div>

                                <!-- Submit Button -->
                                <div class="flex justify-end space-x-3">
                                    <Link
                                        :href="index()"
                                        class="rounded bg-gray-300 px-4 py-2 font-bold text-gray-800 hover:bg-gray-400"
                                    >
                                        Cancel
                                    </Link>
                                    <button
                                        type="submit"
                                        :disabled="processing"
                                        class="rounded bg-blue-500 px-4 py-2 font-bold text-white hover:bg-blue-700 disabled:opacity-50"
                                    >
                                        {{
                                            processing
                                                ? 'Updating...'
                                                : 'Update Role'
                                        }}
                                    </button>
                                </div>
                            </div>
                        </Form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
