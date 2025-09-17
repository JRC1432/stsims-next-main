<template>
    <Button
        :type="type"
        :label="label"
        :icon="icon"
        :class="customClass"
        @click="handleClick"
    />
</template>

<script setup>
import Button from "primevue/button";
import { defineProps, defineEmits } from "vue";

const props = defineProps({
    type: { type: String, default: null },
    label: { type: String, default: null },
    icon: { type: String, default: null },
    customClass: { type: String, default: null },
});

const emit = defineEmits(["click"]);

const handleClick = () => {
    emit("click");
};
</script>
