<template>
    <DataTable
        :value="items"
        paginator
        :rows="pagination.perPage"
        :totalRecords="pagination.total"
        removableSort
        v-model:filters="filter"
        :lazy="true"
        :first="(pagination.currentPage - 1) * pagination.perPage"
        :loading="loading"
        @page="onPageChange"
        dataKey="id"
        @rowSelect="onRowSelected"
        selectionMode="single"
        filterDisplay="menu"
        responsiveLayout="scroll"
    >
        <!-- Slot for columns -->
        <slot></slot>

        <template #paginatorstart>
            <div class="text-gray-500">
                Showing
                <span class="font-semibold">{{
                    (pagination.currentPage - 1) * pagination.perPage + 1
                }}</span>
                to
                <span class="font-semibold">{{
                    Math.min(
                        pagination.currentPage * pagination.perPage,
                        pagination.total
                    )
                }}</span>
                of
                <span class="font-semibold">{{ pagination.total }}</span>
                entries
            </div>
        </template>
        <template #empty>
            <div class="flex justify-center font-semibold items-center gap-2">
                <IconZoomExclamation class="text-slate-400" />
                <div>No records available.</div>
            </div>
        </template>
    </DataTable>
</template>

<script setup>
import { IconZoomExclamation } from "@tabler/icons-vue";
import { defineProps, defineEmits } from "vue";

const props = defineProps({
    items: [Array, Object],
    pagination: Object,
    loading: Boolean,
});

const emit = defineEmits(["paginate", "selected"]);
const filter = defineModel("filter", { required: true });

function onPageChange(event) {
    const page = event.page + 1;
    emit("paginate", page);
}

function onRowSelected(event) {
    emit("selected", event.data);
}
</script>

<style scoped>
::v-deep(.p-paginator) {
    justify-content: right;
}

::v-deep(.p-paginator .p-paginator-page),
::v-deep(.p-paginator .p-paginator-first),
::v-deep(.p-paginator .p-paginator-prev),
::v-deep(.p-paginator .p-paginator-next),
::v-deep(.p-paginator .p-paginator-last) {
    border-radius: 10px !important;
    padding: 0.5rem 0.75rem;
}

::v-deep(.p-datatable-paginator-bottom) {
    margin-top: 1rem;
    border: none !important;
}

::v-deep(.p-paginator-current) {
    order: -1; /* Push current page report to the left */
    margin-right: 1rem !important;
    display: block;
}
</style>
