<template>
    <Drawer
        v-model:visible="visible"
        position="bottom"
        class="!h-screen !bg-transparent !border-0 overflow-auto"
    >
        <template #container="{ closeCallback }">
            <div class="flex flex-col !h-full">
                <div class="w-full p-2 flex justify-end">
                    <Button
                        @click="handleClose(closeCallback)"
                        severity="danger"
                        class="!rounded-[50px] !h-[2rem] w-[2rem] !p-0"
                        v-tooltip.bottom="'Close window'"
                    >
                        <IconX size="30" />
                    </Button>
                </div>
                <div class="flex-1 !bg-white rounded-t-2xl">
                    <slot></slot>
                </div>
            </div>
        </template>
    </Drawer>
</template>

<script setup>
import { IconX } from "@tabler/icons-vue";

const visible = defineModel("visible", { required: true });
const emit = defineEmits(["closeback"]);

defineProps({
    details: [Array, Object],
});

function handleClose(cb) {
    cb(); // Call Drawer’s built-in close
    emit("closeback"); // Tell parent drawer is closed
}
</script>
