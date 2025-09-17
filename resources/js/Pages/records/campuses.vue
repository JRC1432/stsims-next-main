<template>
    <Head title="Regions"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Campuses Management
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
                :items="page.props.campuses.data"
                :pagination="{
                    total: page.props.campuses.total,
                    perPage: page.props.campuses.per_page,
                    currentPage: page.props.campuses.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                v-model:filters="filters"
                @toggle-modal="toggleModal"
            >
                <!-- You define columns here -->
                <Column field="name" header="Name"></Column>
                <Column class="!text-center">
                    <template #header>
                        <div class="flex justify-center w-full font-semibold">
                            <div>Abbreviation</div>
                        </div>
                    </template>
                    <template #body="slotProps">
                        <div v-if="slotProps.data.shortcut">
                            {{ slotProps.data.shortcut }}
                        </div>
                        <div v-else class="text-gray-400 italic text-xs">
                            No Abbreviation set
                        </div>
                    </template>
                </Column>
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
                            <IconPennant
                                stroke-width="1.5"
                                size="20"
                            ></IconPennant>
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
        @submit-form="submitForm(!campusesForm.id ? 'create' : 'update')"
        :icons="!campusesForm.id ? IconPennant : IconPencilCog"
        :loading="campusesForm.processing"
        :title="!campusesForm.id ? 'Create Campus' : 'Edit Campus'"
        description="A campus is a location where educational instruction is provided."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Name"
                type="text"
                v-model="campusesForm.name"
            ></inputComponent>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="campusesForm.hasErrors"
                :message="campusesForm.errors"
                message-type="error"
                :icons="IconExclamationCircleFilled"
            ></messageComponent>
        </template>
    </DialogComponent>
    <confirmDialogComponent
        ref="confirmDialog"
        type="delete"
        confirm-label="Yes, Delete this"
        color="danger"
        @confirm="submitForm"
    ></confirmDialogComponent>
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
import ButtonSelect from "@/Components/ButtonSelect.vue";
import {
    IconPennant,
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

const campusesForm = useForm({
    id: null,
    name: null,
});

const selectedRow = ref(null);
const menu = ref(null);
const loading = ref(false);

function loadPage(page) {
    loading.value = true;
    router.get(
        route("campuses.index"),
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
    if (res.type == "create") {
        campusesForm.clearErrors();
        campusesForm.reset();
        openModal.value = true;
    } else {
        campusesForm.clearErrors();
        campusesForm.id = res.data?.id;
        campusesForm.name = res.data?.name;
        campusesForm.shortcut = res.data?.shortcut ?? "";
        campusesForm.is_active = res.data?.is_active;
        openModal.value = true;
    }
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

function submitForm(type) {
    switch (type) {
        case "update":
            campusesForm.put(route("campuses.update", campusesForm.id), {
                onSuccess: (res) => {
                    var result = res.props.result;
                    handleSuccess(result);
                },
            });
            break;
        case "delete":
            campusesForm.delete(
                route("campuses.destroy", {
                    campuses: campusesForm.id,
                }),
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

const reload = () => {
    router.reload({
        only: ["campuses"],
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
    campusesForm.reset();
}
</script>
