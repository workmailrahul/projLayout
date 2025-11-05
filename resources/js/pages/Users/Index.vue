<script lang="ts" setup>
import Datatable from '@/components/ui/Datatable.vue';
import { useAuth } from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { bulkDelete, destroy, index, store, update } from '@/routes/users';
import { router } from '@inertiajs/vue3';
import { Button, Dialog, InputText, MultiSelect, Tag } from 'primevue';
import { useToast } from 'primevue/usetoast';
import { ref } from 'vue';

interface Role {
    id: number;
    name: string;
}

interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at: string | null;
    roles: Role[];
    created_at: string;
    updated_at: string;
}

interface Props {
    users: {
        data: User[];
        total?: number;
    };
    roles?: Role[];
    filters?: {
        search?: string;
    };
}

const authUser = useAuth();
const props = withDefaults(defineProps<Props>(), {
    roles: () => [],
    filters: () => ({}),
});

const toast = useToast();
const userDialog = ref(false);
const deleteUserDialog = ref(false);
const deleteUsersDialog = ref(false);
const user = ref<Partial<User> & { role_ids?: number[] }>({});
const usersToDelete = ref<User[]>([]);
const submitted = ref(false);

const breadcrumbs = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Users', href: index().url },
];

const columns = [
    {
        field: 'name',
        header: 'Name',
        sortable: true,
        style: 'min-width: 14rem',
    },
    {
        field: 'email',
        header: 'Email',
        sortable: true,
        style: 'min-width: 16rem',
    },
    {
        header: 'Roles',
        style: 'min-width: 12rem',
        bodySlot: 'roles',
    },
    {
        header: 'Status',
        style: 'min-width: 10rem',
        bodySlot: 'status',
        sortable: true,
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
        onClick: (userData: User) => editUser(userData),
        show: authUser.hasPermission('edit_users'),
    },
    {
        icon: 'pi pi-trash',
        severity: 'danger' as const,
        onClick: (userData: User) => confirmDeleteUser(userData),
        show: authUser.hasPermission('delete_users'),
    },
];

// Helper functions
const getVerificationStatus = (verified_at: string | null) => {
    return verified_at ? 'Verified' : 'Unverified';
};

const getVerificationSeverity = (verified_at: string | null) => {
    return verified_at ? 'success' : 'warn';
};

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

const openNew = () => {
    user.value = {
        name: '',
        email: '',
        role_ids: [],
    };
    submitted.value = false;
    userDialog.value = true;
};

const hideDialog = () => {
    userDialog.value = false;
    submitted.value = false;
};

const saveUser = () => {
    submitted.value = true;

    if (!user.value.name || !user.value.email) {
        return;
    }

    if (user.value.id) {
        router.put(update(Number(user.value.id)), user.value, {
            onSuccess: () => {
                toast.add({
                    severity: 'success',
                    summary: 'Successful',
                    detail: 'User Updated',
                    life: 3000,
                });
                userDialog.value = false;
            },
            onError: () => {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'Failed to update user',
                    life: 3000,
                });
            },
        });
    } else {
        router.post(store(), user.value, {
            onSuccess: () => {
                toast.add({
                    severity: 'success',
                    summary: 'Successful',
                    detail: 'User Created',
                    life: 3000,
                });
                userDialog.value = false;
            },
            onError: () => {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'Failed to create user',
                    life: 3000,
                });
            },
        });
    }
};

const editUser = (editUser: User) => {
    user.value = {
        id: editUser.id,
        name: editUser.name,
        email: editUser.email,
        role_ids: editUser.roles?.map((r) => r.id) || [],
        roles: editUser.roles,
    };
    userDialog.value = true;
};

const confirmDeleteUser = (deleteUser: User) => {
    user.value = deleteUser;
    deleteUserDialog.value = true;
};

const deleteUser = () => {
    router.delete(destroy(Number(user.value.id!)), {
        onSuccess: () => {
            toast.add({
                severity: 'success',
                summary: 'Successful',
                detail: 'User Deleted',
                life: 3000,
            });
            deleteUserDialog.value = false;
            user.value = {};
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to delete user',
                life: 3000,
            });
        },
    });
};

const confirmDeleteSelected = (selected: User[]) => {
    usersToDelete.value = selected;
    deleteUsersDialog.value = true;
};

