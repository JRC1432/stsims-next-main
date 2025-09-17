<template>
    <ConfirmDialog group="headless">
        <template #container="{ message, rejectCallback, acceptCallback }">
            <div class="flex flex-col items-center p-7 bg-surface-0 rounded">
                <div
                    :class="[
                        'rounded-full text-primary-contrast inline-flex justify-center items-center h-24 w-24 -mt-20 shadow-md',
                        type === 'delete'
                            ? 'bg-red-50 text-red-600'
                            : 'bg-green-50 text-green-600',
                    ]"
                >
                    <component :is="icon" size="50"></component>
                </div>
                <span class="font-bold text-2xl block mb-2 mt-6">{{
                    message.header
                }}</span>
                <p class="mb-0">{{ message.message }}</p>
                <div class="flex items-center gap-2 mt-6">
                    <Button
                        label="Cancel"
                        outlined
                        severity="secondary"
                        class="!px-5 !rounded-[10px]"
                        size="small"
                        @click="rejectCallback"
                    ></Button>
                    <Button
                        :label="confirmLabel"
                        class="!px-5 !rounded-[10px]"
                        size="small"
                        :severity="color"
                        @click="acceptCallback"
                    ></Button>
                </div>
            </div>
        </template>
    </ConfirmDialog>
</template>

<script setup>
import { IconTrash } from "@tabler/icons-vue";
import { useConfirm } from "primevue/useconfirm";

const confirm = useConfirm();
const props = defineProps({
    type: String,
    confirmLabel: String,
    color: String,
    icon: {
        type: Function,
        default: IconTrash,
    },
});

const triggerConfirm = () => {
    confirm.require({
        group: "headless",
        header: "Are you sure?",
        message: "Please confirm to proceed.",
        accept: () => {
            emit("confirm", "delete");
        },
    });
};

const emit = defineEmits(["confirm"]);

defineExpose({ triggerConfirm });
</script>
