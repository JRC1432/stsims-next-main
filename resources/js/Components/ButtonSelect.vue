<template>
    <div>
        <label :for="id" class="block text-md font-semibold text-gray-600">
            {{ labelname }}
        </label>

        <SelectButton
            v-model="internalValue"
            :options="options"
            size="small"
            optionLabel="name"
            optionValue="code"
            fluid
        />
    </div>
</template>

<script setup>
import { ref, watch } from "vue";

const props = defineProps({
    modelValue: [String, Boolean, Object],
    options: {
        type: Array,
        required: true,
    },
    label: {
        type: String,
        default: "",
    },

    labelname: {
        type: String,
        default: "Select",
    },
    id: String,
});

const emit = defineEmits(["update:modelValue"]);

const internalValue = ref(props.modelValue);

watch(
    () => props.modelValue,
    (newVal) => {
        internalValue.value = newVal;
    }
);

watch(internalValue, (newVal) => {
    emit("update:modelValue", newVal);
});
</script>
