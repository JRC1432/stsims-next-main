<template>
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <sideBar
            :isMobile="isMobile"
            :isMobileSidebarOpen="isMobileSidebarOpen"
            :isSidebarVisible="isSidebarVisible"
            :isSidebarOpen="isSidebarOpen"
            :toggleMobileSidebar="toggleMobileSidebar"
        ></sideBar>
        <!-- Overlay for mobile -->
        <div
            v-if="isMobile && isMobileSidebarOpen"
            class="fixed inset-0 z-20 bg-black opacity-50 md:hidden"
            @click="toggleMobileSidebar"
        ></div>

        <!-- Main content -->
        <div class="flex-1 flex flex-col w-full md:py-3 md:pr-3">
            <!-- Topbar -->
            <header class="bg-blue-600 p-3 md:rounded-[15px] text-white w-full">
                <!-- Mobile Hamburger -->

                <headbarPartial
                    :isSidebarOpen="isSidebarOpen"
                    @toggleSidebar="toggleSidebar"
                    @toggleMobileSidebar="toggleMobileSidebar"
                ></headbarPartial>
            </header>

            <!-- Page Content -->
            <main class="overflow-auto flex-1 p-3">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from "vue";
import sideBar from "./partials/sidebarPartials.vue";

import headbarPartial from "./partials/headbarPartial.vue";

const isSidebarOpen = ref(localStorage.getItem("sidebar") === "true");
const isMobileSidebarOpen = ref(false);
const isMobile = ref(false);

// Detect window width
const checkIfMobile = () => {
    isMobile.value = window.innerWidth < 768;

    if (isMobile.value) {
        isSidebarOpen.value = true;
    }
};

onMounted(() => {
    checkIfMobile();
    window.addEventListener("resize", checkIfMobile);
});

onUnmounted(() => {
    window.removeEventListener("resize", checkIfMobile);
});

// Determine if sidebar should be shown
const isSidebarVisible = computed(() => {
    return isMobile.value ? isMobileSidebarOpen.value : true;
});

const toggleSidebar = () => {
    localStorage.setItem("sidebar", !isSidebarOpen.value);
    isSidebarOpen.value = !isSidebarOpen.value;
};

const toggleMobileSidebar = () => {
    isMobileSidebarOpen.value = !isMobileSidebarOpen.value;
};
</script>
<style scoped>
.slide-fade-enter-active,
.slide-fade-leave-active {
    transition: transform 0.3s ease;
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
