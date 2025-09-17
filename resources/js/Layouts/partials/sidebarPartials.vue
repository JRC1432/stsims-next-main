<template>
    <transition name="slide-fade">
        <aside
            v-if="isSidebarVisible"
            :class="[
                '  z-30 fixed md:relative md:flex-shrink-0  flex flex-col',
                isSidebarOpen ? 'w-64 overflow-auto' : 'w-20 ',
                !isMobile
                    ? 'transition-width duration-300 h-min-screen  ease-in-out m-3 bg-slate-100 shadow-inside rounded-[15px] '
                    : 'bg-slate-50 h-full ',
            ]"
        >
            <!-- Collapse Toggle (Desktop only) -->
            <div
                :class="[
                    'flex items-center p-4',
                    !isSidebarOpen ? ' justify-center' : 'justify-between',
                ]"
            >
                <img src="/images/seilogo.png" class="size-10" alt="Logo SEI" />
                <div
                    v-if="isSidebarOpen"
                    class="text-xl font-bold text-right text-blue-600 transition-width duration-400 delay-3000 ease-in-out"
                >
                    STSIMS
                    <span class="block text-xs text-gray-800 font-light"
                        >DOST-SEI</span
                    >
                </div>
            </div>

            <!-- Navigation -->
            <nav
                :class="[
                    'px-3 mb-16 mt-7 flex-1 ',
                    isSidebarOpen ? 'overflow-y-auto' : '',
                ]"
            >
                <menuBarOpenComponent
                    :list="filteredItem"
                    v-if="isSidebarOpen"
                />
                <menuBarCloseComponent v-else :list="filteredItem" />
            </nav>
            <div
                class="flex-1 flex absolute bottom-0 left-0 right-0 p-5 justify-center items-center border-t border-gray-300 mx-2 bg-inherit"
            >
                <Link
                    href="/profile"
                    :class="[
                        'flex items-center gap-2  hover:text-blue-600 transition-colors duration-300',
                        '/profile' === $page.url
                            ? 'text-blue-600'
                            : 'text-gray-600',
                    ]"
                    v-tooltip.top="isSidebarOpen ? false : 'User Profile'"
                >
                    <IconUserCircle size="25" />
                    <span v-if="isSidebarOpen" class="text-[14px]"
                        >User Profile</span
                    >
                </Link>
            </div>
        </aside>
    </transition>
</template>
<script setup>
import menuBarOpenComponent from "@/Components/menuBarOpenComponent.vue";
import menuBarCloseComponent from "@/Components/menuBarCloseComponent.vue";
import { usePage, Link } from "@inertiajs/vue3";
import { ref, computed } from "vue";

import {
    IconDashboard,
    IconUserScan,
    IconUserCircle,
    IconUsersGroup,
    IconBuildings,
    IconSchool,
    IconPennant,
    IconBooks,
    IconCertificate,
    IconBuildingEstate,
    IconUserCog,
    IconCoins,
    IconCheckupList,
    IconListCheck,
    IconMapPin,
    IconCornerDownRight,
    IconUserShield,
    IconServerSpark,
    IconUsers,
    IconNotes,
    IconListDetails,
} from "@tabler/icons-vue";

const $page = usePage();

