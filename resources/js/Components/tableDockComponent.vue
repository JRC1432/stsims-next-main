<template>
    <InputGroup>
        <InputGroupAddon>
            <IconSearch size="18"></IconSearch>
        </InputGroupAddon>
        <InputText
            placeholder="Keyword Search..."
            v-model="modelValue"
            clearable
            :disabled="disableInput"
        />
        <InputGroupAddon>
            <Button
                severity="secondary"
                v-tooltip.bottom="'Refresh'"
                class="w-full h-full"
                @click="emit('toggle-refresh')"
            >
                <IconRefresh size="18"></IconRefresh>
            </Button>
        </InputGroupAddon>

        <InputGroupAddon v-if="upload == true">
            <Button
                class="flex items-center border-none w-full h-full"
                :disabled="disable"
                v-tooltip.bottom="'Import Data'"
                severity="secondary"
                @click="emit('toggle-upload', { type: 'upload' })"
            >
                <IconUpload size="18"></IconUpload>
            </Button>
        </InputGroupAddon>
        <InputGroupAddon>
            <Button
                class="flex items-center w-full h-full"
                @click="emit('toggle-modal', { type: 'create' })"
                :disabled="disable"
                severity="primary"
            >
                <IconCirclePlusFilled size="18"></IconCirclePlusFilled>
                <div>Create</div>
            </Button>
        </InputGroupAddon>
    </InputGroup>
</template>

<script setup>
import {
    IconCirclePlusFilled,
    IconUpload,
    IconRefresh,
    IconSearch,
} from "@tabler/icons-vue";

const emit = defineEmits(["toggle-modal", "toggle-refresh", "toggle-upload"]);

const modelValue = defineModel("filter", { required: true });

defineProps({
    disable: {
        type: Boolean,
        default: false,
    },
    upload: {
        type: Boolean,
        default: false,
    },
    disableInput: {
        type: Boolean,
        default: false,
    },
});
</script>
