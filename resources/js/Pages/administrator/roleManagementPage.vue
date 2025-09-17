<template>
    <Head title="Roles"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Role Management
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
            ></tableDockComponent>

            <tableComponent
                :items="page.props.roles.data"
                class="!min-h-fit"
                @toggle-modal="toggleModal"
                v-model:filters="filters"
                @paginate="loadPage"
                :pagination="{
                    total: page.props.roles.total,
                    perPage: page.props.roles.per_page,
                    currentPage: page.props.roles.current_page,
                }"
            >
                <Column
                    field="name"
                    header="Name"
                    sortable
                    class="w-[40%] md:w-[60%]"
                >
                    <template #body="props">
                        <div class="text-[14px] flex items-center gap-2">
                            <Badge
                                :style="'background-color:#' + props.data.color"
                            ></Badge>
                            {{ props.data.name }}
                        </div>
                        <span class="text-gray-400 text-[12px]">{{
                            props.data.description
                        }}</span>
                    </template>
                </Column>
                <Column field="formatted_date" header="Created Date"> </Column>
                <Column header="Users">
                    <template #body="props">
                        <div v-if="props.data.user?.length != 0">
                            <AvatarGroup>
                                <Avatar
                                    v-for="user in props.data.user.slice(0, 5)"
                                    :key="user.id"
                                    :label="user.email.charAt(0).toUpperCase()"
                                    v-tooltip.top="user.email"
                                    shape="circle"
                                    size="small"
                                    :style="{
                                        backgroundColor: '#ece9fc',
                                        color: '#2a1261',
                                    }"
                                />

                                <Avatar
                                    v-if="props.data.user.length > 5"
                                    :label="`+${props.data.user.length - 5}`"
                                    shape="circle"
                                    size="small"
                                    :style="{
                                        backgroundColor: '#d3d3d3',
                                        color: '#333',
                                        fontWeight: 'bold',
                                    }"
                                />
                            </AvatarGroup>
                        </div>
                        <div v-else>
                            <span class="text-gray-400 text-[12px] italic"
                                >No users available</span
                            >
                        </div>
                    </template>
                </Column>
                <Column field="id" class="!p-[1px]">
                    <template #header>
                        <div class="flex justify-end w-full m-2">
                            <IconSettings
                                stroke-width="1.5"
                                size="20"
                            ></IconSettings>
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
                                                size="20"
                                                stroke-width="1.5"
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
        @submit-form="submitForm(!roleForm.id ? 'create' : 'update')"
        :icons="!roleForm.id ? IconUserPlus : IconUserEdit"
        :loading="roleForm.processing"
        :title="!roleForm.id ? 'Create Role' : 'Edit Role'"
        description="A role defines the tasks and responsibilities allowed for a user."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Name"
                type="text"
                v-model="roleForm.name"
            ></inputComponent>
            <colorPickerComponent
                v-model="roleForm.color"
                label="Color"
                id="role-color"
            ></colorPickerComponent>
            <inputComponent
                type="textarea"
                v-model="roleForm.description"
                label="Description"
            ></inputComponent>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="roleForm.hasErrors"
                :message="roleForm.errors"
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
import colorPickerComponent from "@/Components/colorPickerComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import DialogComponent from "@/Components/DialogComponent.vue";
import messageComponent from "@/Components/messageComponent.vue";
import confirmDialogComponent from "@/Components/confirmDialogComponent.vue";
import {
    IconUserPlus,
    IconExclamationCircleFilled,
    IconUserEdit,
    IconSettings,
    IconPencilCog,
    IconTrash,
} from "@tabler/icons-vue";
import { Head, useForm, usePage, router } from "@inertiajs/vue3";
import { ref, computed, watch } from "vue";
import { FilterMatchMode } from "@primevue/core/api";
import { useToast } from "primevue/usetoast";

const toast = useToast();
const page = usePage();
const openModal = ref(false);
const confirmDialog = ref(null);
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});
const menu = ref(null);
const selectedRow = ref(null);
const roleForm = useForm({
    id: null,
    name: "",
    color: "9faceb",
    description: "",
});
const loading = ref(false);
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
            command: () => {
                DeleteRow({ data: selectedRow.value });
            },
        },
    ];
});
const toggleOption = (event, rowData) => {
    selectedRow.value = rowData;
    menu.value.toggle(event);
};

const reload = () => {
    router.reload({
        only: ["role"],
        preserveState: true,
        preserveScroll: true,
    });
};

const DeleteRow = (res) => {
    roleForm.id = res.data?.id;
    confirmDialog.value.triggerConfirm();
};

function toggleModal(res) {
    if (res.type == "create") {
        roleForm.clearErrors();
        roleForm.reset();
        openModal.value = true;
    } else {
        roleForm.clearErrors();
        roleForm.id = res.data?.id;
        roleForm.name = res.data?.name;
        roleForm.color = res.data?.color;
        roleForm.description = res.data?.description;
        openModal.value = true;
    }
}

function loadPage(page) {
    loading.value = true;
    router.get(
        route("role.index"),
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
        loadPage(1);
    }
);

function submitForm(type) {
    switch (type) {
        case "update":
            roleForm.put(route("role.update", { role: roleForm.id }), {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;
        case "delete":
            roleForm.delete(route("role.destroy", { role: roleForm.id }), {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;

        default:
            roleForm.post(route("role.store"), {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;
    }
}

function handleSuccess(action) {
    toast.add({
        severity: action.status,
        summary: "Success",
        detail: action.message,
        group: "bc",
        life: 3000,
    });

    openModal.value = false;
    roleForm.reset();
}
</script>
