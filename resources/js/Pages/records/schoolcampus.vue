<template>
    <Head title="Campus"></Head>
    <toastComponent />
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-lg md:text-2xl font-bold">
                        Campus Management
                    </div>
                    <span class="text-[10px] md:text-[12px] text-gray-500"
                        >"Easily manage Campuses in a Specific School"</span
                    >
                </div>
                <ButtonComponent
                    @click="returnView"
                    label="Back"
                    customClass="p-button-secondary"
                    icon="pi pi-arrow-left"
                />
            </div>

            <div class="flex flex-col w-full h-full gap-5">
                <div class="flex bg-blue-100 p-5">
                    <div class="flex flex-col gap-5">
                        <div class="text-lg font-semibold">School Details</div>
                        <div class="text-lg flex flex-col gap-3">
                            {{ schools.name }}
                        </div>
                        <div class="flex flex-row gap-8">
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <IconBuildings
                                        stroke-width="1.5"
                                        size="20"
                                    ></IconBuildings
                                    >{{ schools.shortcut }}
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div>Class: {{ schools.d_name }}</div>
                            </div>
                            <div class="flex flex-col">
                                <div>
                                    Campus Count:
                                    {{ schools.campus_count }}
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div>
                                    Created At:
                                    {{
                                        new Date(
                                            schools?.created_at
                                        ).toLocaleString("en-US", {
                                            month: "long", // full month name
                                            day: "numeric",
                                            year: "numeric",
                                            hour: "numeric",
                                            minute: "2-digit",
                                            hour12: true, // show AM/PM
                                        })
                                    }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="grid grid-cols-1 md:grid-cols-12 gap-y-5 md:gap-x-5 p-5"
                >
                    <div class="md:col-span-9 bg-gray-50 p-4">
                        <tableDockComponent
                            @toggle-modal="toggleModal"
                            v-model:filter="filters['global'].value"
                            @toggle-refresh="reload"
                        ></tableDockComponent>
                        <tableComponent
                            :items="page.props.schoolcampus.data"
                            :pagination="{
                                total: page.props.schoolcampus.total,
                                perPage: page.props.schoolcampus.per_page,
                                currentPage:
                                    page.props.schoolcampus.current_page,
                            }"
                            @paginate="loadPage"
                            class="!min-h-fit"
                            v-model:filters="filters"
                            @toggle-modal="toggleModal"
                        >
                            <Column
                                field="campus"
                                header="Name"
                                sortable
                                style="width: 30%"
                            >
                                <template #body="props">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="flex-1"
                                            v-if="props.data?.campus !== null"
                                        >
                                            <div class="text-[14px]">
                                                {{ props.data.campus }}
                                            </div>

                                            <span
                                                v-if="
                                                    props.data.address === '-'
                                                "
                                                class="text-gray-400 text-[12px]"
                                                >{{ props.data.barangay }},{{
                                                    props.data.municipality
                                                }}, {{ props.data.province }},{{
                                                    props.data.region
                                                }}</span
                                            >
                                            <span
                                                v-else
                                                class="text-gray-400 text-[12px]"
                                                >{{ props.data.address }},{{
                                                    props.data.barangay
                                                }},{{
                                                    props.data.municipality
                                                }}, {{ props.data.province }},{{
                                                    props.data.region
                                                }}</span
                                            >
                                        </div>
                                        <div v-else>
                                            {{ props.data.address }},
                                            {{ props.data.barangay }},{{
                                                props.data.municipality
                                            }}, {{ props.data.province }},{{
                                                props.data.region
                                            }}
                                        </div>
                                    </div>
                                </template>
                            </Column>

                            <Column field="grading" header="Grading"></Column>
                            <Column field="term" header="Term"></Column>
                            <Column field="agency" header="Agency"></Column>
                            <Column>
                                <template #header>
                                    <div
                                        class="flex justify-center w-full font-semibold"
                                    >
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
                    <div class="md:col-span-3 bg-gray-50 p-4 space-y-4">
                        <div
                            class="bg-indigo-50 shadow rounded-2xl p-6 flex flex-col items-center justify-center w-full max-w-sm mx-auto"
                        >
                            <h2
                                class="text-lg font-semibold text-gray-700 mb-2"
                            >
                                Scholar Count
                            </h2>
                            <div
                                class="text-4xl font-extrabold text-indigo-700"
                            >
                                <VueCountUp
                                    :endVal="scholarCount"
                                    :duration="2.5"
                                />
                            </div>
                        </div>

                        <div
                            class="bg-indigo-50 shadow rounded-2xl p-6 flex flex-col items-center justify-center w-full max-w-sm mx-auto"
                        >
                            <h2
                                class="text-lg font-semibold text-gray-700 mb-2"
                            >
                                Ongoing Scholar Count
                            </h2>
                            <div
                                class="text-4xl font-extrabold text-indigo-700"
                            >
                                <VueCountUp
                                    :endVal="ongoingCount"
                                    :duration="2.5"
                                />
                            </div>
                        </div>

                        <div
                            class="bg-indigo-50 shadow rounded-2xl p-6 flex flex-col items-center justify-center w-full max-w-sm mx-auto"
                        >
                            <h2
                                class="text-lg font-semibold text-gray-700 mb-2"
                            >
                                Graduated Scholar Count
                            </h2>
                            <div
                                class="text-4xl font-extrabold text-indigo-700"
                            >
                                <VueCountUp
                                    :endVal="graduateCount"
                                    :duration="2.5"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>

    <DialogComponent
        v-model:visible="openModal"
        @submit-form="submitForm(!schoolsCampusForm.id ? 'create' : 'update')"
        :icons="!schoolsCampusForm.id ? IconPencilCog : IconPencilCog"
        :loading="schoolsCampusForm.processing"
        :title="
            !schoolsCampusForm.id
                ? 'Create School Campus'
                : 'Edit School Campus'
        "
        description="School Campus a branch or location of a school where educational activities are conducted."
    >
        <div class="flex flex-col gap-5">
            <div>
                <inputComponent
                    label="Campus"
                    type="text"
                    v-model="schoolsCampusForm.campus"
                ></inputComponent>

                <div class="flex gap-4">
                    <div class="w-1/2">
                        <selectInputComponent
                            label="Grading"
                            id="grading_id"
                            :option="gradingOptions"
                            v-model="schoolsCampusForm.grading_id"
                            :filter="true"
                        />
                    </div>
                    <div class="w-1/2">
                        <selectInputComponent
                            label="Term Type"
                            id="term_id"
                            :option="termOptions"
                            v-model="schoolsCampusForm.term_id"
                            :filter="true"
                        />
                    </div>
                </div>

                <selectInputComponent
                    label="Agency"
                    id="agency_id"
                    :option="agencyOptions"
                    v-model="schoolsCampusForm.agency_id"
                    :filter="true"
                />
            </div>

            <div class="flex gap-1" v-if="schoolsCampusForm.id">
                <div class="flex-1">
                    <inputComponent
                        label="Address"
                        type="text"
                        disable
                        v-model="schoolsCampusForm.addressname"
                    ></inputComponent>
                </div>
                <div class="flex items-end">
                    <ButtonComponent
                        @click="showAddress"
                        customClass="p-button-primary"
                        icon="pi  pi-map-marker"
                    />
                </div>
            </div>

            <div v-if="!schoolsCampusForm.id">
                <inputComponent
                    label="Address"
                    type="text"
                    v-model="schoolsCampusForm.address"
                ></inputComponent>

                <div class="flex gap-4">
                    <div class="w-1/2">
                        <selectInputComponent
                            label="Region"
                            id="r_code"
                            :option="regionOptions"
                            v-model="schoolsCampusForm.r_code"
                            :filter="true"
                            @update="handleRegionChange"
                        />
                    </div>
                    <div class="w-1/2">
                        <selectInputComponent
                            label="Province"
                            id="p_code"
                            :option="provinceOptions"
                            v-model="schoolsCampusForm.p_code"
                            :filter="true"
                            @update="handleProvinceChange"
                        />
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="w-1/2">
                        <selectInputComponent
                            label="Municipality"
                            id="m_code"
                            :option="municipalityOptions"
                            v-model="schoolsCampusForm.m_code"
                            :filter="true"
                            @update="handleMunicipalityChange"
                        />
                    </div>
                    <div class="w-1/2">
                        <selectInputComponent
                            label="Barangay"
                            id="b_code"
                            :option="barangayOptions"
                            v-model="schoolsCampusForm.b_code"
                            :filter="true"
                        />
                    </div>
                </div>
            </div>

            <ButtonSelect
                v-model="schoolsCampusForm.is_active"
                :options="newoption"
                labelname="Is Active ?"
            />
        </div>
        <template #popup-message>
            <messageComponent
                v-show="schoolsCampusForm.hasErrors"
                :message="schoolsCampusForm.errors"
                message-type="error"
                :icons="IconExclamationCircleFilled"
            ></messageComponent>
        </template>
    </DialogComponent>

    <DialogComponent
        v-model:visible="openModal2"
        @submit-form="submitForm2(!schoolsCampusForm.id ? 'create' : 'update')"
        :icons="!schoolsCampusForm.id ? IconPencilCog : IconPencilCog"
        :loading="schoolsCampusForm.processing"
        :title="
            !schoolsCampusForm.id
                ? 'Create School Campus'
                : 'Edit Address Information'
        "
        description="School Campus a branch or location of a school where educational activities are conducted."
    >
        <div class="flex flex-col gap-5">
            <inputComponent
                label="Address"
                type="text"
                v-model="schoolsCampusForm.address"
            ></inputComponent>

            <selectInputComponent
                label="Region"
                id="r_code"
                :option="regionOptions"
                v-model="schoolsCampusForm.r_code"
                :filter="true"
                @update="handleRegionChange"
            />

            <selectInputComponent
                label="Province"
                id="p_code"
                :option="provinceOptions"
                v-model="schoolsCampusForm.p_code"
                :filter="true"
                @update="handleProvinceChange"
            />

            <selectInputComponent
                label="Municipality"
                id="m_code"
                :option="municipalityOptions"
                v-model="schoolsCampusForm.m_code"
                :filter="true"
                @update="handleMunicipalityChange"
            />

            <selectInputComponent
                label="Barangay"
                id="b_code"
                :option="barangayOptions"
                v-model="schoolsCampusForm.b_code"
                :filter="true"
            />
        </div>
        <template #popup-message>
            <messageComponent
                v-show="schoolsCampusForm.hasErrors"
                :message="schoolsCampusForm.errors"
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
import ButtonComponent from "@/Components/ButtonComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import DialogComponent from "@/Components/DialogComponent.vue";
import messageComponent from "@/Components/messageComponent.vue";
import selectInputComponent from "@/Components/selectInputComponent.vue";
import ButtonSelect from "@/Components/ButtonSelect.vue";
import VueCountUp from "vue-countup-v3";

