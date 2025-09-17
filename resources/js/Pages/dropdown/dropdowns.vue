<template>
    <Head title="Dropdowns" />
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Dropdowns Management
                    </div>
                    <span class="text-[10px] md:text-[12px] text-gray-500">
                        "Easily manage dropdowns Records."
                    </span>
                </div>
                <breadCrumbComponent />
            </div>

            <!-- ✅ Tabs that control active type -->
            <Tabs v-model:value="tabIndex">
                <TabList>
                    <Tab :value="0" @click="changeTab('school')">School</Tab>
                    <Tab :value="1" @click="changeTab('course')">Courses</Tab>
                    <Tab :value="2" @click="changeTab('category')"
                        >Category</Tab
                    >
                </TabList>

                <TabPanels>
                    <!-- ✅ Only ONE Panel since same table -->
                    <TabPanel :value="tabIndex">
                        <!-- Filter / Dock -->
                        <tableDockComponent
                            @toggle-modal="toggleModal"
                            v-model:filter="filters['global'].value"
                            @toggle-refresh="reload"
                            :disable="true"
                        />

                        <!-- ✅ Table -->
                        <tableComponent
                            :items="page.props.dropdowns.data"
                            :pagination="{
                                total: page.props.dropdowns.total,
                                perPage: page.props.dropdowns.per_page,
                                currentPage: page.props.dropdowns.current_page,
                            }"
                            @paginate="loadPage"
                            v-model:filters="filters"
                            @toggle-modal="toggleModal"
                        >
                            <Column field="name" header="Name" />
                            <Column
                                field="classification"
                                header="Classification"
                            />
                            <Column field="type" header="Type" />
                            <Column field="color" header="Color" />
                            <Column field="others" header="Others" />

                            <!-- Status Column -->
                            <Column>
                                <template #header>
                                    <div class="flex justify-center">
                                        Status
                                    </div>
                                </template>
                                <template #body="slotProps">
                                    <span
                                        :class="[
                                            slotProps.data.is_active
                                                ? 'bg-green-100 text-green-600'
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
                                </template>
                            </Column>

                            <!-- Options Column -->
                            <Column>
                                <template #header>
                                    <div class="flex justify-end">
                                        <IconCheckupList size="20" />
                                    </div>
                                </template>
                                <template #body="prop">
                                    <div class="flex justify-end">
                                        <Button
                                            text
                                            v-tooltip.top="'Options'"
                                            rounded
                                            size="small"
                                            icon="pi pi-ellipsis-v"
                                            @click="
                                                (e) =>
                                                    toggleOption(e, prop.data)
                                            "
                                        />
                                        <Menu
                                            ref="menu"
                                            :model="menuItems"
                                            :popup="true"
                                        />
                                    </div>
                                </template>
                            </Column>
                        </tableComponent>
                    </TabPanel>
                </TabPanels>
            </Tabs>
        </div>
    </AppLayout>

    <DialogComponent
        v-model:visible="openModal"
        @submit-form="submitForm(!dropdownsForm.id ? 'create' : 'update')"
        :icons="!dropdownsForm.id ? IconPencilCog : IconPencilCog"
        :loading="dropdownsForm.processing"
        :title="!dropdownsForm.id ? 'Create Dropdown' : 'Edit Dropdown'"
        description="A Dropdown Easily manage dropdowns Records.."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Name"
                type="text"
                v-model="dropdownsForm.name"
            ></inputComponent>
            <selectInputComponent
                label="Classification"
                id="classification"
                :option="classOptions"
                v-model="dropdownsForm.classification"
                :filter="true"
            />
            <selectInputComponent
                label="Type"
                id="type"
                :option="typeOptions"
                v-model="dropdownsForm.type"
                :filter="true"
            />
            <inputComponent
                label="Colors"
                type="text"
                v-model="dropdownsForm.color"
            ></inputComponent>

            <inputComponent
                label="Others"
                type="text"
                v-model="dropdownsForm.others"
            ></inputComponent>
            <ButtonSelect
                v-model="dropdownsForm.is_active"
                :options="newoption"
                labelname="Is Active ?"
            />
        </div>
        <template #popup-message>
            <messageComponent
                v-show="dropdownsForm.hasErrors"
                :message="dropdownsForm.errors"
                message-type="error"
                :icons="IconExclamationCircleFilled"
            ></messageComponent>
        </template>
    </DialogComponent>
