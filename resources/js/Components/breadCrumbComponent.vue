<template>
    <Breadcrumb :model="breadcrumbItems">
        <template #item="{ item }">
            <a
                class="cursor-pointer text-gray-500 hover:text-gray-700"
                :href="item.url"
            >
                <div class="flex items-center gap-2">
                    <component :is="item.icon" size="18" />
                    <div class="hidden md:block">{{ item.label }}</div>
                </div>
            </a>
        </template>
        <template #separator>
            <IconArrowBadgeRightFilled size="18" />
        </template>
    </Breadcrumb>
</template>

<script setup>
import { ref } from "vue";
import { usePage } from "@inertiajs/vue3";
import {
    IconArrowBadgeRightFilled,
    IconDashboard,
    IconUserScan,
    IconUserShield,
    IconUsers,
    IconMap,
    IconMapPin,
    IconBuildingEstate,
    IconSchool,
    IconPennant,
    IconUsersGroup,
    IconBooks,
} from "@tabler/icons-vue";

const page = usePage();
const componentActive = page.component;

const items = {
    "administrator/roleManagementPage": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Administrator", url: "#", icon: IconUserScan },
        {
            label: "Role Management",
            url: "/administrator/role",
            icon: IconUserShield,
        },
    ],
    "administrator/userManagementPage": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Administrator", url: "#", icon: IconUserScan },
        {
            label: "User Management",
            url: "/administrator/user",
            icon: IconUsers,
        },
    ],
    "places/regions": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Places", url: "#", icon: IconMapPin },
        {
            label: "Regions",
            url: "/places/regions",
            icon: IconMap,
        },
    ],
    "places/provinces": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Places", url: "#", icon: IconMapPin },
        {
            label: "Provinces",
            url: "/places/provinces",
            icon: IconMap,
        },
    ],
    "places/municipalities": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Places", url: "#", icon: IconMapPin },
        {
            label: "Municipalities",
            url: "/places/municipalities",
            icon: IconMap,
        },
    ],
    "places/barangay": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Places", url: "#", icon: IconMapPin },
        {
            label: "Barangay",
            url: "/places/barangay",
            icon: IconMap,
        },
    ],
    Agencies: [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },

        {
            label: "Agencies",
            url: "/agencies",
            icon: IconBuildingEstate,
        },
    ],
    "scholars/scholarlists": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },

        {
            label: "Scholars",
            url: "/scholars",
            icon: IconUsersGroup,
        },
    ],
    "records/schools": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Records", url: "#", icon: IconSchool },
        {
            label: "Schools",
            url: "/records/schools",
            icon: IconMap,
        },
    ],
    "records/campuses": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Records", url: "#", icon: IconSchool },
        {
            label: "Campuses",
            url: "/records/campuses",
            icon: IconPennant,
        },
    ],
    "records/courses": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Records", url: "#", icon: IconSchool },
        {
            label: "Courses",
            url: "/records/courses",
            icon: IconBooks,
        },
    ],
    "records/dss": [
        { label: "Dashboard", url: "/dashboard", icon: IconDashboard },
        { label: "Records", url: "#", icon: IconSchool },
        {
            label: "Barangay",
            url: "/records/campuses",
            icon: IconMap,
        },
    ],
};

const breadcrumbItems = ref(items[componentActive] || []);
</script>
