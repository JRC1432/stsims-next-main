<template>
    <Head title="Regions"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Regions Management
                    </div>
                    <span class="text-[10px] md:text-[12px] text-gray-500"
                        >"Easily manage who can access and do what within the
                        system."</span
                    >
                </div>
                <breadCrumbComponent></breadCrumbComponent>
            </div>
            <tableDockComponent
                v-model:filter="filters['global'].value"
                @toggle-refresh="reload"
                :disable="true"
            ></tableDockComponent>
            <tableComponent
                :items="page.props.regions.data"
                :pagination="{
                    total: page.props.regions.total,
                    perPage: page.props.regions.per_page,
                    currentPage: page.props.regions.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                v-model:filters="filters"
                @toggle-modal="toggleModal"
            >
                <!-- You define columns here -->
                <Column field="code" header="Code"></Column>
                <Column field="name" header="Name"></Column>
                <Column field="region" header="Region"></Column>
                <Column field="island" header="Island"></Column>
                <Column field="id" class="!p-[1px]">
                    <template #header>
                        <div class="flex justify-end w-full m-2">
                            <IconMap2 stroke-width="1.5" size="20"></IconMap2>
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
    <DialogComponent
        v-model:visible="openModal"
        @submit-form="submitForm(!regionsForm.id ? 'create' : 'update')"
        :icons="!regionsForm.id ? IconMapPlus : IconMapCog"
        :loading="regionsForm.processing"
        :title="!regionsForm.id ? 'Create Region' : 'Edit Region'"
        description="A region can be a government-designated area used for administrative or political purposes."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Code"
                type="text"
                v-model="regionsForm.code"
                :disable="!!regionsForm.id"
            ></inputComponent>
            <inputComponent
                label="Name"
                type="text"
                v-model="regionsForm.name"
            ></inputComponent>
            <inputComponent
                label="Region"
                type="text"
                v-model="regionsForm.region"
            ></inputComponent>
            <inputComponent
                label="Island"
                type="text"
                v-model="regionsForm.island"
            ></inputComponent>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="regionsForm.hasErrors"
                :message="regionsForm.errors"
                message-type="error"
                :icons="IconExclamationCircleFilled"
            ></messageComponent>
        </template>
    </DialogComponent>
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
import {
    IconMapPlus,
    IconMapCog,
    IconMap2,
    IconPencilCog,
    IconTrash,
    IconExclamationCircleFilled,
} from "@tabler/icons-vue";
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

const regionsForm = useForm({
    code: null,
    name: null,
    region: null,
    island: null,
});

const selectedRow = ref(null);
const menu = ref(null);
const loading = ref(false);

function loadPage(page) {
    loading.value = true;
    router.get(
        route("regions.index"),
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

function submitForm(type) {
    switch (type) {
        case "update":
            regionsForm.put(route("regions.update", regionsForm.id), {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;
        case "delete":
            regionsForm.delete(
                route("regions.destroy", { region: regionsForm.id }),
                {
                    onSuccess: (res) => {
                        var result = res.props.result;
                        handleSuccess(result);
                    },
                }
            );
            break;
    }
}

function toggleModal(res) {
    regionsForm.clearErrors();
    regionsForm.id = res.data?.id;
    regionsForm.code = res.data?.code;
    regionsForm.name = res.data?.name;
    regionsForm.region = res.data?.region;
    regionsForm.island = res.data?.island;
    openModal.value = true;
}

const toggleOption = (event, rowData) => {
    selectedRow.value = rowData;
    menu.value.toggle(event);
};

const menuItems = computed(() => {
    if (!selectedRow.value) return [];

    return [
        {
            label: "Edit",
            icon: IconPencilCog,
            class: "text-blue-500",
            command: () => {
                toggleModal({
                    type: "edit",
                    data: selectedRow.value,
                });
            },
        },
        {
            label: "Delete",
            icon: IconTrash,
            class: "text-red-500",
            disabled: true,
            command: () => {
                DeleteRow({ data: selectedRow.value });
            },
        },
    ];
});
const reload = () => {
    router.reload({
        only: ["regions"],
        preserveState: true,
        preserveScroll: true,
    });
};
function handleSuccess(action) {
    toast.add({
        severity: action.status,
        summary: "Success",
        detail: action.message,
        group: "bc",
        life: 3000,
    });

    openModal.value = false;
    regionsForm.reset();
}
</script>