</template>

<script setup>
import AppLayout from "@/Layouts/AuthenticatedLayout.vue";
import breadCrumbComponent from "@/Components/breadCrumbComponent.vue";
import tableDockComponent from "@/Components/tableDockComponent.vue";
import tableComponent from "@/Components/tableComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import inputComponent from "@/Components/inputComponent.vue";
import selectInputComponent from "@/Components/selectInputComponent.vue";
import DialogComponent from "@/Components/DialogComponent.vue";
import ButtonSelect from "@/Components/ButtonSelect.vue";
import messageComponent from "@/Components/messageComponent.vue";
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

// Toast + Page Props
const toast = useToast();
const page = usePage();
const classOptions = computed(() => {
    return (page.props.classOptions || []).map((classification) => ({
        name: classification, // ✅ match what the component expects
        value: classification, // still store the actual value
    }));
});
const typeOptions = computed(() => {
    return (page.props.typeOptions || []).map((type) => ({
        name: type, // ✅ match what the component expects
        value: type, // still store the actual value
    }));
});

// ✅ Filters (for global search)
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

// ✅ Active tab from backend OR default to school
const activeTab = ref(page.props.type || "school");

// ✅ Tab index sync (0 = school, 1 = course, 2 = category)
const tabIndex = ref(
    activeTab.value === "course" ? 1 : activeTab.value === "category" ? 2 : 0
);

// ✅ Modal + selected row
const openModal = ref(false);
const newoption = [
    { name: "Yes", code: true },
    { name: "No", code: false },
];

const dropdownsForm = useForm({
    name: "",
    classification: "",
    type: "",
    color: "",
    others: "",
    is_active: null,
});
const selectedRow = ref(null);
const menu = ref(null);
const loading = ref(false);

// ✅ When tab changes
function changeTab(type) {
    activeTab.value = type;
    if (type === "school") tabIndex.value = 0;
    if (type === "course") tabIndex.value = 1;
    if (type === "category") tabIndex.value = 2;
    loadPage(1); // fetch new data for this tab
}

// ✅ Load Page (pagination/search/tab aware)
function loadPage(pageNum) {
    loading.value = true;
    router.get(
        route("dropdowns.index", { type: activeTab.value }),
        { page: pageNum, search: filters.value.global.value }, // ✅ preserve search
        {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => (loading.value = false),
        }
    );
}

// ✅ Watch search filter ONLY
watch(
    () => filters.value.global.value,
    () => {
        loadPage(1); // reload when user types
    }
);

// ✅ Row option dropdown
const toggleOption = (event, rowData) => {
    selectedRow.value = rowData;
    menu.value.toggle(event);
};

// ✅ Menu items for options column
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
    if (typeof dropdownsForm.classification === "object") {
        dropdownsForm.classification = dropdownsForm.classification.value;
    }
    if (typeof dropdownsForm.type === "object") {
        dropdownsForm.type = dropdownsForm.type.value;
    }

    switch (type) {
        case "update":
            dropdownsForm.put(route("dropdowns.update", dropdownsForm.id), {
                onSuccess: () => {
                    // Try to get flash result, fallback to static success
                    const result = usePage().props.result || {
                        status: "success",
                        message:
                            "Dropdown record has been successfully updated!",
                    };
                    handleSuccess(result);
                },
                onError: () => {
                    toast.add({
                        severity: "error",
                        summary: "Update Failed",
                        detail: "Please check the form inputs.",
                        life: 3000,
                    });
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

// ✅ Open Modal
function toggleModal(res) {
    dropdownsForm.clearErrors();
    dropdownsForm.id = res.data?.id;
    dropdownsForm.name = res.data?.name;
    dropdownsForm.classification = res.data?.classification;
    dropdownsForm.classification = {
        name: res.data?.classification,
        value: res.data?.classification,
    };
    dropdownsForm.type = {
        name: res.data?.type,
        value: res.data?.type,
    };
    dropdownsForm.color = res.data?.color;
    dropdownsForm.others = res.data?.others;
    dropdownsForm.is_active = res.data?.is_active;
    openModal.value = true;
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
    dropdownsForm.reset();
}

// ✅ Reload same data
const reload = () => {
    router.reload({
        only: ["dropdowns"],
        preserveState: true,
        preserveScroll: true,
    });
};
</script>