import {
    IconBuildings,
    IconPencilCog,
    IconTrash,
    IconExclamationCircleFilled,
} from "@tabler/icons-vue";
import { Head, useForm, usePage, router } from "@inertiajs/vue3";
import { ref, computed, watch } from "vue";
import { FilterMatchMode } from "@primevue/core/api";
import { useToast } from "primevue/usetoast";

const toast = useToast();
const page = usePage();
const schoolId = computed(() => page.props.school_id);
const schools = page.props.schools;
const selectedRow = ref(null);

const gradingOptions = page.props.gradingOptions;
const termOptions = page.props.termOptions;
const agencyOptions = page.props.agencyOptions;
const scholarCount = page.props.scholarcount;
const graduateCount = page.props.graduatecount;
const ongoingCount = page.props.ongoingcount;

const regionOptions = page.props.regionOptions;
const provinceOptions = computed(() => page.props.provinceOptions);
const municipalityOptions = computed(() => page.props.municipalityOptions);
const barangayOptions = computed(() => page.props.barangayOptions);

const openModal = ref(false);
const openModal2 = ref(false);

const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const menu = ref(null);
const loading = ref(false);
const newoption = [
    { name: "Yes", code: true },
    { name: "No", code: false },
];

const schoolsCampusForm = useForm({
    id: null,
    school_campus_id: null,
    campus: null,
    grading_id: null,
    term_id: null,
    agency_id: null,
    addressname: null,
    address: "-",
    barangay: null,
    region: null,
    province: null,
    municipality: null,
    is_active: null,

    r_code: null,
    p_code: null,
    m_code: null,
    b_code: null,
});

