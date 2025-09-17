<template>
    <Head title="Barangay"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Barangay Management
                    </div>
                    <span class="text-[10px] md:text-[12px] text-gray-500"
                        >"Easily manage who can access and do what within the
                        system."</span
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
                :items="page.props.barangay.data"
                :pagination="{
                    total: page.props.barangay.total,
                    perPage: page.props.barangay.per_page,
                    currentPage: page.props.barangay.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                @toggle-modal="toggleModal"
                v-model:filters="filters"
            >
                <!-- You define columns here -->
                <Column field="code" header="Code"></Column>
                <Column field="name" header="Name" class="uppercase"></Column>
                <Column field="old_name" header="Old Name">
                    <template #body="slotProps">
                        <div class="" v-if="slotProps.data.old_name">
                            {{ slotProps.data.old_name }}
                        </div>
                        <div v-else class="text-gray-400 text-[12px] italic">
                            Not Applicable
                        </div>
                    </template>
                </Column>
                <Column field="district" header="District">
                    <template #body="slotProps">
                        <div class="" v-if="slotProps.data.district">
                            {{ slotProps.data.district }}
                        </div>
                        <div v-else class="text-gray-400 text-[12px] italic">
                            Not Applicable
                        </div>
                    </template>
                </Column>
                <Column field="id" class="!p-[1px]">
                    <template #header>
                        <div class="flex justify-end w-full m-2">
                            <IconHomeCog
                                stroke-width="1.5"
                                size="20"
                            ></IconHomeCog>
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
        @submit-form="submitForm(!barangayForm.id ? 'create' : 'update')"
        :icons="!barangayForm.id ? IconHomeSpark : IconHomeEdit"
        :loading="barangayForm.processing"
        :title="!barangayForm.id ? 'Create Barangay' : 'Edit Barangay'"
        description="A barangay is the smallest administrative division in the Philippines and is the basic political unit of government. "
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Code"
                type="text"
                v-model="barangayForm.code"
            ></inputComponent>
            <inputComponent
                label="Name"
                type="text"
                v-model="barangayForm.name"
            ></inputComponent>
            <inputComponent
                label="Old Name"
                type="text"
                v-model="barangayForm.old_name"
            ></inputComponent>
            <inputComponent
                label="District"
                type="text"
                v-model="barangayForm.district"
            ></inputComponent>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="barangayForm.hasErrors"
                :message="barangayForm.errors"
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
import {
    IconHomeSpark,
    IconHomeEdit,
    IconHomeCancel,
    IconHomeCog,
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

const barangayForm = useForm({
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
        route("barangay.index"),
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
        barangayForm.clearErrors();
        barangayForm.reset();
        openModal.value = true;
    } else {
        barangayForm.clearErrors();
        barangayForm.id = res.data?.id;
        barangayForm.code = res.data?.code;
        barangayForm.name = res.data?.name;
        barangayForm.old_name = res.data?.old_name ?? "";
        barangayForm.district = res.data?.district ?? "";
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
            icon: IconHomeCog,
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
            icon: IconHomeCancel,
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
            barangayForm.put(route("barangay.update", barangayForm.id), {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;
        case "delete":
            barangayForm.delete(
                route("barangay.destroy", {
                    barangay: barangayForm.id,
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
        only: ["barangay"],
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
    barangayForm.reset();
}
</script>