const deleteSelectedUsers = () => {
    const userIds = usersToDelete.value.map((u) => u.id);

    router.post(
        bulkDelete(),
        { ids: userIds },
        {
            onSuccess: () => {
                toast.add({
                    severity: 'success',
                    summary: 'Successful',
                    detail: 'Users Deleted',
                    life: 3000,
                });
                deleteUsersDialog.value = false;
                usersToDelete.value = [];
            },
            onError: () => {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'Failed to delete users',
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
                :data="users.data"
                :columns="columns"
                :totalRecords="users.total || 0"
                :actions="actions"
                dataKey="id"
                avatarField="name"
                :searchable="true"
                :selectable="authUser.hasPermission('delete_users')"
                :showExport="authUser.hasPermission('export_users')"
                :showCreate="authUser.hasPermission('create_users')"
                :showDelete="authUser.hasPermission('delete_users')"
                :lazy="true"
                :currentSearch="filters?.search || ''"
                @create="openNew"
                @delete="confirmDeleteSelected"
                @search="handleSearch"
                @page="handlePage"
            >
                <!-- Roles Column -->
                <template #roles="{ data }">
                    <div class="flex flex-wrap gap-1">
                        <Tag
                            v-for="role in data.roles"
                            :key="role.id"
                            :value="role.name"
                            class="capitalize"
                        />
                        <span
                            v-if="!data.roles || data.roles.length === 0"
                            class="text-gray-400"
                        >
                            -
                        </span>
                    </div>
                </template>

                <!-- Status Column -->
                <template #status="{ data }">
                    <Tag
                        :value="getVerificationStatus(data.email_verified_at)"
                        :severity="
                            getVerificationSeverity(data.email_verified_at)
                        "
                    />
                </template>
            </Datatable>
        </div>

        <!-- User Form Dialog -->
        <Dialog
            v-model:visible="userDialog"
            :style="{ width: '450px' }"
            header="User Details"
            :modal="true"
        >
            <div class="flex flex-col gap-6">
                <div>
                    <label for="name" class="mb-3 block font-bold">Name</label>
                    <InputText
                        id="name"
                        v-model.trim="user.name"
                        required="true"
                        autofocus
                        :invalid="submitted && !user.name"
                        fluid
                    />
                    <small v-if="submitted && !user.name" class="text-red-500">
                        Name is required.
                    </small>
                </div>

                <div>
                    <label for="email" class="mb-3 block font-bold"
                        >Email</label
                    >
                    <InputText
                        id="email"
                        v-model.trim="user.email"
                        type="email"
                        required="true"
                        :invalid="submitted && !user.email"
                        fluid
                    />
                    <small v-if="submitted && !user.email" class="text-red-500">
                        Email is required.
                    </small>
                </div>

                <div v-if="roles && roles.length > 0">
                    <label for="roles" class="mb-3 block font-bold"
                        >Roles</label
                    >
                    <MultiSelect
                        id="roles"
                        v-model="user.role_ids"
                        :options="roles"
                        optionLabel="name"
                        optionValue="id"
                        placeholder="Select Roles"
                        fluid
                    />
                </div>
            </div>

            <template #footer>
                <Button
                    label="Cancel"
                    icon="pi pi-times"
                    text
                    @click="hideDialog"
                />
                <Button label="Save" icon="pi pi-check" @click="saveUser" />
            </template>
        </Dialog>

        <!-- Delete Single User Dialog -->
        <Dialog
            v-model:visible="deleteUserDialog"
            :style="{ width: '450px' }"
            header="Confirm"
            :modal="true"
        >
            <div class="flex items-center gap-4">
                <i class="pi pi-exclamation-triangle !text-3xl" />
                <span v-if="user">
                    Are you sure you want to delete <b>{{ user.name }}</b
                    >?
                </span>
            </div>
            <template #footer>
                <Button
                    label="No"
                    icon="pi pi-times"
                    text
                    @click="deleteUserDialog = false"
                    severity="secondary"
                />
                <Button
                    label="Yes"
                    icon="pi pi-check"
                    @click="deleteUser"
                    severity="danger"
                />
            </template>
        </Dialog>

        <!-- Delete Multiple Users Dialog -->
        <Dialog
            v-model:visible="deleteUsersDialog"
            :style="{ width: '450px' }"
            header="Confirm"
            :modal="true"
        >
            <div class="flex items-center gap-4">
                <i class="pi pi-exclamation-triangle !text-3xl" />
                <span>Are you sure you want to delete the selected users?</span>
            </div>
            <template #footer>
                <Button
                    label="No"
                    icon="pi pi-times"
                    text
                    @click="deleteUsersDialog = false"
                    severity="secondary"
                />
                <Button
                    label="Yes"
                    icon="pi pi-check"
                    @click="deleteSelectedUsers"
                    severity="danger"
                />
            </template>
        </Dialog>
    </AppLayout>
</template>
