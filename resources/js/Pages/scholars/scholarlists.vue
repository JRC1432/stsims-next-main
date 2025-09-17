<template>
    <Head title="Regions"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-5">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Scholars Management
                    </div>
                    <span class="text-[10px] md:text-[12px] text-gray-500"
                        >"Easily manage scholar information, track their status,
                        and monitor scholarship details within the
                        system."</span
                    >
                </div>
                <breadCrumbComponent></breadCrumbComponent>
            </div>
            <div>
                <tableDockComponent
                    @toggle-modal="toggleModal('create')"
                    v-model:filter="filters['global'].value"
                    @toggle-refresh="reload"
                    @toggle-upload="toggleModal('upload')"
                    upload
                ></tableDockComponent>
                <FileUpload
                    ref="fileUpload"
                    mode="basic"
                    customUpload
                    class="!hidden"
                    accept="image/*"
                    auto
                />
            </div>

            <tableComponent
                :items="page.props.scholars.data"
                :pagination="{
                    total: page.props.scholars.total,
                    perPage: page.props.scholars.per_page,
                    currentPage: page.props.scholars.current_page,
                }"
                @paginate="loadPage"
                @selected="selectedRow"
                class="!min-h-fit"
                v-model:filter="filters"
            >
                <Column
                    field="fullname"
                    header="Name"
                    :showFilterOperator="false"
                >
                    <template #filter="{ filterModel }">
                        <InputText
                            v-model="filterModel.value"
                            type="text"
                            class="!text-sm"
                            placeholder="Enter Name"
                        />
                    </template>
                    <template #filterclear="{ filterCallback }">
                        <Button
                            type="button"
                            icon="pi pi-times"
                            @click="filterCallback()"
                            severity="secondary"
                        ></Button>
                    </template>
                    <template #body="props">
                        <div class="flex items-center gap-2">
                            <div
                                class="flex-1"
                                v-if="props.data.spas_id !== null"
                            >
                                <span class="text-gray-400 text-xs">{{
                                    props.data.spas_id
                                }}</span>
                                <div class="text-sm text-blue-500">
                                    {{ props.data?.fullname }}
                                </div>
                            </div>
                            <div v-else>{{ props.data?.fullname }}</div>
                        </div>
                    </template>
                </Column>
                <Column
                    field="schoolSearch"
                    header="School & Course"
                    :showFilterMatchModes="false"
                    :filterMenuStyle="{ width: '14rem' }"
                >
                    <template #body="props">
                        <div class="flex flex-col">
                            <div
                                class="flex-1"
                                v-if="props.data?.school !== null"
                            >
                                <span class="text-gray-400 text-[12px]">{{
                                    props.data.course
                                }}</span>
                                <div class="text-[14px]">
                                    {{ props.data.school }}
                                </div>
                            </div>
                            <div v-else>{{ props.data.course }}</div>
                        </div>
                    </template>
                    <template #filter="{ filterModel }">
                        <MultiSelect
                            v-model="filterModel.value"
                            :options="page.props.school"
                            filter
                            placeholder="Any"
                        >
                            <template #option="slotProps">
                                <div class="flex items-center gap-2">
                                    <span>{{ slotProps.option }}</span>
                                </div>
                            </template>
                        </MultiSelect>
                    </template>
                    <template #filterclear="{ filterCallback }">
                        <Button
                            type="button"
                            icon="pi pi-times"
                            @click="filterCallback()"
                            severity="secondary"
                        ></Button>
                    </template>
                </Column>
                <Column field="scholarType" :showFilterMatchModes="false">
                    <template #header>
                        <div class="flex justify-center w-full font-bold">
                            Type
                        </div>
                    </template>
                    <template #body="props">
                        <div class="flex justify-center items-center">
                            <div
                                v-if="props.data.type === 'Undergraduate'"
                                class="text-[12px] font-semibold px-3 py-1 bg-slate-50 text-slate-500 rounded-[10px] capitalize flex items-center gap-1"
                            >
                                <div>{{ props.data.type }}</div>
                            </div>
                            <div
                                v-else
                                class="text-[12px] font-semibold px-3 py-1 bg-stone-50 text-stone-500 rounded-[10px] capitalize flex items-center gap-1"
                            >
                                <div>{{ props.data.type }}</div>
                            </div>
                        </div>
                    </template>
                    <template #filter="{ filterModel }">
                        <MultiSelect
                            v-model="filterModel.value"
                            :options="page.props.type"
                            placeholder="Any"
                        >
                            <template #option="slotProps">
                                <div class="flex items-center gap-2">
                                    <span>{{ slotProps.option }}</span>
                                </div>
                            </template>
                        </MultiSelect>
                    </template>
                    <template #filterclear="{ filterCallback }">
                        <Button
                            type="button"
                            icon="pi pi-times"
                            @click="filterCallback()"
                            severity="secondary"
                        ></Button>
                    </template>
                </Column>
                <Column field="program_name">
                    <template #header>
                        <div class="flex justify-center w-full font-bold">
                            Program
                        </div>
                    </template>
                    <template #body="props">
                        <div class="flex justify-center items-center">
                            <div
                                class="fflex justify-center items-center"
                                v-if="props.data?.dropdown_name !== null"
                            >
                                <div class="text-[14px]">
                                    {{ props.data.dropdown_name }} -
                                    {{ props.data.program_name }}
                                </div>
                            </div>
                        </div>
                    </template>
                </Column>
                <Column
                    field="scholarStatus"
                    :showFilterMatchModes="false"
                    :filterMenuStyle="{ width: '14rem' }"
                >
                    <template #header>
                        <div class="flex justify-center w-full font-bold">
                            Status
                        </div>
                    </template>
                    <template #body="props">
                        <div class="flex justify-center items-center">
                            <span
                                :style="{
                                    backgroundColor:
                                        '#' + props.data.status_color,
                                    color: '#' + props.data.status_others,
                                }"
                                class="text-[12px] px-3 py-1 rounded-[10px] capitalize flex items-center gap-1"
                            >
                                {{ props.data.status_name }}
                            </span>
                        </div>
                    </template>
                    <template #filter="{ filterModel }">
                        <MultiSelect
                            v-model="filterModel.value"
                            :options="page.props.status"
                            placeholder="Any"
                        >
                            <template #option="slotProps">
                                <div class="flex items-center gap-2">
                                    <span>{{ slotProps.option }}</span>
                                </div>
                            </template>
                        </MultiSelect>
                    </template>
                    <template #filterclear="{ filterCallback }">
                        <Button
                            type="button"
                            icon="pi pi-times"
                            @click="filterCallback()"
                            severity="secondary"
                        ></Button>
                    </template>
                </Column>
                <Column field="awardedYear" :showFilterMatchModes="false">
                    <template #header>
                        <div class="flex justify-center w-full font-bold">
                            Year Awarded
                        </div>
                    </template>
                    <template #body="props">
                        <div class="flex justify-center items-center">
                            <div class="">{{ props.data.awarded_year }}</div>
                        </div>
                    </template>
                    <template #filter="{ filterModel }">
                        <MultiSelect
                            v-model="filterModel.value"
                            :options="page.props.year"
                            placeholder="Any"
                        >
                            <template #option="slotProps">
                                <div class="flex items-center gap-2">
                                    <span>{{ slotProps.option }}</span>
                                </div>
                            </template>
                        </MultiSelect>
                    </template>
                    <template #filterclear="{ filterCallback }">
                        <Button
                            type="button"
                            icon="pi pi-times"
                            @click="filterCallback()"
                            severity="secondary"
                        ></Button>
                    </template>
                </Column>
            </tableComponent>
            <drawerPartials
                v-model:visible="openDrawer"
                :details="selected"
            ></drawerPartials>
        </div>
    </AppLayout>
    <DialogComponent
        v-model:visible="openModal"
        @submit-form="submitForm(!scholarForm.id ? 'create' : 'update')"
        :icons="!scholarForm.id ? IconUserPlus : IconUserEdit"
        :loading="scholarForm.processing"
        :title="!scholarForm.id ? 'Create Scholar' : 'Edit Scholar'"
        description="Fill out the form below to add a new scholar or update an existing record."
    >
        <div class="flex flex-col gap-5">
            <div class="flex gap-1 justify-between">
                <inputComponent
                    label="SPAS ID"
                    type="mask"
                    mask="U-9999-99-99999"
                    class="w-64"
                    v-model="scholarForm.spas_id"
                ></inputComponent>
            </div>
            <div class="flex gap-2 justify-between">
                <inputComponent
                    label="Last Name"
                    type="text"
                    id="lname"
                    v-model="scholarForm.lname"
                ></inputComponent>
                <inputComponent
                    label="First Name"
                    id="fname"
                    type="text"
                    v-model="scholarForm.fname"
                ></inputComponent>
                <inputComponent
                    label="Middle Name"
                    id="mname"
                    type="text"
                    v-model="scholarForm.mname"
                ></inputComponent>
                <inputComponent
                    label="Suffix"
                    class="w-20"
                    id="suffix"
                    type="text"
                    v-model="scholarForm.suffix"
                ></inputComponent>
            </div>
            <div class="flex gap-2">
                <inputComponent
                    label="Birthdate"
                    type="date"
                    id="birthdate"
                    class="w-full"
                    v-model="scholarForm.birthdate"
                ></inputComponent>
                <inputComponent
                    label="Sex"
                    id="sex"
                    type="text"
                    class="w-full"
                    v-model="scholarForm.sex"
                ></inputComponent>
            </div>
            <div class="flex gap-2">
                <inputComponent
                    label="Contact No."
                    type="text"
                    id="contact_no"
                    class="w-full"
                    v-model="scholarForm.contact_no"
                ></inputComponent>
                <inputComponent
                    label="Email"
                    id="email"
                    type="email"
                    class="w-full"
                    v-model="scholarForm.sex"
                ></inputComponent>
            </div>
        </div>

        <!-- <div class="flex flex-col gap-5">
            <inputComponent
                label="Name"
                type="text"
                v-model="agenciesForm.name"
            ></inputComponent>
            <colorPickerComponent
                v-model="agenciesForm.color"
                label="Color"
                id="role-color"
            ></colorPickerComponent>
            <inputComponent
                type="textarea"
                v-model="agenciesForm.description"
                label="Description"
            ></inputComponent>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="agenciesForm.hasErrors"
                :message="agenciesForm.errors"
                message-type="error"
                :icons="IconExclamationCircleFilled"
            ></messageComponent>
        </template> -->
    </DialogComponent>
    <DialogComponent
        v-model:visible="openUpload"
        @submit-form="submitForm(!scholarForm.id ? 'create' : 'update')"
        :icons="!scholarForm.id ? IconUserPlus : IconUserEdit"
        :loading="scholarForm.processing"
        title="Upload Scholars using CSV"
        description="Upload a list of scholars in bulk by importing a properly formatted CSV file."
    >
        <div class="flex flex-col gap-5">
            <FileUpload></FileUpload>
        </div>

        <!-- <div class="flex flex-col gap-5">
            <inputComponent
                label="Name"
                type="text"
                v-model="agenciesForm.name"
            ></inputComponent>
            <colorPickerComponent
                v-model="agenciesForm.color"
                label="Color"
                id="role-color"
            ></colorPickerComponent>
            <inputComponent
                type="textarea"
                v-model="agenciesForm.description"
                label="Description"
            ></inputComponent>
        </div>
        <template #popup-message>
            <messageComponent
                v-show="agenciesForm.hasErrors"
                :message="agenciesForm.errors"
                message-type="error"
                :icons="IconExclamationCircleFilled"
            ></messageComponent>
        </template> -->
    </DialogComponent>
