<template>
    <div>
        <label :for="id" class="block text-md font-semibold text-gray-600">
            {{ label }}
        </label>

        <Select
            v-model="modelValue"
            showClear
            :filter="filter"
            class="!text-[13px]"
            :options="option"
            :disabled="disable"
            optionLabel="name"
            :placeholder="placeholder"
            fluid
        />
    </div>
</template>

<script setup>
import { ref, watch } from "vue";

// Props
const props = defineProps({
    label: String,
    id: String,
    filter: Boolean,
    option: {
        type: [Array, Object],
        required: true,
    },
    disable: {
        type: Boolean,
        default: false,
    },
    placeholder: {
        type: String,
        default: "Select an option", // Default placeholder text
    },
});

// Emits
const emit = defineEmits(["update"]);

// v-model binding
const modelValue = defineModel({
    type: [Array, Object, String],
});

// Watch for changes and emit update event
watch(modelValue, (newVal) => {
    emit("update", newVal);
});
</script>

<style scoped>
::v-deep(.p-select-label) {
    border-top-left-radius: 5px;
    border-bottom-left-radius: 5px;
    font-size: 13px !important;
    font-weight: 300 !important;
}
</style>
