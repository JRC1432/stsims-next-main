<template>
    <Head title="Users"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        User Management
                    </div>
                    <span class="text-[10px] md:text-[12px] text-gray-500"
                        >"Manage user roles, permissions, and access levels
                        within the system."</span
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
                :items="page.props.user.data"
                :filters="filters"
                @toggle-modal="toggleModal"
                v-model:filters="filters"
                @paginate="loadPage"
                :pagination="{
                    total: page.props.user.total,
                    perPage: page.props.user.per_page,
                    currentPage: page.props.user.current_page,
                }"
            >
                <Column
                    field="fullname"
                    header="Name"
                    sortable
                    style="width: 30%"
                >
                    <template #body="props">
                        <div class="flex items-center gap-2">
                            <Avatar
                                v-if="!props.data.avatar"
                                :label="
                                    props.data.email.charAt(0).toUpperCase()
                                "
                                shape="circle"
                                size="medium"
                                style="
                                    background-color: #ece9fc;
                                    color: #2a1261;
                                "
                            />
                            <Avatar
                                v-else
                                :image="props.data.avatar"
                                shape="circle"
                                size="medium"
                                style="
                                    background-color: #ece9fc;
                                    color: #2a1261;
                                "
                            />
                            <div
                                class="flex-1"
                                v-if="props.data?.fullname !== null"
                            >
                                <div class="text-[14px]">
                                    {{ props.data.fullname }}
                                </div>
                                <span class="text-gray-400 text-[12px]">{{
                                    props.data.email
                                }}</span>
                            </div>
                            <div v-else>{{ props.data.email }}</div>
                        </div>
                    </template>
                </Column>
                <Column field="role_name" header="Role">
                    <template #body="props">
                        <div class="text-[14px] flex items-center gap-2">
                            <Badge
                                :style="
                                    'background-color:#' + props.data.role_color
                                "
                            ></Badge>
                            {{ props.data.role_name }}
                        </div>
                    </template>
                </Column>

                <Column field="format_date">
                    <template #header>
                        <div class="flex justify-center w-full font-bold">
                            Added On
                        </div>
                    </template>
                    <template #body="props">
                        <div class="flex justify-center items-center">
                            <div class="">{{ props.data.format_date }}</div>
                        </div>
                    </template>
                </Column>
                <Column field="status">
                    <template #header>
                        <div class="flex justify-center w-full font-bold">
                            Status
                        </div>
                    </template>
                    <template #body="props">
                        <div
                            class="flex items-center justify-center w-full gap-2"
                        >
                            <div
                                v-if="props.data.status === 'active'"
                                class="text-[12px] font-semibold px-3 py-1 bg-green-50 text-green-500 rounded-[10px] capitalize flex items-center gap-1"
                            >
                                <IconCircleCheckFilled
                                    stroke-width="2"
                                    size="16"
                                />
                                <div>{{ props.data.status }}</div>
                            </div>
                            <div
                                v-else-if="props.data.status === 'locked'"
                                class="text-[12px] font-semibold px-3 py-1 bg-gray-50 text-gray-500 rounded-[10px] capitalize flex items-center gap-1"
                            >
                                <IconLockFilled stroke-width="2" size="16" />
                                <div>{{ props.data.status }}</div>
                            </div>
                            <div
                                v-else-if="props.data.status === 'new'"
                                class="text-[12px] font-semibold px-3 py-1 bg-yellow-50 text-yellow-500 rounded-[10px] capitalize flex items-center gap-1"
                            >
                                <IconCircleDashedCheck
                                    stroke-width="2"
                                    size="16"
                                />
                                <div>Pending</div>
                            </div>
                            <div
                                v-else-if="props.data.status === 'deactive'"
                                class="text-[12px] font-semibold px-3 py-1 bg-red-50 text-red-500 rounded-[10px] capitalize flex items-center gap-1"
                            >
                                <IconCircleXFilled stroke-width="2" size="16" />
                                <div>Deactive</div>
                            </div>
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
                                :disabled="
                                    prop.data.status === 'new' ? true : false
                                "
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
        @submit-form="submitForm(!userForm.id ? 'create' : 'update')"
        :icons="!userForm.id ? IconUserPlus : IconUserEdit"
        :loading="userForm.processing"
        :title="!userForm.id ? 'Create User' : 'Edit User'"
        description="A role defines the tasks and responsibilities allowed for a user."
    >
        <div class="flex flex-col gap-5">
            <div class="flex gap-3 capitalize">
                <inputComponent
                    label="First Name"
                    class="flex-1"
                    id="fname"
                    type="text"
                    v-model="userForm.fname"
                ></inputComponent>
                <inputComponent
                    label="Last Name"
                    class="flex-1"
                    id="lname"
                    type="text"
                    v-model="userForm.lname"
                ></inputComponent>
            </div>

            <inputComponent
                label="Email"
                id="email"
                type="text"
                v-model="userForm.email"
            ></inputComponent>
            <selectInputComponent
                label="Role"
                id="role"
                :option="page.props.roles"
                v-model="userForm.role"
            ></selectInputComponent>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="userForm.hasErrors"
                :message="userForm.errors"
                message-type="error"
                :icons="IconExclamationCircleFilled"
            ></messageComponent>
        </template>
    </DialogComponent>

    <confirmDialogComponent
        ref="confirmDialog"
        :type="selectedRow.status === 'active' ? 'delete' : 'active'"
        :icon="
            selectedRow.status === 'deactive' ? IconUserCheck : IconUserCancel
        "
        :confirm-label="
            selectedRow.status === 'active'
                ? 'Yes, deactive this'
                : 'Yes, active this'
        "
        :color="selectedRow.status === 'active' ? 'danger' : 'success'"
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
import selectInputComponent from "@/Components/selectInputComponent.vue";
import {
    IconUserPlus,
    IconExclamationCircleFilled,
    IconUserEdit,
    IconCircleXFilled,
    IconSettings,
    IconLockFilled,
    IconCircleDashedCheck,
    IconUserQuestion,
    IconCircleCheckFilled,
    IconTrash,
    IconCircleX,
    IconUserCancel,
    IconUserCheck,
    IconCircleCheck,
    IconPencilCog,
} from "@tabler/icons-vue";
import { Head, useForm, usePage, router } from "@inertiajs/vue3";
import { ref, computed, watch } from "vue";
import { FilterMatchMode } from "@primevue/core/api";
import { useToast } from "primevue/usetoast";