function loadPage(pageNumber) {
    loading.value = true;
    router.get(
        route("records.schoolcampus.index", schoolId.value), // 👈 include ID
        { page: pageNumber, search: filters.value.global.value },
        {
            preserveState: true,
            preserveScroll: true,
            only: ["schoolcampus"],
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
    if (res.type === "create") {
        schoolsCampusForm.reset();
        openModal.value = true;
        return;
    } else {
        schoolsCampusForm.clearErrors();
        schoolsCampusForm.id = res.data?.id;
        schoolsCampusForm.school_campus_id = res.data?.school_campus_id;
        schoolsCampusForm.campus = res.data?.campus;
        schoolsCampusForm.grading_id = gradingOptions.find(
            (opt) => opt.id === res.data.grading_id
        );
        schoolsCampusForm.term_id = termOptions.find(
            (opt) => opt.id === res.data.term_id
        );
        schoolsCampusForm.agency_id = agencyOptions.find(
            (opt) => opt.id === res.data.agency_id
        );
        schoolsCampusForm.addressname =
            res.data?.address +
            "," +
            res.data?.barangay +
            "," +
            res.data?.municipality +
            "," +
            res.data?.province +
            "," +
            res.data?.region;

        schoolsCampusForm.is_active = res.data?.is_active;

        schoolsCampusForm.address = res.data?.address;

        schoolsCampusForm.region = res.data?.region;
        schoolsCampusForm.p_code = provinceOptions.value.find(
            (opt) => opt.code === res.data?.p_code
        );
        schoolsCampusForm.municipality = res.data?.municipality;
        schoolsCampusForm.barangay = res.data?.barangay;

        openModal.value = true;
    }
}

function handleRegionChange(newRegion) {
    if (!newRegion || !newRegion.code) return;

    router.get(
        route("records.schoolcampus.index", schoolId.value),
        { region_code: newRegion.code },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ["provinceOptions"],
            onSuccess: () => {
                schoolsCampusForm.p_code = null; // ✅ reset to force reselect
            },
        }
    );
}

function handleProvinceChange(newProvince) {
    if (!newProvince || !newProvince.code) return;

    router.get(
        route("records.schoolcampus.index", schoolId.value),
        { province_code: newProvince.code },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ["municipalityOptions"],
            onSuccess: () => {
                schoolsCampusForm.m_code = null; // ✅ reset to force reselect
            },
        }
    );
}

