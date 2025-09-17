<template>
    <Toast
        position="top-right"
        group="bc"
        :pt="{
            message: {
                class: ' w-full !border-slate-100 !shadow-slate-900',
            },
            messageText: {
                class: '!w-full',
            },
            messageIcon: {
                width: 50,
                height: 50,
            },
        }"
    >
    </Toast>
</template>
<script setup>
import { IconTextSize } from "@tabler/icons-vue";
import { ref } from "vue";

const visible = ref(false);
</script>