</template>

<script setup>
import AppLayout from "@/Layouts/AuthenticatedLayout.vue";
import inputComponent from "@/Components/inputComponent.vue";
import tableDockComponent from "@/Components/tableDockComponent.vue";
import drawerPartials from "./partials/drawerPartials.vue";
import tableComponent from "@/Components/tables/AdvanceTable.vue";
import FileUpload from "@/Components/FileUploads/DefaultUpload.vue";
import breadCrumbComponent from "@/Components/breadCrumbComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import DialogComponent from "@/Components/DialogComponent.vue";
import messageComponent from "@/Components/messageComponent.vue";
import selectInputComponent from "@/Components/selectInputComponent.vue";
import ButtonSelect from "@/Components/ButtonSelect.vue";
import confirmDialogComponent from "@/Components/confirmDialogComponent.vue";
import { IconUserPlus, IconUserEdit, IconFileTypeCsv } from "@tabler/icons-vue";
import { Head, useForm, usePage, router } from "@inertiajs/vue3";
import { ref, computed, watch } from "vue";
import { FilterMatchMode, FilterOperator } from "@primevue/core/api";
import { useToast } from "primevue/usetoast";
import { Button } from "primevue";

const openDrawer = ref(false);
const fileUpload = ref(null);
const selected = ref([]);
const toast = useToast();

