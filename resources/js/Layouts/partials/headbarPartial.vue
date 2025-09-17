<template>
    <div class="flex justify-between items-center w-full">
        <div>
            <button
                @click="triggerEventMobileSidebar"
                class="md:hidden text-2xl"
            >
                <IconMenu2 />
            </button>
            <button
                @click="triggerEventSidebar"
                class="text-xl ml-auto hidden md:block"
            >
                <IconChevronLeft v-if="isSidebarOpen" />
                <IconChevronRight v-else />
            </button>
        </div>
        <div>
            <dropDownSideBarComponent></dropDownSideBarComponent>
        </div>
    </div>
</template>

<script setup>
import dropDownSideBarComponent from "@/Components/dropDownSideBarComponent.vue";
import {
    IconChevronLeft,
    IconMenu2,
    IconChevronRight,
} from "@tabler/icons-vue";
const emit = defineEmits(["toggleSidebar", "toggleMobileSidebar"]);

const props = defineProps({
    isSidebarOpen: Boolean,
});

function triggerEventSidebar() {
    emit("toggleSidebar");
}

function triggerEventMobileSidebar() {
    emit("toggleMobileSidebar");
}
</script>
