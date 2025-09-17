<template>
    <div class="flex justify-center">
        <Dialog
            v-model:visible="visible"
            modal
            class="!rounded-[15px] w-full m-2 sm:w-1/3"
        >
            <template #header>
                <div class="flex items-center justify-center gap-2 px-2">
                    <Avatar size="medium">
                        <component :is="icons" size="20px"></component>
                    </Avatar>

                    <div class="font-bold text-[16px] antialiased">
                        {{ title }}
                    </div>
                </div>
            </template>
            <div class="mt-3 px-1">
                <div class="font-semibold">General Information</div>
                <span class="block mb-8 text-gray-500 pl-5">
                    {{ description }}
                </span>
            </div>
            <form @submit.prevent="submit">
                <slot></slot>
            </form>
            <template #footer>
                <div class="flex justify-between w-full gap-5">
                    <div class="flex-1">
                        <slot name="popup-message"></slot>
                    </div>

                    <div class="flex items-center gap-3">
                        <Button
                            type="button"
                            icon="pi pi-save"
                            label="Submit"
                            :loading="loading"
                            @click="emit('submit-form')"
                        />
                    </div>
                </div>
            </template>
        </Dialog>
    </div>
</template>

<script setup>
const props = defineProps({
    description: String,
    title: String,
    icons: Function,
    loading: Boolean,
});

const visible = defineModel("visible");

const emit = defineEmits(["submit-form"]);
</script>
<style>
.p-dialog-header {
    padding: 10px !important;
}
</style>
