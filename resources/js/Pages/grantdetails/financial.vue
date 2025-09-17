<template>
    <Head title="financial"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Financial Management
                    </div>
                    <span class="text-[10px] md:text-[12px] text-gray-500"
                        >"Easily manage Scholarship Financial Records."</span
                    >
                </div>
                <breadCrumbComponent></breadCrumbComponent>
            </div>
            <tableDockComponent
                @toggle-modal="toggleModal"
                v-model:filter="filters['global'].value"
                @toggle-refresh="reload"
                :disable="true"
            ></tableDockComponent>
            <tableComponent
                :items="page.props.financial.data"
                :pagination="{
                    total: page.props.financial.total,
                    perPage: page.props.financial.per_page,
                    currentPage: page.props.financial.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                v-model:filters="filters"
                @toggle-modal="toggleModal"
            >
                <!-- You define columns here -->

                <Column field="lastname" header="Name">
                    <template #body="props">
                        <div class="flex items-center gap-2">
                            <div
                                class="flex-1"
                                v-if="props.data?.lastname !== null"
                            >
                                <span class="text-gray-400 text-xs">{{
                                    props.data.spas_id
                                }}</span>
                                <div class="text-sm">
                                    {{ props.data.lastname }},
                                    {{ props.data.firstname }}
                                </div>
                            </div>
                            <div v-else>{{ props.data.spas_id }}</div>
                        </div>
                    </template>
                </Column>
                <Column field="awarded_year" header="Year of Award"></Column>

                <Column class="!text-center">
                    <template #header>
                        <div class="flex justify-center w-full font-semibold">
                            <div>Status</div>
                        </div>
                    </template>
                    <template #body="slotProps">
                        <span
                            :class="[
                                slotProps.data.is_active
                                    ? 'bg-green-100 text-green-600 '
                                    : 'bg-red-100 text-red-600',
                                'text-xs font-semibold px-4 py-1 rounded-full',
                            ]"
                        >
                            {{
                                slotProps.data.is_active ? "Active" : "Inactive"
                            }}
                        </span>
                    </template>
                </Column>
                <Column field="id" class="!p-[1px]">
                    <template #header>
                        <div class="flex justify-end w-full m-2">
                            <IconCheckupList
                                stroke-width="1.5"
                                size="20"
                            ></IconCheckupList>
                        </div>
                    </template>
                    <template #body="prop">
                        <div class="flex w-full justify-end">
                            <Button
                                text
                                v-tooltip.top="'Options'"
                                rounded
                                size="small"
                                severity="secondary"
                                icon="pi pi-ellipsis-v"
                                @click="(e) => toggleOption(e, prop.data)"
                            />
                            <Menu ref="menu" :model="menuItems" :popup="true">
                                <template #item="{ item, props }">
                                    <a
                                        v-ripple
                                        class="flex items-center"
                                        v-bind="props.action"
                                        @click="item.command"
                                    >
                                        <div>
                                            <component
                                                :is="item.icon"
                                                :class="item.class"
                                                size="16"
                                            ></component>
                                        </div>
                                        <span class="ml-2">{{
                                            item.label
                                        }}</span>
                                    </a>
                                </template>
                            </Menu>
                        </div>
                    </template>
                </Column>
            </tableComponent>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AuthenticatedLayout.vue";
import inputComponent from "@/Components/inputComponent.vue";
import tableDockComponent from "@/Components/tableDockComponent.vue";
import tableComponent from "@/Components/tableComponent.vue";
import breadCrumbComponent from "@/Components/breadCrumbComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import DialogComponent from "@/Components/DialogComponent.vue";
import messageComponent from "@/Components/messageComponent.vue";
import confirmDialogComponent from "@/Components/confirmDialogComponent.vue";
import { IconCheckupList } from "@tabler/icons-vue";
import { Head, useForm, usePage, router } from "@inertiajs/vue3";
import { ref, computed, watch } from "vue";
import { FilterMatchMode } from "@primevue/core/api";
import { useToast } from "primevue/usetoast";

const openModal = ref(false);

const toast = useToast();
const page = usePage();
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const financialForm = useForm({
    code: null,
    name: "",
    old_name: "",
    district: "",
});

const selectedRow = ref(null);
const menu = ref(null);
const loading = ref(false);

function loadPage(page) {
    loading.value = true;
    router.get(
        route("financial.index"),
        { page, search: filters.value.global.value },
        {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => (loading.value = false),
        }
    );
}

watch(
    () => filters.value.global.value,
    (val) => {
        loadPage(1); // 👈 call with page 1 whenever filter changes
    }
);

function toggleModal(res) {
    financialForm.clearErrors();
    financialForm.id = res.data?.id;
    financialForm.code = res.data?.code;
    financialForm.name = res.data?.name;
    financialForm.region = res.data?.region;
    financialForm.island = res.data?.island;
    openModal.value = true;
}

const reload = () => {
    router.reload({
        only: ["financial"],
        preserveState: true,
        preserveScroll: true,
    });
};
</script>
