<template>
    <Head title="Provinces"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Provinces Management
                    </div>
                    <span class="text-[10px] md:text-[12px] text-gray-500"
                        >"A province is a territorial and administrative
                        division within a country, typically functioning as a
                        local level of government below the national level.
                        "</span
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
                :items="page.props.provinces.data"
                :pagination="{
                    total: page.props.provinces.total,
                    perPage: page.props.provinces.per_page,
                    currentPage: page.props.provinces.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                @toggle-modal="toggleModal"
                v-model:filters="filters"
            >
                <!-- You define columns here -->
                <Column field="code" header="Code"></Column>
                <Column field="region_code" header="Region Code"></Column>
                <Column field="name" header="Name" class="uppercase"></Column>
                <Column field="old_name" header="Old Name">
                    <template #body="slotProps">
                        <div class="uppercase" v-if="slotProps.data.old_name">
                            {{ slotProps.data.old_name }}
                        </div>
                        <div v-else class="text-gray-400 text-[12px] italic">
                            Not Applicable
                        </div>
                    </template>
                </Column>
                <Column field="id" class="!p-[1px]">
                    <template #header>
                        <div class="flex justify-end w-full m-2">
                            <IconMapPin
                                stroke-width="1.5"
                                size="20"
                            ></IconMapPin>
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
        @submit-form="submitForm(!provincesForm.id ? 'create' : 'update')"
        :icons="!provincesForm.id ? IconMapPinPlus : IconMapPinCog"
        :loading="provincesForm.processing"
        :title="!provincesForm.id ? 'Create Region' : 'Edit Region'"
        description="A region can be a government-designated area used for administrative or political purposes."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Code"
                type="text"
                v-model="provincesForm.code"
                :disable="!!provincesForm.id"
            ></inputComponent>
            <selectInputComponent
                label="Region Code"
                id="provinces"
                :option="provinceOptions"
                v-model="provincesForm.region_code"
                :filter="true"
            />

            <inputComponent
                label="Name"
                type="text"
                v-model="provincesForm.name"
            ></inputComponent>
            <inputComponent
                label="Old Name"
                type="text"
                v-model="provincesForm.old_name"
            ></inputComponent>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="provincesForm.hasErrors"
                :message="provincesForm.errors"
                message-type="error"
                :icons="IconExclamationCircleFilled"
            ></messageComponent>
        </template>
    </DialogComponent>
</template>

<script setup>
import AppLayout from "@/Layouts/AuthenticatedLayout.vue";
import inputComponent from "@/Components/inputComponent.vue";
import selectInputComponent from "@/Components/selectInputComponent.vue";
import tableDockComponent from "@/Components/tableDockComponent.vue";
import tableComponent from "@/Components/tableComponent.vue";
import breadCrumbComponent from "@/Components/breadCrumbComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import DialogComponent from "@/Components/DialogComponent.vue";
import messageComponent from "@/Components/messageComponent.vue";
import confirmDialogComponent from "@/Components/confirmDialogComponent.vue";
import {
    IconMapPin,
    IconMapPinCog,
    IconMapPinPlus,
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
const provinceOptions = page.props.provinceOptions;
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const provincesForm = useForm({
    code: null,
    name: null,
    old_name: null,
    region_code: null,
});

const selectedRow = ref(null);
const menu = ref(null);
const loading = ref(false);

function loadPage(page) {
    loading.value = true;
    router.get(
        route("provinces.index"),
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
    provincesForm.clearErrors();
    provincesForm.id = res.data?.id;
    provincesForm.code = res.data?.code;
    provincesForm.name = res.data?.name;
    provincesForm.old_name = res.data?.old_name ?? "";
    provincesForm.region_code = {
        id: res.data?.region_code,
        name: res.data?.region_code,
    };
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

function submitForm(type) {
    switch (type) {
        case "update":
            provincesForm.put(route("provinces.update", provincesForm.id), {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;
        case "delete":
            provincesForm.delete(
                route("provinces.destroy", { province: provincesForm.id }),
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
        only: ["provinces"],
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
    provincesForm.reset();
}
</script>