const page = usePage();
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
    fullname: {
        operator: FilterOperator.OR,
        constraints: [
            {
                value: null,
                matchMode: FilterMatchMode.STARTS_WITH,
            },
        ],
    },
    schoolSearch: { value: null, matchMode: FilterMatchMode.IN },
    scholarType: { value: null, matchMode: FilterMatchMode.IN },
    scholarStatus: { value: null, matchMode: FilterMatchMode.IN },
    awardedYear: { value: null, matchMode: FilterMatchMode.IN },
});
const openUpload = ref(false);
const openModal = ref(false);
const scholarForm = useForm({
    id: null,
    fname: "",
    lname: "",
    mname: "",
    suffix: "",
    spas_id: "",
    description: "",
    birthdate: "",
    sex: "",
    processing: false,
});
const loading = ref(false);

const reload = () => {
    router.visit("scholars", {
        only: ["scholars"],
        preserveState: true,
        preserveScroll: true,
        fresh: true,
    });
};

function toggleModal(res) {
    if (res == "create") {
        openModal.value = true;
    } else if (res === "upload") {
        openUpload.value = true;
    } else {
        openModal.value = true;
    }
}

const selectedRow = (event) => {
    selected.value = event;
    localStorage.setItem("previousUrl", window.location.href);

    openDrawer.value = true;
    router.visit(route("scholars.show", { scholar: event.spas_id }), {
        preserveState: true,
        replace: false,
    });
};

function loadPage(page) {
    const globalSearch = filters.value.global.value;
    const fullname = filters.value.fullname;
    const schoolSearch = filters.value.schoolSearch.value;
    const typeSearch = filters.value.scholarType.value;
    const statusSearch = filters.value.scholarStatus.value;
    const yearSearch = filters.value.awardedYear.value;
    router.get(
        route("scholars.index"),
        {
            page,
            search: globalSearch,
            fullname: fullname,
            school: schoolSearch,
            type: typeSearch,
            status: statusSearch,
            year: yearSearch,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
}

watch(
    [
        () => filters.value.global.value,
        () => filters.value.fullname,
        () => filters.value.schoolSearch.value,
        () => filters.value.scholarType.value,
        () => filters.value.scholarStatus.value,
        () => filters.value.awardedYear.value,
    ],
    () => {
        loadPage(1);
    }
);
</script>
