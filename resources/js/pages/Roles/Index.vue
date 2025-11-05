<script lang="ts" setup>
import Datatable from '@/components/ui/Datatable.vue';
import { useAuth } from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import roleRoutes, { create, destroy, edit, index, show } from '@/routes/roles';
import { BreadcrumbItem } from '@/types';
import { Link, router } from '@inertiajs/vue3';
import Button from 'primevue/button';
import { ref } from 'vue';

type IndexFilters = { search?: string };
interface Role {
    id: number;
    name: string;
    guard_name: string;
    created_at: string;
    updated_at: string;
}
const props = defineProps<{
    roles: any;
    filters?: IndexFilters;
}>();
const authUser = useAuth();

const form = ref<{ search: string }>({
    search: props.filters?.search ?? '',
});

const search = () => {
    router.get(
        roleRoutes.index.url(),
        { search: form.value.search },
        {
            preserveState: true,
            replace: true,
        },
    );
};

const clearSearch = () => {
    form.value.search = '';
    router.get(
        roleRoutes.index.url(),
        {},
        {
            preserveState: true,
            replace: true,
        },
    );
};

const deleteRole = (roleId: number | string) => {
    if (confirm('Are you sure you want to delete this role?')) {
        router.delete(destroy(Number(roleId)));
    }
};

const formatDate = (date: string | number | Date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Roles',
        href: index().url,
    },
];
const columns = [
    {
        field: 'name',
        header: 'Name',
        sortable: true,
        style: 'min-width: 14rem',
    },
    {
        field: 'guard_name',
        header: 'Guard',
        sortable: true,
        style: 'min-width: 16rem',
    },
    // {
    //     header: 'Permissions',
    //     style: 'min-width: 12rem',
    //     bodySlot: 'permissions',
    // },
    {
        field: 'created_at',
        header: 'Joined',
        style: 'min-width: 10rem',
        sortable: true,
    },
];

