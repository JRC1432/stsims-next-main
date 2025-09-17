<template>
    <div class="flex justify-center">
        <Dialog
            v-model:visible="visible"
            modal
            class="!rounded-[15px] w-full m-2 md:w-[500px]"
            :pt="{ content: { class: '!p-0' } }"
        >
            <!-- Header slot -->
            <template #header>
                <div class="flex items-center justify-center gap-2">
                    <Avatar class="!w-[50px] !h-[50px] !rounded-lg">
                        <component :is="icons" v-if="icons" size="30" />
                    </Avatar>
                    <div class="flex-1">
                        <div class="font-bold text-[14px] antialiased">
                            {{ title }}
                        </div>
                        <div class="text-[12px] text-gray-400">
                            {{ caption }}
                        </div>
                    </div>
                </div>
            </template>

            <!-- Form inside Dialog -->
            <div class="w-full h-full py-2 px-3">
                <div class="mb-8">
                    <slot name="popup-message"></slot>
                </div>

                <form @submit.prevent="submit" class="flex flex-col gap-6">
                    <div>
                        <slot></slot>
                    </div>

                    <div class="flex justify-end py-2">
                        <Button
                            type="submit"
                            class="!rounded-lg"
                            :loading="loading"
                        >
                            <div class="text-sm mx-3">Change Password</div>
                        </Button>
                    </div>
                </form>
            </div>
        </Dialog>
    </div>
</template>

<script setup>
const props = defineProps({
    description: String,
    title: String,
    caption: String,
    icons: Function,
    loading: Boolean,
});

const visible = defineModel("visible");

const emit = defineEmits(["submit-form"]);
function submit() {
    emit("submit-form");
}
</script>

<style>
.p-dialog-header {
    padding: 10px !important;
}
</style>
