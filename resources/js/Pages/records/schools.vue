<template>
    <Head title="Schools"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Schools Management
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
                :items="page.props.schools.data"
                :pagination="{
                    total: page.props.schools.total,
                    perPage: page.props.schools.per_page,
                    currentPage: page.props.schools.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                v-model:filters="filters"
                @toggle-modal="toggleModal"
            >
                <!-- You define columns here -->
                <Column field="name" header="Name"></Column>
                <Column field="shortcut" header="Abbreviation"></Column>
                <Column field="d_name" header="Class"></Column>
                <!-- <Column field="combiner" header="Combiner"></Column> -->
                <Column class="!text-center">
                    <template #header>
                        <div class="flex justify-center w-full font-semibold">
                            <div>Campuses</div>
                        </div>
                    </template>

                    <template #body="slotProps">
                        <div class="font-semibold">
                            {{ slotProps.data.campus_count }}
                        </div>
                    </template>
                </Column>
                <Column>
                    <template #header>
                        <div class="flex justify-center w-full font-semibold">
                            <div>Status</div>
                        </div>
                    </template>
                    <template #body="slotProps">
                        <div class="text-center">
                            <span
                                :class="[
                                    slotProps.data.is_active
                                        ? 'bg-green-100 text-green-600 '
                                        : 'bg-red-100 text-red-600',
                                    'text-xs font-semibold px-4 py-1 rounded-full',
                                ]"
                            >
                                {{
                                    slotProps.data.is_active
                                        ? "Active"
                                        : "Inactive"
                                }}
                            </span>
                        </div>
                    </template>
                </Column>

                <Column field="id" class="!p-[1px]">
                    <template #header>
                        <div class="flex justify-end w-full m-2">
                            <IconBuildings
                                stroke-width="1.5"
                                size="20"
                            ></IconBuildings>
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
        @submit-form="submitForm(!schoolsForm.id ? 'create' : 'update')"
        :icons="!schoolsForm.id ? IconPencilCog : IconPencilCog"
        :loading="schoolsForm.processing"
        :title="!schoolsForm.id ? 'Create Schools' : 'Edit Schools'"
        description="Schools are educational institutions designed to provide learning spaces and environments for students."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Name"
                type="text"
                v-model="schoolsForm.name"
            ></inputComponent>

            <inputComponent
                label="Abbreviation"
                type="text"
                v-model="schoolsForm.shortcut"
            ></inputComponent>
            <selectInputComponent
                label="Class"
                id="class_id"
                :option="classOptions"
                v-model="schoolsForm.class_id"
                :filter="true"
            />

            <ButtonSelect
                v-model="schoolsForm.is_active"
                :options="newoption"
                labelname="Is Active ?"
            />
        </div>
        <template #popup-message>
            <messageComponent
                v-show="schoolsForm.hasErrors"
                :message="schoolsForm.errors"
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
import selectInputComponent from "@/Components/selectInputComponent.vue";
import ButtonSelect from "@/Components/ButtonSelect.vue";
import DefaultDrawers from "@/Components/drawers/DefaultDrawers.vue";
import confirmDialogComponent from "@/Components/confirmDialogComponent.vue";
import {
    IconBuildings,
    IconEyeShare,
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

const classOptions = page.props.classOptions;
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const schoolcampus = ref({ data: [] });

const schoolsForm = useForm({
    id: null,
    name: null,
    shortcut: null,
    class_id: null,
    is_active: null,
});

const selectedRow = ref(null);
const menu = ref(null);
const loading = ref(false);

const newoption = [
    { name: "Yes", code: true },
    { name: "No", code: false },
];

function loadPage(page) {
    loading.value = true;
    router.get(
        route("schools.index"),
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
    schoolsForm.clearErrors();
    schoolsForm.id = res.data?.id;
    schoolsForm.name = res.data?.name;
    schoolsForm.shortcut = res.data?.shortcut ?? "";
    schoolsForm.class_id = classOptions.find(
        (opt) => opt.id === res.data.class_id
    );
    schoolsForm.is_active = res.data?.is_active;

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
            label: "View",
            icon: IconEyeShare,
            class: "text-blue-500",
            command: () => {
                console.log(selectedRow.value.id);
                router.get(
                    route("records.schoolcampus.index", selectedRow.value.id)
                );
            },
        },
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
    const payload = {
        id: schoolsForm.id,
        name: schoolsForm.name,
        shortcut: schoolsForm.shortcut,
        class_id: schoolsForm.class_id?.id ?? null,
        is_active: schoolsForm.is_active,
    };

    switch (type) {
        case "update":
            router.put(route("schools.update", schoolsForm.id), payload, {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;
        case "delete":
            router.delete(
                route("schools.destroy", { municipality: schoolsForm.id }),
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
        only: ["schools"],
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
    schoolsForm.reset();
}
</script>