const rawItems = [
    {
        label: "Dashboard",
        key: "Dashboard",
        icons: IconDashboard,
        route: "/dashboard",
        role: [
            "Administrator",
            "Scholarship Staff",
            "Scholarship Coordinator",
            "University Coordinator",
        ],
        component: "dashboard/dashboardPage",
    },
    {
        label: "School",
        key: "Schools",
        active: "schools",
        icons: IconBuildingEstate,
        role: ["University Coordinator"],
        route: "/affiliation/schools",
        component: "affiliation/index",
    },
    {
        label: "Scholars",
        key: "Scholars",
        active: "scholars",
        icons: IconUsersGroup,
        role: [
            "Administrator",
            "Scholarship Staff",
            "Scholarship Coordinator",
            "University Coordinator",
        ],
        route: "/scholars",
        component: "scholars/scholarlists",
    },
    {
        label: "Records",
        active: "records",
        key: "Records",
        role: ["Administrator"],
        icons: IconSchool,
        items: [
            {
                label: "Schools",
                icons: IconBuildings,
                route: "/records/schools",

                subItem: true,
                component: "records/schools",
            },
            // {
            //     label: "Campuses",
            //     icons: IconPennant,
            //     route: "/records/campuses",
            //     subItem: true,
            //     component: "records/campuses",
            // },
            {
                label: "Courses",
                icons: IconBooks,
                route: "/records/courses",
                subItem: true,
                component: "records/courses",
            },
            {
                label: "Certifications",
                icons: IconCertificate,
                route: "records/certifications",
                subItem: true,
                component: "records/certifications",
            },
            {
                label: "Dropdown",
                icons: IconListDetails,
                route: "/dropdown",
                subItem: true,
                component: "records/schooldropdown",
            },
        ],
    },
    {
        label: "Agencies",
        icons: IconBuildingEstate,
        component: "Agencies",
        route: "/agencies",
        role: ["Administrator"],
    },
    {
        label: "Grant Details",
        active: "grant",
        key: "Grant Details",
        role: ["Administrator"],
        icons: IconUserCog,
        items: [
            {
                label: "Privileges",
                icons: IconCoins,
                route: "/grantdetails/financial",
                subItem: true,
            },
            {
                label: "Programs",
                icons: IconCheckupList,
                route: "/grantdetails/programs",
                subItem: true,
            },
            {
                label: "Scholar Status",
                icons: IconListCheck,
                route: "/grantdetails/status",
                subItem: true,
            },
        ],
    },
    {
        label: "Places",
        key: "Places",
        icons: IconMapPin,
        active: "places",
        role: ["Administrator"],
        items: [
            {
                label: "Regions",
                icons: IconCornerDownRight,
                route: "/places/regions",
                component: "places/regions",
                subItem: true,
            },
            {
                label: "Provinces",
                icons: IconCornerDownRight,
                route: "/places/provinces",
                component: "places/provinces",
                subItem: true,
            },
            {
                label: "Municipalities",
                icons: IconCornerDownRight,
                route: "/places/municipalities",
                component: "places/municipalities",
                subItem: true,
            },
            {
                label: "Barangay",
                icons: IconCornerDownRight,
                route: "/places/barangay",
                component: "places/barangay",
                subItem: true,
            },
        ],
    },
    {
        label: "Administrator",
        key: "Administrator",
        icons: IconUserScan,
        role: ["Administrator"],
        active: "administrator",
        items: [
            {
                label: "Role Management",
                icons: IconUserShield,
                route: "/administrator/role",
                component: "administrator/roleManagementPage",
                subItem: true,
            },
            {
                label: "User Management",
                icons: IconUsers,
                route: "/administrator/user",
                component: "administrator/userManagementPage",
                subItem: true,
            },
            {
                label: "Activity Logs",
                icons: IconNotes,
                route: "/schools",
                subItem: true,
            },
            {
                label: "Backup & Restore",
                icons: IconServerSpark,
                route: "/schools",
                subItem: true,
            },
        ],
    },
];

const filteredItem = computed(() => {
    return rawItems.filter((item) => {
        // if no role restriction → show it
        if (!item.role) return true;
        // if restricted → only show if user role matches
        return item.role.includes($page.props.auth.user.role);
    });
});

const props = defineProps({
    isMobile: Boolean,
    isMobileSidebarOpen: Boolean,
    isSidebarVisible: Boolean,
    isSidebarOpen: Boolean,
    toggleMobileSidebar: Function,
});
</script>
<style scoped>
.slide-fade-enter-active,
.slide-fade-leave-active {
    transition: transform 0.3s ease, opacity 0.3s ease;
}
.slide-fade-enter-from,
.slide-fade-leave-to {
    transform: translateX(-100%);
    opacity: 0;
}
.slide-fade-enter-to,
.slide-fade-leave-from {
    transform: translateX(0);
    opacity: 1;
}
</style>