const toast = useToast();
const page = usePage();
const loading = ref(false);
const openModal = ref(false);
const confirmDialog = ref(null);

const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});
const menu = ref(null);
const selectedRow = ref([]);
const userForm = useForm({
    id: null,
    email: "",
    fname: "",
    lname: "",
    role: [],
});

const menuItems = computed(() => {
    if (!selectedRow.value) return [];

    return [
        {
            label: "View ",
            icon: IconUserQuestion,
            class: "text-blue-500",
            command: () => {
                toggleModal({
                    type: "edit",
                    data: selectedRow.value,
                });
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
            label:
                selectedRow.value.status == "deactive"
                    ? "Activate"
                    : "Deactivate ",
            icon:
                selectedRow.value.status === "deactive"
                    ? IconCircleCheck
                    : IconCircleX,
            class:
                selectedRow.value.status === "deactive"
                    ? " text-green-500"
                    : "text-red-500",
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
        only: ["user"],
    });
};

const DeleteRow = (res) => {
    userForm.id = res.data?.id;
    confirmDialog.value.triggerConfirm();
};

function toggleModal(res) {
    if (res.type == "create") {
        userForm.clearErrors();
        userForm.reset();
        openModal.value = true;
    } else {
        userForm.clearErrors();
        userForm.id = res.data?.id;
        userForm.fname = res.data?.fname;
        userForm.lname = res.data?.lname;
        userForm.email = res.data?.email;
        userForm.role = { id: res.data?.role_id, name: res.data?.role_name };

        openModal.value = true;
    }
}

function loadPage(page) {
    loading.value = true;
    router.get(
        route("user.index"),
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
            userForm.put(route("user.update", userForm.id), {
                onSuccess: () => {
                    handleSuccess("updated");
                },
            });
            break;
        case "delete":
            userForm.delete(route("user.destroy", userForm.id), {
                onSuccess: () => {
                    handleSuccess("Deleted");
                },
            });
            break;

        default:
            userForm.post(route("user.store"), {
                onSuccess: () => {
                    handleSuccess("created");
                },
            });
            break;
    }
}

function handleSuccess(action) {
    toast.add({
        severity: "success",
        summary: "Success",
        detail: `User successfully ${action}`,
        group: "bc",
        life: 3000,
    });

    openModal.value = false;
    userForm.reset();
}
</script>
