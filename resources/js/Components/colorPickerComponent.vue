<template>
    <div class="">
        <label :for="id" class="block text-md font-semibold text-gray-600">
            {{ label }}
        </label>

        <InputGroup>
            <InputText
                placeholder="Price"
                :model-value="'#' + modelValue"
                readonly
            />
            <InputGroupAddon>
                <ColorPicker v-model="modelValue" :format="format" />
            </InputGroupAddon>
        </InputGroup>
    </div>
</template>

<script setup>
// Props
const props = defineProps({
    label: String,
    id: String,
    format: {
        type: String,
        default: "hex", // Default format can be 'hex', 'rgb', or 'hsl'
    },
});

// v-model binding
const modelValue = defineModel({
    type: String,
    required: true,
});
</script>
<style scoped>
.p-inputtext {
    font-size: 13px !important;
    font-weight: 300 !important;
}
</style>
