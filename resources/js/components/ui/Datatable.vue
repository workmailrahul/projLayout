<script setup lang="ts" generic="T extends Record<string, any>">
import { router } from '@inertiajs/vue3';
import {
    Button,
    Column,
    DataTable,
    IconField,
    InputIcon,
    InputText,
    Toolbar,
} from 'primevue';
import { ref, watch } from 'vue';

interface ColumnConfig {
    field?: string;
    header: string;
    sortable?: boolean;
    exportable?: boolean;
    style?: string;
    bodySlot?: string;
}

interface ActionButton {
    icon: string;
    severity?: 'success' | 'info' | 'warn' | 'danger' | 'secondary' | 'contrast';
    onClick: (data: T) => void;
    tooltip?: string;
    show?: boolean;
}

interface Props {
    data: T[];
    columns: ColumnConfig[];
    totalRecords?: number;
    dataKey?: string;
    searchable?: boolean;
    selectable?: boolean;
    showExport?: boolean;
    showCreate?: boolean;
    showDelete?: boolean;
    createLabel?: string;
    deleteLabel?: string;
    actions?: ActionButton[];
    avatarField?: string;
    lazy?: boolean;
    currentSearch?: string;
}

const props = withDefaults(defineProps<Props>(), {
    totalRecords: 0,
    dataKey: 'id',
    searchable: true,
    selectable: false,
    showExport: false,
    showCreate: false,
    showDelete: false,
    createLabel: 'New',
    deleteLabel: 'Delete',
    lazy: false,
    currentSearch: '',
});

const emit = defineEmits<{
    'create': [];
    'delete': [selected: T[]];
    'export': [];
    'page': [event: any];
    'search': [query: string];
}>();

const dt = ref();
const selectedRows = ref<T[]>([]);
const searchQuery = ref(props.currentSearch);

let searchTimeout: ReturnType<typeof setTimeout>;

// Watch for external search query changes
watch(() => props.currentSearch, (newVal) => {
    searchQuery.value = newVal;
});

const onSearchInput = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        emit('search', searchQuery.value);
    }, 500);
};

const onPage = (event: any) => {
    emit('page', event);
};

const exportCSV = () => {
    dt.value.exportCSV();
    emit('export');
};

const getAvatarInitial = (data: T) => {
    if (!props.avatarField) return '';
    const value = data[props.avatarField];
    return typeof value === 'string' ? value.charAt(0).toUpperCase() : '';
};

const handleCreate = () => {
    emit('create');
};

// const handleDelete = () => {
//     emit('delete', selectedRows.value);
// };

defineExpose({
    exportCSV,
    selectedRows,
});
</script>

<template>
    <DataTable
        ref="dt"
        v-model:selection="selectedRows"
        :value="data"
        :dataKey="dataKey"
        :paginator="true"
        :rows="10"
        :totalRecords="lazy ? totalRecords : data.length"
        :lazy="lazy"
        @page="onPage"
        paginatorTemplate="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport RowsPerPageDropdown"
        :rowsPerPageOptions="[5, 10, 25, 50]"
        currentPageReportTemplate="Showing {first} to {last} of {totalRecords} records"
    >
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <Toolbar v-if="showCreate || showDelete || showExport">
                    <template #start>
                        <Button
                            v-if="showCreate"
                            size="small"
                            :label="createLabel"
                            icon="pi pi-plus"
                            class="mr-2"
                            @click="handleCreate"
                        />
                        <Button
                            v-if="showDelete"
                            size="small"
                            :label="deleteLabel"
                            icon="pi pi-trash"
                            severity="danger"
                            variant="outlined"
                            @click="handleDelete"
                            :disabled="!selectedRows || selectedRows.length === 0"
                        />
                    </template>

                    <template #end>
                        <Button
                            v-if="showExport"
                            size="small"
                            label="Export"
                            icon="pi pi-upload"
                            severity="secondary"
                            @click="exportCSV"
                        />
                    </template>
                </Toolbar>

                <IconField v-if="searchable">
                    <InputIcon>
                        <i class="pi pi-search" />
                    </InputIcon>
                    <InputText
                        v-model="searchQuery"
                        @input="onSearchInput"
                        placeholder="Search..."
                    />
                </IconField>
            </div>
        </template>

        <!-- Selection Column -->
        <Column
            v-if="selectable"
            selectionMode="multiple"
            style="width: 3rem"
            :exportable="false"
        ></Column>

        <!-- Avatar Column -->
        <Column v-if="avatarField" header="Avatar" :exportable="false">
            <template #body="slotProps">
                <div
                    class="bg-primary-100 text-primary-700 flex items-center justify-center rounded-full font-semibold"
                    style="width: 40px; height: 40px"
                >
                    {{ getAvatarInitial(slotProps.data) }}
                </div>
            </template>
        </Column>

        <!-- Dynamic Columns -->
        <Column
            v-for="column in columns"
            :key="column.field || column.header"
            :field="column.field"
            :header="column.header"
            :sortable="column.sortable"
            :exportable="column.exportable !== false"
            :style="column.style"
        >
            <template v-if="column.bodySlot" #body="slotProps">
                <slot :name="column.bodySlot" :data="slotProps.data"></slot>
            </template>
        </Column>

        <!-- Actions Column -->
        <Column
            v-if="actions && actions.length > 0"
            header="Actions"
            :exportable="false"
            style="min-width: 12rem"
        >
            <template #body="slotProps">
                <template v-for="(action, index) in actions" :key="index">
                    <Button
                        v-if="action.show !== false"
                        :icon="action.icon"
                        :severity="action.severity"
                        variant="outlined"
                        rounded
                        :class="{ 'mr-2': index < actions.length - 1 }"
                        @click="action.onClick(slotProps.data)"
                    />
                </template>
            </template>
        </Column>
    </DataTable>
</template>
