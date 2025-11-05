<script setup lang="ts">
import { destroy } from '@/routes/users';
import { router } from '@inertiajs/vue3';
import { Button, Dialog } from 'primevue';
import { useToast } from 'primevue/usetoast';

interface Props {
    user: any;
    open: boolean;
}

const props = defineProps<Props>();
const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const toast = useToast();

const deleteUser = () => {
    router.delete(destroy(Number(props.user.id)), {
        onSuccess: () => {
            toast.add({
                severity: 'success',
                summary: 'Successful',
                detail: 'User Deleted',
                life: 3000,
            });
            emit('update:open', false);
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

const closeDialog = () => {
    emit('update:open', false);
};
</script>

<template>
    <Dialog
        :visible="open"
        @update:visible="emit('update:open', $event)"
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
                @click="closeDialog"
                severity="secondary"
                variant="text"
            />
            <Button
                label="Yes"
                icon="pi pi-check"
                @click="deleteUser"
                severity="danger"
            />
        </template>
    </Dialog>
</template>