const actions = [
    {
        icon: 'pi pi-pencil',
        onClick: (role: Role) => router.push(edit(Number(role.id))),
        show: authUser.hasPermission('edit_roles'),
    },
    {
        icon: 'pi pi-trash',
        severity: 'danger' as const,
        onClick: (role: Role) => confirmDeleteRole(role),
        show: authUser.hasPermission('delete_roles'),
    },
];
const handleSearch = (query: string) => {
    router.get(
        index(),
        {
            page: 1,
            rows: 10,
            search: query,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const handlePage = (event: any) => {
    router.get(
        index(),
        {
            page: event.page + 1,
            rows: event.rows,
            search: props.filters?.search || '',
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};
const confirmDeleteRole = (role_id: Role) => {
    role_id.value = role_id;
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex items-center justify-between">
            <Button
                v-if="authUser.hasAnyPermission(['create_roles'])"
                label="Add"
                icon="pi pi-check"
                size="small"
                @click="router.visit(create().url)"
            />
        </div>

        <div class="py-8">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl"
                >
                    <div class="p-6">
                        <!-- Search Bar -->
                        <div class="mb-6">
                            <form @submit.prevent="search" class="flex gap-3">
                                <div class="relative flex-1">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                                    >
                                        <svg
                                            class="h-5 w-5 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                            />
                                        </svg>
                                    </div>
                                    <input
                                        v-model="form.search"
                                        type="text"
                                        placeholder="Search roles by name..."
                                        class="block w-full rounded-lg border border-gray-300 py-2.5 pr-3 pl-10 text-sm text-gray-900 placeholder-gray-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                                    />
                                </div>
                                <button
                                    type="submit"
                                    class="rounded-lg bg-gray-700 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-gray-800 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none"
                                >
                                    Search
                                </button>
                                <button
                                    v-if="form.search"
                                    @click="clearSearch"
                                    type="button"
                                    class="rounded-lg bg-gray-100 px-5 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none"
                                >
                                    Clear
                                </button>
                            </form>
                        </div>

                        <!-- Roles Table -->
                        <Datatable
                            :data="roles.data"
                            :columns="columns"
                            :totalRecords="roles.total || 0"
                            :actions="actions"
                            dataKey="id"
                            avatarField="name"
                            :searchable="true"
                            :selectable="authUser.hasPermission('delete_roles')"
                            :showExport="authUser.hasPermission('export_roles')"
                            :showCreate="authUser.hasPermission('create_roles')"
                            :showDelete="authUser.hasPermission('delete_roles')"
                            :lazy="true"
                            :currentSearch="filters?.search || ''"
                            @create="openNew"
                            @delete="confirmDeleteSelected"
                            @search="handleSearch"
                            @page="handlePage"
                        >
                            <!-- Status Column -->
                            <template #permissions="{ data }">
                                <Tag
                                    :value="
                                        getVerificationStatus(
                                            data.email_verified_at,
                                        )
                                    "
                                    :severity="
                                        getVerificationSeverity(
                                            data.email_verified_at,
                                        )
                                    "
                                />
                            </template>
                        </Datatable>
                        <Dialog
                            v-model:visible="deleteRoleDialog"
                            :style="{ width: '450px' }"
                            header="Confirm"
                            :modal="true"
                        >
                            <div class="flex items-center gap-4">
                                <i
                                    class="pi pi-exclamation-triangle !text-3xl"
                                />
                                <span v-if="user">
                                    Are you sure you want to delete
                                    <b>{{ user.name }}</b
                                    >?
                                </span>
                            </div>
                            <template #footer>
                                <Button
                                    label="No"
                                    icon="pi pi-times"
                                    text
                                    @click="deleteRoleDialog = false"
                                    severity="secondary"
                                />
                                <Button
                                    label="Yes"
                                    icon="pi pi-check"
                                    @click="
                                        router.delete(destroy(Number(user.id)))
                                    "
                                    severity="danger"
                                />
                            </template>
                        </Dialog>
                        
                        <div
                            class="overflow-hidden rounded-lg border border-gray-200"
                        >
                            <div class="overflow-x-auto">
                                <table
                                    class="min-w-full divide-y divide-gray-200"
                                >
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th
                                                class="px-6 py-3.5 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase"
                                            >
                                                Role Name
                                            </th>
                                            <th
                                                class="px-6 py-3.5 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase"
                                            >
                                                Guard
                                            </th>
                                            <th
                                                class="px-6 py-3.5 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase"
                                            >
                                                Permissions
                                            </th>
                                            <th
                                                class="px-6 py-3.5 text-left text-xs font-semibold tracking-wider text-gray-700 uppercase"
                                            >
                                                Created Date
                                            </th>
                                            <th
                                                class="px-6 py-3.5 text-right text-xs font-semibold tracking-wider text-gray-700 uppercase"
                                            >
                                                Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody
                                        class="divide-y divide-gray-200 bg-white"
                                    >
                                        <tr
                                            v-for="role in roles.data"
                                            :key="role.id"
                                            class="transition-colors hover:bg-gray-50"
                                        >
                                            <td
                                                class="px-6 py-4 text-sm font-semibold whitespace-nowrap text-gray-900"
                                            >
                                                {{ role.name }}
                                            </td>
                                            <td
                                                class="px-6 py-4 text-sm whitespace-nowrap text-gray-600"
                                            >
                                                <span
                                                    class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700"
                                                >
                                                    {{ role.guard_name }}
                                                </span>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-sm whitespace-nowrap text-gray-600"
                                            >
                                                <span
                                                    class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-600/20 ring-inset"
                                                >
                                                    {{
                                                        role.permissions.length
                                                    }}
                                                    {{
                                                        role.permissions
                                                            .length === 1
                                                            ? 'permission'
                                                            : 'permissions'
                                                    }}
                                                </span>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-sm whitespace-nowrap text-gray-600"
                                            >
                                                {{
                                                    formatDate(role.created_at)
                                                }}
                                            </td>
                                            <td
                                                class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap"
                                            >
                                                <div
                                                    class="flex items-center justify-end gap-3"
                                                >
                                                    <Link
                                                        :href="
                                                            show(
                                                                Number(role.id),
                                                            )
                                                        "
                                                        class="text-gray-600 transition-colors hover:text-gray-900"
                                                    >
                                                        View
                                                    </Link>
                                                    <Link
                                                        v-if="
                                                            authUser.hasAnyPermission(
                                                                ['edit_roles'],
                                                            )
                                                        "
                                                        :href="
                                                            edit(
                                                                Number(role.id),
                                                            )
                                                        "
                                                        class="text-blue-600 transition-colors hover:text-blue-900"
                                                    >
                                                        Edit
                                                    </Link>
                                                    <button
                                                        v-if="
                                                            authUser.hasAnyPermission(
                                                                [
                                                                    'delete_roles',
                                                                ],
                                                            )
                                                        "
                                                        @click="
                                                            deleteRole(role.id)
                                                        "
                                                        class="text-red-600 transition-colors hover:text-red-900"
                                                    >
                                                        Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr
                                            v-if="
                                                !roles.data ||
                                                roles.data.length === 0
                                            "
                                        >
                                            <td
                                                colspan="5"
                                                class="px-6 py-12 text-center text-sm text-gray-500"
                                            >
                                                <svg
                                                    class="mx-auto h-12 w-12 text-gray-400"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                                                    />
                                                </svg>
                                                <p class="mt-2 font-medium">
                                                    No roles found
                                                </p>
                                                <p class="mt-1 text-gray-400">
                                                    {{
                                                        form.search
                                                            ? 'Try adjusting your search'
                                                            : 'Get started by creating a new role'
                                                    }}
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div
                            v-if="roles.links && roles.data.length > 0"
                            class="mt-6"
                        >
                            <nav
                                class="flex items-center justify-between border-t border-gray-200 pt-4"
                            >
                                <div
                                    class="flex flex-1 justify-between sm:hidden"
                                >
                                    <Link
                                        v-if="roles.prev_page_url"
                                        :href="roles.prev_page_url"
                                        class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        Previous
                                    </Link>
                                    <Link
                                        v-if="roles.next_page_url"
                                        :href="roles.next_page_url"
                                        class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        Next
                                    </Link>
                                </div>
                                <div
                                    class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
                                >
                                    <div>
                                        <p class="text-sm text-gray-700">
                                            Showing
                                            <span
                                                class="font-semibold text-gray-900"
                                                >{{ roles.from }}</span
                                            >
                                            to
                                            <span
                                                class="font-semibold text-gray-900"
                                                >{{ roles.to }}</span
                                            >
                                            of
                                            <span
                                                class="font-semibold text-gray-900"
                                                >{{ roles.total }}</span
                                            >
                                            results
                                        </p>
                                    </div>
                                    <div>
                                        <nav
                                            class="isolate inline-flex -space-x-px rounded-md shadow-sm"
                                        >
                                            <template
                                                v-for="(
                                                    link, index
                                                ) in roles.links"
                                                :key="index"
                                            >
                                                <Link
                                                    v-if="link.url"
                                                    :href="link.url"
                                                    :class="[
                                                        'relative inline-flex items-center border px-4 py-2 text-sm font-medium transition-colors',
                                                        index === 0
                                                            ? 'rounded-l-md'
                                                            : '',
                                                        index ===
                                                        roles.links.length - 1
                                                            ? 'rounded-r-md'
                                                            : '',
                                                        link.active
                                                            ? 'z-10 border-blue-500 bg-blue-600 text-white'
                                                            : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
                                                    ]"
                                                >
                                                    <span v-html="link.label" />
                                                </Link>
                                                <span
                                                    v-else
                                                    v-html="link.label"
                                                    :class="[
                                                        'relative inline-flex items-center border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-400',
                                                        index === 0
                                                            ? 'rounded-l-md'
                                                            : '',
                                                        index ===
                                                        roles.links.length - 1
                                                            ? 'rounded-r-md'
                                                            : '',
                                                    ]"
                                                />
                                            </template>
                                        </nav>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
