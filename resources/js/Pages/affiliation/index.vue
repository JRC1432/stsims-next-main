<template>
    <Head title="Schools"></Head>
    <toastComponent />
    <AppLayout>
        <div class="w-full lg:h-full border border-blue-100 rounded-xl">
            <div
                class="w-full bg-blue-100 rounded-t-xl lg:h-[15%] flex flex-col lg:flex-row p-3 gap-6"
            >
                <div class="flex items-start lg:items-center gap-3 lg:w-[70%]">
                    <Avatar
                        :label="page.props.result.name.charAt(0).toUpperCase()"
                        class="!bg-blue-600 !text-white"
                        shape="circle"
                        size="xlarge"
                    />
                    <div class="flex-1 leading-relaxed">
                        <div class="text-xl font-semibold">
                            {{ page.props.result.name }}
                        </div>
                        <div
                            class="flex flex-col md:flex-row items-center gap-1"
                        >
                            <div class="flex items-start md:items-center gap-1">
                                <IconMapPinFilled size="16" />
                                <div class="text-gray-500 leading-[17px]">
                                    {{ page.props.result.address }}
                                    {{ page.props.result.barangay }},
                                    {{ page.props.result.municipality }},
                                    {{ page.props.result.province }},
                                    {{ page.props.result.region }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="lg:w-[30%] items-end flex justify-evenly gap-2 text-[16px]"
                >
                    <div class="flex items-center gap-2">
                        <div class="bg-blue-600 text-white p-2 rounded-[11px]">
                            <IconPennant size="20" />
                        </div>

                        <div class="flex-1 leading-none">
                            <span class="text-[12px] text-gray-500"
                                >Campus:</span
                            >
                            <div class="leading-[17px]">
                                {{ page.props.result.campus }}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="bg-blue-600 text-white p-2 rounded-[11px]">
                            <IconBuildings size="20" />
                        </div>

                        <div class="flex-1 leading-none">
                            <span class="text-[12px] text-gray-500"
                                >Class:</span
                            >
                            <div class="leading-[17px]">
                                {{ page.props.result.class }}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="bg-blue-600 text-white p-2 rounded-[11px]">
                            <IconCalendarWeek size="20" />
                        </div>

                        <div class="flex-1 leading-none">
                            <span class="text-[12px] text-gray-500">Term:</span>
                            <div class="leading-[17px]">
                                {{ page.props.result.term }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="flex flex-col lg:flex-row lg:h-[85%] p-5 gap-3 bg-gray-50 rounded-b-xl"
            >
                <div
                    class="lg:w-[70%] h-full rounded-xl p-3 flex flex-col bg-white gap-5"
                >
                    <div class="flex w-full gap-2">
                        <Button
                            @click="tabs = 0"
                            class="!px-5 !rounded-[15px] h-full flex"
                            :outlined="tabs !== 0"
                        >
                            <IconSchool size="20" />
                            <div class="text-xs">Courses</div>
                        </Button>
                        <Button
                            @click="tabs = 1"
                            class="!px-5 !rounded-[15px] h-full flex"
                            :outlined="tabs !== 1"
                        >
                            <IconCalendarWeek size="20" />
                            <div class="text-xs">Semesters</div>
                        </Button>
                        <Button
                            @click="tabs = 2"
                            class="!px-5 !rounded-[15px] h-full flex"
                            :outlined="tabs !== 2"
                        >
                            <IconStars size="20" />
                            <div class="text-xs">Gradings</div>
                        </Button>
                    </div>
                    <div
                        class="h-full w-full flex flex-col gap-4 overflow-auto p-2"
                    >
                        <tableDockComponent
                            @toggle-modal="toggleModal"
                            v-model:filter="filters['global'].value"
                        />

                        <DataTable
                            :value="page.props.course"
                            scrollable
                            v-if="tabs == 0"
                        >
                            <template #empty>
                                <div
                                    class="flex justify-center font-semibold items-center gap-2"
                                >
                                    <IconZoomExclamation
                                        class="text-slate-400"
                                    />
                                    <div>No records available.</div>
                                </div>
                            </template>
                            <Column field="name" header="Course"></Column>
                            <Column field="type">
                                <template #header>
                                    <div class="flex justify-center w-full">
                                        <div class="font-semibold">Type</div>
                                    </div>
                                </template>
                                <template #body="props">
                                    <div class="flex justify-center">
                                        <div>{{ props.data.type }}</div>
                                    </div>
                                </template>
                            </Column>
                            <Column field="years">
                                <template #header>
                                    <div class="flex justify-center w-full">
                                        <div class="font-semibold">Years</div>
                                    </div>
                                </template>
                                <template #body="props">
                                    <div class="flex justify-center">
                                        <div>{{ props.data.years }}</div>
                                    </div>
                                </template>
                            </Column>
                            <Column>
                                <template #header>
                                    <div class="flex justify-center w-full">
                                        <div class="font-semibold">Status</div>
                                    </div>
                                </template>
                                <template #body="props">
                                    <div class="flex justify-center">
                                        <ToggleSwitch
                                            v-model="props.data.is_active"
                                            v-tooltip.bottom="
                                                props.data.is_active
                                                    ? 'Active'
                                                    : 'Deactive'
                                            "
                                            @update:model-value="
                                                updateStatus(props.data)
                                            "
                                        />
                                    </div>
                                </template>
                            </Column>
                            <Column>
                                <template #header>
                                    <div class="flex justify-end w-full pe-2">
                                        <IconSettings size="20" />
                                    </div>
                                </template>
                                <template #body="prop">
                                    <div class="flex justify-end">
                                        <Button
                                            text
                                            v-tooltip.top="'Options'"
                                            rounded
                                            size="small"
                                            severity="secondary"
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
                                        >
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
                        </DataTable>
                        <DataTable
                            :value="page.props.semester"
                            scrollable
                            v-if="tabs == 1"
                        >
                            <Column
                                field="academic_year"
                                header="Academic Year"
                            ></Column>
                            <Column field="start_at" header="Start At"></Column>
                            <Column field="end_at" header="End At"></Column>
                            <Column field="year" header="Year"> </Column>
                            <Column field="name" header="Name"></Column>
                        </DataTable>
                        <DataTable
                            :value="page.props.grades"
                            scrollable
                            v-if="tabs == 2"
                        >
                            <Column field="is_incomplete" header="Description">
                                <template #body="props">
                                    <div class="flex justify-left">
                                        <div
                                            :class="[
                                                'antialiased',
                                                props.data.is_failed
                                                    ? ' text-red-500'
                                                    : props.data.is_incomplete
                                                    ? ' text-yellow-500'
                                                    : ' text-green-500',
                                            ]"
                                        >
                                            <div
                                                class="flex items-center gap-1"
                                            >
                                                <template
                                                    v-if="props.data.is_failed"
                                                >
                                                    <IconCircleX size="20" />
                                                    <span>Failed</span>
                                                </template>
                                                <template
                                                    v-else-if="
                                                        props.data.is_incomplete
                                                    "
                                                >
                                                    <IconCircleMinus
                                                        size="20"
                                                    />
                                                    <span>Incomplete</span>
                                                </template>
                                                <template v-else>
                                                    <IconCircleCheck
                                                        size="20"
                                                    />
                                                    <span>Passed</span>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </Column>
                            <Column field="grade">
                                <template #header>
                                    <div class="flex justify-center w-full">
                                        <div class="font-semibold">Grade</div>
                                    </div>
                                </template>
                                <template #body="props">
                                    <div class="flex justify-center">
                                        <div class="font-bold">
                                            {{ props.data.grade }}
                                        </div>
                                    </div>
                                </template>
                            </Column>
                            <Column field="upper_limit">
                                <template #header>
                                    <div class="flex justify-center w-full">
                                        <div class="font-semibold">
                                            Upper Limit
                                        </div>
                                    </div>
                                </template>
                                <template #body="props">
                                    <div class="flex justify-center">
                                        <div>
                                            {{ props.data.upper_limit }}
                                        </div>
                                    </div>
                                </template>
                            </Column>
                            <Column field="lower_limit">
                                <template #header>
                                    <div class="flex justify-center w-full">
                                        <div class="font-semibold">
                                            Lower Limit
                                        </div>
                                    </div>
                                </template>
                                <template #body="props">
                                    <div class="flex justify-center">
                                        <div>
                                            {{ props.data.lower_limit }}
                                        </div>
                                    </div>
                                </template>
                            </Column>

                            <Column field="is_active">
                                <template #header>
                                    <div class="flex justify-center w-full">
                                        <div class="font-semibold">Status</div>
                                    </div>
                                </template>
                                <template #body="props">
                                    <div class="flex justify-center">
                                        <div
                                            :class="[
                                                'rounded-md px-2 py-[2px] text-[10px]',
                                                props.data.is_active
                                                    ? 'bg-green-100 text-green-700'
                                                    : 'bg-red-100 text-red-700',
                                            ]"
                                        >
                                            {{
                                                props.data.is_active
                                                    ? "Active"
                                                    : "Deactive"
                                            }}
                                        </div>
                                    </div>
                                </template>
                            </Column>
                            <Column>
                                <template #header>
                                    <div class="flex justify-end w-full pe-2">
                                        <IconSettings size="20" />
                                    </div>
                                </template>
                                <template #body="prop">
                                    <div class="flex justify-end">
                                        <Button
                                            text
                                            v-tooltip.top="'Options'"
                                            rounded
                                            size="small"
                                            severity="secondary"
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
                                        >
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
                        </DataTable>
                    </div>
                </div>
                <div
                    class="lg:w-[30%] p-3 h-full bg-white rounded-xl lg:overflow-auto flex flex-col gap-3"
                >
                    <div class="w-full flex-col gap-3">
                        <div class="text-gray-400">OVERVIEW</div>
                        <table class="w-full border mt-2">
                            <tbody>
                                <tr
                                    v-for="(item, index) in overview"
                                    :key="index"
                                >
                                    <td
                                        class="border p-2 text-[13px] font-medium text-gray-700"
                                    >
                                        <div class="flex justify-between">
                                            <div
                                                class="flex gap-2 items-center"
                                            >
                                                <div
                                                    :class="[
                                                        ' p-2 rounded-[11px]',
                                                        item.iconColor,
                                                    ]"
                                                >
                                                    <component
                                                        :is="item.icon"
                                                        size="20"
                                                    />
                                                </div>
                                                <div class="leading-tight">
                                                    <div>{{ item.name }}</div>
                                                    <span
                                                        class="text-gray-400 text-[11px]"
                                                        >{{
                                                            item.description
                                                        }}</span
                                                    >
                                                </div>
                                            </div>
                                            <div class="flex items-center p-2">
                                                <div class="font-bold">
                                                    {{ item.count }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="w-full flex-col gap-3">
                        <div class="text-gray-400">STATUSES</div>
                        <table class="w-full border mt-2">
                            <tbody>
                                <tr
                                    v-for="(status, index) in statuses"
                                    :key="index"
                                >
                                    <td
                                        class="border p-2 text-[13px] font-medium text-gray-700"
                                    >
                                        <div class="flex justify-between">
                                            <div
                                                class="flex gap-2 items-center"
                                            >
                                                <div
                                                    class="bg-blue-600 text-white p-2 rounded-[11px]"
                                                >
                                                    <component
                                                        :is="status.icon"
                                                        size="20"
                                                    />
                                                </div>
                                                <div class="leading-tight">
                                                    <div>{{ status.name }}</div>
                                                    <span
                                                        class="text-gray-400 text-[11px]"
                                                        >{{
                                                            status.description
                                                        }}</span
                                                    >
                                                </div>
                                            </div>
                                            <div class="flex items-center p-2">
                                                <div class="font-bold">
                                                    {{
                                                        page.props.status.find(
                                                            (s) =>
                                                                s.name ===
                                                                status.name
                                                        )?.scholars_count
                                                    }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <DialogComponent
            v-model:visible="openModal"
            @submit-form="submitForm()"
            :title="courseForm.id === '' ? 'Create Course' : 'Edit Course'"
            :icons="courseForm.id === '' ? IconDatabase : IconDatabaseEdit"
            description="Manage course details such as name, type, and years information."
        >
            <div class="flex flex-col gap-5" v-if="tabs === 0">
                <selectInputComponent
                    label="Name"
                    id="name"
                    :option="optionsCourse"
                    v-model="courseForm.course"
                    filter
                ></selectInputComponent>
                <div class="flex flex-col lg:flex-row gap-5">
                    <div class="flex-1">
                        <inputComponent
                            label="Type"
                            type="text"
                            v-model="courseForm.type"
                        ></inputComponent>
                    </div>
                    <div class="flex-1">
                        <inputComponent
                            label="Years"
                            type="text"
                            v-model="courseForm.years"
                        ></inputComponent>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-5" v-if="tabs === 2">
                <inputComponent
                    label="Grade"
                    type="text"
                    v-model="gradeForm.grade"
                ></inputComponent>
                <div class="flex flex-col lg:flex-row gap-5">
                    <div class="flex-1">
                        <inputComponent
                            label="Upper Limit"
                            type="text"
                            v-model="gradeForm.uLimit"
                        ></inputComponent>
                    </div>
                    <div class="flex-1">
                        <inputComponent
                            label="Lower Limit"
                            type="text"
                            v-model="gradeForm.lLimit"
                        ></inputComponent>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between items-center border-y p-4">
                        <div class="flex-1">Is it a failing grade?</div>

                        <ToggleSwitch v-model="gradeForm.failed">
                            <template #handle="{ checked }">
                                <IconCheck v-if="checked" size="12" />
                                <IconX v-else size="12" />
                            </template>
                        </ToggleSwitch>
                    </div>
                    <div class="flex justify-between items-center border-b p-4">
                        <div class="flex-1">Is it an incomplete grade?</div>
                        <ToggleSwitch v-model="gradeForm.incomplete">
                            <template #handle="{ checked }">
                                <IconCheck v-if="checked" size="12" />
                                <IconX v-else size="12" />
                            </template>
                        </ToggleSwitch>
                    </div>
                </div>
            </div>
            <template #popup-message v-if="tabs === 0">
                <messageComponent
                    v-show="courseForm.hasErrors"
                    :message="courseForm.errors"
                    message-type="error"
                    :icons="IconExclamationCircleFilled"
                ></messageComponent>
            </template>
            <template #popup-message v-if="tabs === 2">
                <messageComponent
                    v-show="gradeForm.hasErrors"
                    :message="gradeForm.errors"
                    message-type="error"
                    :icons="IconExclamationCircleFilled"
                ></messageComponent>
            </template>
        </DialogComponent>
        <confirmDialogComponent
            ref="confirmDialog"
            type="delete"
            :icon="IconTrashX"
            confirm-label="
               Yes, delete this
            "
            color="danger"
            @confirm="deleteConfirm('delete')"
        ></confirmDialogComponent>
    </AppLayout>
</template>
<script setup>
import { Head, router, useForm, usePage } from "@inertiajs/vue3";
import { ref, computed, watch } from "vue";
import { FilterMatchMode } from "@primevue/core/api";
import AppLayout from "@/Layouts/AuthenticatedLayout.vue";
import tableDockComponent from "@/Components/tableDockComponent.vue";
import confirmDialogComponent from "@/Components/confirmDialogComponent.vue";
import selectInputComponent from "@/Components/selectInputComponent.vue";
import inputComponent from "@/Components/inputComponent.vue";
import DialogComponent from "@/Components/DialogComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import messageComponent from "@/Components/messageComponent.vue";
import {
    IconPennant,
    IconStars,
    IconMapPinFilled,
    IconBuildings,
    IconCalendarWeek,
    IconPencilCog,
    IconZoomExclamation,
    IconCircleX,
    IconTrashX,
    IconExclamationCircle,
    IconDotsCircleHorizontal,
    IconFlag3,
    IconRosetteDiscountCheck,
    IconSchool,
    IconSettings,
    IconGrave2,
    IconCircleDashedCheck,
    IconExclamationCircleFilled,
    IconTrash,
    IconDatabaseEdit,
    IconDatabase,
    IconCheck,
    IconX,
    IconCircleCheck,
    IconCircleMinus,
} from "@tabler/icons-vue";
import { useToast } from "primevue/usetoast";

const toast = useToast();
const page = usePage();
const tabs = ref(0);
const openModal = ref(false);
const menu = ref(null);
const selectedRow = ref(null);
const confirmDialog = ref(null);
const optionsCourse = computed(() => page.props.option_courses ?? []);
const params = new URLSearchParams(window.location.search);
const filters = ref({
    global: {
        value: params.get("search") ?? null,
        matchMode: FilterMatchMode.CONTAINS,
    },
});
const courseForm = useForm({
    id: "",
    course: [],
    type: "",
    years: "",
    tab: "",
    campusId: "",
    courseId: "",
    typeRequest: "",
});
const gradeForm = useForm({
    id: "",
    grade: "",
    uLimit: "",
    lLimit: "",
    failed: false,
    incomplete: false,
    campusId: "",
    typeRequest: "",
    tab: "",
});

const menuItems = computed(() => {
    if (!selectedRow.value) return [];

    return [
        {
            label: "Edit",
            icon: IconPencilCog,
            class: "text-blue-500",
            command: () => {
                toggleModal({
                    data: selectedRow.value,
                    type: "edit",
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
const statuses = ref([
    {
        name: "Graduated",
        description: "Successfully completed a course or program.",
        icon: IconSchool,
        iconColor: "bg-blue-600 text-white",
    },
    {
        name: "Terminated",
        description: "Ended or revoked before the scheduled completion.",
        icon: IconCircleX,
        iconColor: "bg-blue-600 text-white",
    },
    {
        name: "Non-compliance",
        description: "Has not submitted the required periodic reports.",
        icon: IconExclamationCircle,
        iconColor: "bg-blue-600 text-white",
    },
    {
        name: "Withdrew",
        description: "Voluntarily left or discontinued the scholarship.",
        icon: IconFlag3,
        iconColor: "bg-blue-600 text-white",
    },
    {
        name: "Ongoing",
        description: "Currently enrolled and actively pursuing studies.",
        icon: IconDotsCircleHorizontal,
        iconColor: "bg-blue-600 text-white",
    },
    {
        name: "Deceased",
        description: "The scholar has passed away.",
        icon: IconGrave2,
        iconColor: "bg-blue-600 text-white",
    },
    {
        name: "Graduating",
        description: "Ended or revoked before the scheduled completion.",
        icon: IconCircleDashedCheck,
        iconColor: "bg-blue-600 text-white",
    },
]);

const DeleteRow = (res) => {
    courseForm.id = res.data?.id;
    confirmDialog.value.triggerConfirm();
};

const overview = ref([
    {
        name: "Total Scholar",
        description: "",
        icon: IconSchool,
        iconColor: "bg-blue-50 text-blue-600",
        count: page.props.count.total,
    },
    {
        name: "Ongoing",
        description: "",
        icon: IconDotsCircleHorizontal,
        iconColor: "bg-yellow-50 text-yellow-600",
        count: page.props.count.ongoing,
    },
    {
        name: "Total Graduates",
        description: "",
        icon: IconRosetteDiscountCheck,
        iconColor: "bg-green-50 text-green-600",
        count: page.props.count.graduating,
    },
]);

const toggleOption = (event, rowData) => {
    selectedRow.value = rowData;
    menu.value.toggle(event);
};

const toggleModal = (res) => {
    courseForm.clearErrors();
    courseForm.reset();
    gradeForm.clearErrors();
    gradeForm.reset();
    if (tabs.value === 0) {
        if (res.type == "create") {
            courseForm.tab = tabs.value;
            courseForm.typeRequest = "create";
        } else {
            courseForm.id = res.data?.id;
            courseForm.course = res.data?.course;
            courseForm.type = res.data?.type;
            courseForm.years = res.data?.years;
            courseForm.tab = tabs.value;
            courseForm.typeRequest = "update";
        }
    }

    if (tabs.value === 2) {
        if (res.type == "create") {
            gradeForm.tab = tabs.value;
            gradeForm.typeRequest = "create";
        } else {
            gradeForm.id = res.data?.id;
            gradeForm.grade = res.data?.grade;
            gradeForm.uLimit = res.data?.upper_limit;
            gradeForm.lLimit = res.data?.lower_limit;
            gradeForm.failed = res.data?.is_failed;
            gradeForm.incomplete = res.data?.is_incomplete;
            gradeForm.tab = tabs.value;
            gradeForm.typeRequest = "update";
        }
    }

    openModal.value = true;
};

const updateStatus = (row) => {
    router.put(
        route("affiliation.schools.update", row.id),
        {
            data: row,
            tab: tabs.value,
            typeRequest: "status",
        },
        {
            preserveScroll: true,
            onSuccess: (res) => {
                const result = res.props.flash;
                handleSuccess(result);
            },
        }
    );
};

const deleteConfirm = () => {
    router.delete(route("affiliation.schools.delete", courseForm.id), {
        data: {
            tab: tabs.value,
        },
        onSuccess: (res) => {
            var result = res.props.flash;
            handleSuccess(result);
        },
    });
};

const submitForm = () => {
    var checkCourse = courseForm.id ?? null;
    var checkGrade = gradeForm.id ?? null;
    if (tabs.value === 0) {
        if (checkCourse) {
            courseForm.put(route("affiliation.schools.update", courseForm.id), {
                onSuccess: (res) => {
                    var result = res.props.flash;

                    handleSuccess(result);
                },
            });
        } else {
            courseForm.post(route("affiliation.schools.store"), {
                onSuccess: (res) => {
                    var result = res.props.flash;

                    handleSuccess(result);
                },
            });
        }
    }

    if (tabs.value === 2) {
        if (checkGrade) {
            gradeForm.put(route("affiliation.schools.update", gradeForm.id), {
                onSuccess: (res) => {
                    var result = res.props.flash;

                    handleSuccess(result);
                },
            });
        } else {
            gradeForm.post(route("affiliation.schools.store"), {
                onSuccess: (res) => {
                    var result = res.props.flash;

                    handleSuccess(result);
                },
            });
        }
    }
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
    courseForm.reset();
}

function loadPage() {
    router.get(
        route("affiliation.schools.index"),
        { search: filters.value.global.value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ["course"],
        }
    );
}

watch(
    () => filters.value.global.value,
    (val) => {
        loadPage();
    }
);
</script>
