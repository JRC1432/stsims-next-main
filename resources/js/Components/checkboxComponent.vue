<template>
    <div class="flex items-center gap-2">
        <Checkbox v-model="modelValue" binary inputId="id" :name="name" />
        <label for="id" class="text-gray-400 text-xs cursor-pointer">
            {{ label }}
        </label>
    </div>
</template>

<script setup>
const props = defineProps({
    label: String,
    name: String,
    id: {
        type: String,
        required: true,
    },
});

// v-model binding
const modelValue = defineModel({ type: [Array, Boolean] });
</script>
