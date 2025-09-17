<template>
    <Button
        raised
        :type="buttonType"
        :disabled="disabled"
        class="flex items-center !px-[20px]"
        :severity="color"
        :size="size"
        :rounded="round"
        :v-tooltip="icons ? tooltip : false"
    >
        <component :is="icons" v-if="icons" size=" 18px"></component>
        <span class="text-sm" v-if="label">{{ label }}</span>
    </Button>
</template>
<script setup>
import { computed } from "vue";

const props = defineProps({
    label: String,
    buttonType: {
        required: true,
        type: String,
    },
    buttonDisabled: Boolean,
    icons: String,
    size: String,
    round: Boolean,
    color: String,
    tooltip: String,
});

const disabled = computed(() => props.buttonDisabled);
</script>
