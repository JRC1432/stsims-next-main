<template>
    <Head title="Regions"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Courses Management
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
                :items="page.props.courses.data"
                :pagination="{
                    total: page.props.courses.total,
                    perPage: page.props.courses.per_page,
                    currentPage: page.props.courses.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                v-model:filters="filters"
                @toggle-modal="toggleModal"
            >
                <!-- You define columns here -->

                <Column field="name" header="Name">
                    <template #body="slotProps">
                        <div class="" v-if="slotProps.data.name">
                            {{ slotProps.data.name }}
                        </div>
                        <div v-else class="text-gray-400 text-[12px] italic">
                            Please update to add a course name
                        </div>
                    </template>
                </Column>
                <Column field="shortcut" header="Shortcut"></Column>

                <Column field="abbreviation" header="Abbreviation">
                    <template #body="slotProps">
                        <div class="" v-if="slotProps.data.abbreviation">
                            {{ slotProps.data.abbreviation }}
                        </div>
                        <div v-else class="text-gray-400 text-[12px] italic">
                            Not Set
                        </div>
                    </template>
                </Column>

                <Column field="others" header="Others">
                    <template #body="slotProps">
                        <div class="" v-if="slotProps.data.others">
                            {{ slotProps.data.others }}
                        </div>
                        <div v-else class="text-gray-400 text-[12px] italic">
                            Not Set
                        </div>
                    </template>
                </Column>
                <Column field="is_active" header="Status">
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
        @submit-form="submitForm(!coursesForm.id ? 'create' : 'update')"
        :icons="!coursesForm.id ? IconPencilCog : IconPencilCog"
        :loading="coursesForm.processing"
        :title="!coursesForm.id ? 'Create Courses' : 'Edit Courses'"
        description="Courses are educational programs designed to provide learning experiences for students."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Name"
                type="text"
                v-model="coursesForm.name"
            ></inputComponent>

            <inputComponent
                label="Shortcut"
                type="text"
                v-model="coursesForm.shortcut"
            ></inputComponent>
            <inputComponent
                label="Abbreviation"
                type="text"
                v-model="coursesForm.abbreviation"
            ></inputComponent>
            <inputComponent
                label="Others"
                type="text"
                v-model="coursesForm.others"
            ></inputComponent>
            <ButtonSelect
                v-model="coursesForm.is_active"
                :options="newoption"
                labelname="Is Active ?"
            />
        </div>
        <template #popup-message>
            <messageComponent
                v-show="coursesForm.hasErrors"
                :message="coursesForm.errors"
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

const coursesForm = useForm({
    name: "",
    shortcut: "",
    abbreviation: "",
    others: "",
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
        route("courses.index"),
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
    coursesForm.clearErrors();
    coursesForm.id = res.data?.id;
    coursesForm.name = res.data?.name ?? "";
    coursesForm.shortcut = res.data?.shortcut ?? "";
    coursesForm.abbreviation = res.data?.abbreviation ?? "";
    coursesForm.others = res.data?.others ?? "";
    coursesForm.is_active = res.data?.is_active;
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
            coursesForm.put(route("courses.update", coursesForm.id), {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;
        case "delete":
            coursesForm.delete(
                route("courses.destroy", { municipality: coursesForm.id }),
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
//

const reload = () => {
    router.reload({
        only: ["courses"],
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
    coursesForm.reset();
}
</script>
