<template>
    <Head title="Municipalities"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Municipalities Management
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
                :items="page.props.municipalities.data"
                :pagination="{
                    total: page.props.municipalities.total,
                    perPage: page.props.municipalities.per_page,
                    currentPage: page.props.municipalities.current_page,
                }"
                @paginate="loadPage"
                class="!min-h-fit"
                @toggle-modal="toggleModal"
                v-model:filters="filters"
            >
                <Column field="code" header="Code"></Column>
                <Column field="province_code" header="Province Code">
                    <template #body="slotProps">
                        <div class="" v-if="slotProps.data.province_code">
                            {{ slotProps.data.province_code }}
                        </div>
                        <div v-else class="text-gray-400 text-[12px] italic">
                            Not Applicable
                        </div>
                    </template>
                </Column>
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
                <Column field="district" header="District"></Column>

                <Column field="zipcode" header="Zip Code">
                    <template #body="slotProps">
                        <div class="" v-if="slotProps.data.zipcode">
                            {{ slotProps.data.zipcode }}
                        </div>
                        <div v-else class="text-gray-400 text-[12px] italic">
                            Not Applicable
                        </div>
                    </template>
                </Column>
                <Column>
                    <template #header>
                        <div class="flex justify-center w-full">
                            <div class="font-bold">Municipality</div>
                        </div>
                    </template>
                    <template #body="slotProps">
                        <div class="flex justify-center w-full">
                            <span
                                :class="[
                                    slotProps.data.is_municipality
                                        ? 'bg-green-100 text-green-600 '
                                        : 'bg-red-100 text-red-600',
                                    'text-xs font-semibold px-4 py-1 rounded-full',
                                ]"
                            >
                                {{
                                    slotProps.data.is_municipality
                                        ? "YES"
                                        : "NO"
                                }}
                            </span>
                        </div>
                    </template>
                </Column>
                <Column>
                    <template #header>
                        <div class="flex justify-center w-full">
                            <div class="font-bold">Chartered</div>
                        </div>
                    </template>
                    <template #body="slotProps">
                        <div class="flex justify-center w-full">
                            <span
                                :class="[
                                    slotProps.data.is_chartered
                                        ? 'bg-green-100 text-green-600 '
                                        : 'bg-red-100 text-red-600',
                                    'text-xs font-semibold px-4 py-1 rounded-full',
                                ]"
                            >
                                {{ slotProps.data.is_chartered ? "YES" : "NO" }}
                            </span>
                        </div>
                    </template>
                </Column>
                <Column field="id" class="!p-[1px]">
                    <template #header>
                        <div class="flex justify-end w-full m-2">
                            <IconBuildingBank
                                stroke-width="1.5"
                                size="20"
                            ></IconBuildingBank>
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
        @submit-form="submitForm(!municipalitiesForm.id ? 'create' : 'update')"
        :icons="!municipalitiesForm.id ? IconPencilPlus : IconPencilCog"
        :loading="municipalitiesForm.processing"
        :title="
            !municipalitiesForm.id
                ? 'Create Municipalities'
                : 'Edit Municipalities'
        "
        description="Municipalities are administrative divisions within a country that typically represent a city, town, or other local government unit."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Code"
                type="text"
                v-model="municipalitiesForm.code"
                :disable="!!municipalitiesForm.id"
            ></inputComponent>
            <selectInputComponent
                label="Province Code"
                id="class"
                :option="municipalitiesOptions"
                v-model="municipalitiesForm.province_code"
                :filter="true"
            />
            <inputComponent
                label="Name"
                type="text"
                v-model="municipalitiesForm.name"
            ></inputComponent>
            <inputComponent
                label="Old Name"
                type="text"
                v-model="municipalitiesForm.old_name"
            ></inputComponent>
            <inputComponent
                label="District"
                type="text"
                v-model="municipalitiesForm.district"
            ></inputComponent>
            <inputComponent
                label="Zip Code"
                type="text"
                v-model="municipalitiesForm.zipcode"
            ></inputComponent>
            <div class="flex w-full items-center gap-4">
                <ButtonSelect
                    v-model="municipalitiesForm.is_municipality"
                    :options="newoption"
                    labelname="Is Municipality"
                />
                <ButtonSelect
                    v-model="municipalitiesForm.is_chartered"
                    :options="newoption"
                    labelname="Is Chartered"
                />
            </div>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="municipalitiesForm.hasErrors"
                :message="municipalitiesForm.errors"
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
import {
    IconBuildingBank,
    IconPencilPlus,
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
const municipalitiesOptions = page.props.municipalitiesOptions;
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const municipalitiesForm = useForm({
    code: null,
    name: "",
    old_name: "",
    is_municipality: null,
    is_chartered: null,
    district: null,
    zipcode: null,
    province_code: null,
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
        route("municipalities.index"),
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
    municipalitiesForm.clearErrors();
    municipalitiesForm.id = res.data?.id;
    municipalitiesForm.code = res.data?.code;
    municipalitiesForm.name = res.data?.name;
    municipalitiesForm.old_name = res.data?.old_name ?? "";
    municipalitiesForm.is_municipality = res.data?.is_municipality;
    municipalitiesForm.is_chartered = res.data?.is_chartered;
    municipalitiesForm.district = res.data?.district ?? "";
    municipalitiesForm.zipcode = res.data?.zipcode ?? "";
    municipalitiesForm.province_code = {
        id: res.data?.province_code,
        name: res.data?.province_code,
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
            municipalitiesForm.put(
                route("municipalities.update", municipalitiesForm.id),
                {
                    onSuccess: (res) => {
                        var result = res.props.flash;
                        handleSuccess(result);
                    },
                }
            );
            break;
        case "delete":
            municipalitiesForm.delete(
                route("municipalities.destroy", {
                    municipality: municipalitiesForm.id,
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
        only: ["municipalities"],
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
    municipalitiesForm.reset();
}
</script>
