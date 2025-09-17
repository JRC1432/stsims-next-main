<template>
    <Head title="Programs"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Programs Management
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
                :items="page.props.programs.data"
                :pagination="{
                    total: page.props.programs.total,
                    perPage: page.props.programs.per_page,
                    currentPage: page.props.programs.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                v-model:filters="filters"
                @toggle-modal="toggleModal"
            >
                <!-- You define columns here -->

                <Column field="name" header="Name"></Column>
                <Column field="others" header="Others"></Column>
                <Column class="!text-center">
                    <template #header>
                        <div class="flex justify-center w-full font-semibold">
                            <div>Is Sub</div>
                        </div>
                    </template>
                    <template #body="slotProps">
                        <span
                            :class="[
                                slotProps.data.is_sub
                                    ? 'bg-blue-100 text-blue-600 '
                                    : 'bg-orange-100 text-orange-600',
                                'text-xs font-semibold px-4 py-1 rounded-full',
                            ]"
                        >
                            {{ slotProps.data.is_sub ? "Subprogram" : "Main" }}
                        </span>
                    </template>
                </Column>
                <Column field="scholarship_name" header="Scholarship"></Column>
                <Column field="type_name" header="Type"></Column>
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
    <DialogComponent
        v-model:visible="openModal"
        @submit-form="submitForm(!programsForm.id ? 'create' : 'update')"
        :icons="!programsForm.id ? IconPencilCog : IconPencilCog"
        :loading="programsForm.processing"
        :title="!programsForm.id ? 'Create Dropdown' : 'Edit Dropdown'"
        description="A Dropdown Easily manage dropdowns Records.."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Name"
                type="text"
                v-model="programsForm.name"
            ></inputComponent>
            <inputComponent
                label="Others"
                type="text"
                v-model="programsForm.others"
            ></inputComponent>
            <selectInputComponent
                label="Scholarship"
                id="scholarship"
                :option="dropdownOptions"
                v-model="programsForm.scholarship"
                :filter="true"
            />
            <selectInputComponent
                label="Type"
                id="type"
                :option="dropdownOptions"
                v-model="programsForm.type"
                :filter="true"
            />

            <ButtonSelect
                v-model="programsForm.is_sub"
                :options="newoption"
                labelname="Is Sub ?"
            />
            <ButtonSelect
                v-model="programsForm.is_active"
                :options="newoption"
                labelname="Is Active ?"
            />
        </div>
        <template #popup-message>
            <messageComponent
                v-show="programsForm.hasErrors"
                :message="programsForm.errors"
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
import ButtonSelect from "@/Components/ButtonSelect.vue";
import selectInputComponent from "@/Components/selectInputComponent.vue";
import confirmDialogComponent from "@/Components/confirmDialogComponent.vue";
import {
    IconCheckupList,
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
const dropdownOptions = page.props.dropdownOptions;
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const programsForm = useForm({
    name: "",
    others: "",
    scholarship: "",
    type: "",
    is_sub: null,
    is_active: null,
});
const newoption = [
    { name: "Yes", code: true },
    { name: "No", code: false },
];

const selectedRow = ref(null);
const menu = ref(null);
const loading = ref(false);

function loadPage(page) {
    loading.value = true;
    router.get(
        route("programs.index"),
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
    programsForm.transform((data) => ({
        ...data,
        scholarship: data.scholarship?.id ?? null,
        type: data.type?.id ?? null,
    }));
    switch (type) {
        case "update":
            programsForm.put(route("programs.update", programsForm.id), {
                onSuccess: (res) => {
                    const result = res?.props?.result;
                    if (result) {
                        handleSuccess(result);
                    } else {
                        // fallback success message
                        handleSuccess({
                            status: "success",
                            message: "Updated successfully!",
                        });
                    }
                },
            });
            break;
        case "delete":
            programsForm.delete(
                route("programs.destroy", { region: programsForm.id }),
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

function toggleModal(res) {
    programsForm.clearErrors();
    programsForm.id = res.data?.id;
    programsForm.name = res.data?.name;
    programsForm.others = res.data?.others;
    programsForm.scholarship = {
        id: res.data?.scholarship_id,
        name: res.data?.scholarship_name,
    };
    programsForm.type = {
        id: res.data?.type_id,
        name: res.data?.type_name,
    };
    programsForm.is_sub = res.data?.is_sub;
    programsForm.is_active = res.data?.is_active;
    openModal.value = true;
}

const reload = () => {
    router.reload({
        only: ["programs"],
        preserveState: true,
        preserveScroll: true,
    });
};

function handleSuccess(action) {
    toast.add({
        severity: action.status ?? "success",
        summary: "Success",
        detail: action.message ?? "Operation completed successfully!",
        group: "bc",
        life: 3000,
    });

    openModal.value = false;
    programsForm.reset();
}
</script>