function handleMunicipalityChange(newMunicipality) {
    if (!newMunicipality || !newMunicipality.code) return;

    router.get(
        route("records.schoolcampus.index", schoolId.value),
        { municipality_code: newMunicipality.code },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ["barangayOptions"],
            onSuccess: () => {
                schoolsCampusForm.b_code = null; // ✅ reset to force reselect
            },
        }
    );
}

const showAddress = (res) => {
    openModal2.value = true;
    schoolsCampusForm.clearErrors();
};

const returnView = () => {
    router.get(route("schools.index"));
};

function submitForm(type) {
    const payload = {
        school_id: schoolId.value,
        campus: schoolsCampusForm.campus,
        grading_id: schoolsCampusForm.grading_id?.id,
        term_id: schoolsCampusForm.term_id?.id,
        agency_id: schoolsCampusForm.agency_id?.id,
        is_active: schoolsCampusForm.is_active,

        address: schoolsCampusForm.address,
        region_code: schoolsCampusForm.r_code?.code,
        province_code: schoolsCampusForm.p_code?.code,
        municipality_code: schoolsCampusForm.m_code?.code,
        barangay_code: schoolsCampusForm.b_code?.code,
    };

    switch (type) {
        case "create":
            router.post(route("records.schoolcampus.store"), payload, {
                onSuccess: (res) => {
                    var result = res.props.flash;
                    handleSuccess(result);
                },
            });
            break;
        case "update":
            router.put(
                route(
                    "records.schoolcampus.update",
                    schoolsCampusForm.school_campus_id
                ),
                payload,
                {
                    onSuccess: (res) => {
                        var result = res.props.flash;
                        handleSuccess(result);
                    },
                }
            );
            break;
        case "delete":
            router.delete(
                route("records.schoolcampus.destroy", {
                    municipality: schoolsCampusForm.id,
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

    // console.log(payload);
}

function submitForm2(type) {
    const payload = {
        id: schoolsCampusForm.school_campus_id,
        address: schoolsCampusForm.address,
        region_code: schoolsCampusForm.r_code?.code,
        province_code: schoolsCampusForm.p_code?.code,
        municipality_code: schoolsCampusForm.m_code?.code,
        barangay_code: schoolsCampusForm.b_code?.code,
    };

    switch (type) {
        case "update":
            router.put(
                route(
                    "schoolcampusaddress.update",
                    schoolsCampusForm.school_campus_id
                ),
                payload,
                {
                    onSuccess: (res) => {
                        var result = res.props.flash;
                        handleSuccess(result);
                    },
                }
            );
            break;
        case "delete":
            router.delete(
                route("schoolcampusaddress.destroy", {
                    municipality: schoolsCampusForm.school_campus_id,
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

    // console.log(payload);
}

const reload = () => {
    router.reload({
        only: ["schoolcampus"],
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
    openModal2.value = false;
    schoolsCampusForm.reset();
}
</script>
