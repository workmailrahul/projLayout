<script lang="ts" setup>
import Datatable from '@/components/ui/Datatable.vue';
import { useAuth } from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import {create, destroy, edit, index} from '@/routes/roles';
import { router } from '@inertiajs/vue3';
import { Button, Dialog, InputText, MultiSelect, Tag } from 'primevue';
import { useToast } from 'primevue/usetoast';
import { ref } from 'vue';

interface Role {
    id: number;
    name: string;
    permissions: string;
    created_at: string;
    guard_name: string;
}

interface Props {
    roles: {
        data: Role[];
        total?: number;
    };
    filters?: {
        search?: string;
    };
}

const authRole = useAuth();
const props = withDefaults(defineProps<Props>(), {
    filters: () => ({}),
});

const toast = useToast();
const deleteRoleDialog = ref(false);
const deleteRolesDialog = ref(false);
const role = ref<Partial<Role> & { role_ids?: number[] }>({});
const rolesToDelete = ref<Role[]>([]);

const breadcrumbs = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Roles', href: index().url },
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
    {
        field: 'permissions',
        header: 'Permissions',
        sortable: true,
        style: 'min-width: 16rem',
    },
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
        onClick: (roleData:Role)=>router.get(edit(roleData.id)),
        show: authRole.hasPermission('edit_roles'),
    },
    {
        icon: 'pi pi-trash',
        severity: 'danger' as const,
        onClick: (roleData: Role) => confirmDeleteRole(roleData),
        show: authRole.hasPermission('delete_roles'),
    },
];

// DataTable Event Handlers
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

const confirmDeleteRole = (deleteRole: Role) => {
    role.value = deleteRole;
    deleteRoleDialog.value = true;
};

const deleteRole = () => {
    router.delete(destroy(Number(role.value.id!)), {
        onSuccess: () => {
            toast.add({
                severity: 'success',
                summary: 'Successful',
                detail: 'Role Deleted',
                life: 3000,
            });
            deleteRoleDialog.value = false;
            role.value = {};
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to delete role',
                life: 3000,
            });
        },
    });
};

const confirmDeleteSelected = (selected: Role[]) => {
    rolesToDelete.value = selected;
    deleteRolesDialog.value = true;
};

const deleteSelectedRoles = () => {
    const roleIds = rolesToDelete.value.map((u) => u.id);

    router.post(
        bulkDelete(),
        { ids: roleIds },
        {
            onSuccess: () => {
                toast.add({
                    severity: 'success',
                    summary: 'Successful',
                    detail: 'Roles Deleted',
                    life: 3000,
                });
                deleteRolesDialog.value = false;
                rolesToDelete.value = [];
            },
            onError: () => {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'Failed to delete roles',
                    life: 3000,
                });
            },
        },
    );
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="card">
            <Datatable
                :data="roles.data"
                :columns="columns"
                :totalRecords="roles.total || 0"
                :actions="actions"
                dataKey="id"
                avatarField="name"
                :searchable="true"
                :selectable="authRole.hasPermission('delete_roles')"
                :showExport="authRole.hasPermission('export_roles')"
                :showCreate="authRole.hasPermission('create_roles')"
                :showDelete="authRole.hasPermission('delete_roles')"
                :lazy="true"
                :currentSearch="filters?.search || ''"
                @create="router.visit(create())"
                @delete="confirmDeleteSelected"
                @search="handleSearch"
                @page="handlePage"
            >
            </Datatable>
        </div>
        <!-- Delete Single Role Dialog -->
        <Dialog
            v-model:visible="deleteRoleDialog"
            :style="{ width: '450px' }"
            header="Confirm"
            :modal="true"
        >
            <div class="flex items-center gap-4">
                <i class="pi pi-exclamation-triangle !text-3xl" />
                <span v-if="role">
                    Are you sure you want to delete <b>{{ role.name }}</b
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
                    @click="deleteRole"
                    severity="danger"
                />
            </template>
        </Dialog>
    </AppLayout>
</template>
