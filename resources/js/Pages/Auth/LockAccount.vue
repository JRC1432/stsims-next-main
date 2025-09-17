<template>
    <Head title="Locked" />
    <HeadOnlyLayout>
        <div class="w-full flex flex-col items-center justify-center p-5">
            <Card class="w-2/6 !rounded-[20px]">
                <template #title>
                    <div class="flex items-center">
                        <img
                            src="/images/seilogo.png"
                            class="size-12"
                            alt="Logo SEI"
                        />
                        <div class="ml-4 w-full">
                            <div
                                class="text-[16px] font-semibold text-gray-900 text-shadow-lg"
                            >
                                Department of Science and Technology
                            </div>
                            <div
                                class="text-[14px] text-gray-400 uppercase text-shadow-lg"
                            >
                                Science and Technology Scholarship Division
                            </div>
                        </div>
                    </div>
                </template>
                <template #content>
                    <div class="flex justify-center my-5">
                        <p class="text-gray-400 text-[12px] p">
                            Your session has been temporarily locked to help
                            protect your account and sensitive information.
                            Please re-enter your password to verify your
                            identity and continue.
                        </p>
                    </div>
                    <div class="flex flex-col gap-5 items-center w-full">
                        <div class="flex flex-col gap-2">
                            <div class="flex justify-center">
                                <Avatar
                                    v-if="page.props.auth.user.avatar === null"
                                    :label="
                                        page.props.auth.user.email
                                            .charAt(0)
                                            .toUpperCase()
                                    "
                                    style="
                                        background-color: #dee9fc;
                                        color: #1a2551;
                                        width: 5rem;
                                        height: 5rem;
                                        font-size: 2rem;
                                    "
                                    shape="circle"
                                />

                                <Avatar
                                    v-else
                                    style="
                                        background-color: #dee9fc;
                                        color: #1a2551;
                                    "
                                    shape="circle"
                                    :image="page.props.auth.user.avatar"
                                />
                            </div>
                            <div
                                class="w-full text-center text-sm font-semibold antialiased"
                            >
                                {{ page.props.auth.user.fullname }}
                            </div>
                        </div>
                        <div class="w-full">
                            <form @submit.prevent="submit">
                                <div class="">
                                    <InputComponent
                                        type="password"
                                        id="pass"
                                        label="Password"
                                        v-model="form.pass"
                                        withEye
                                    >
                                    </InputComponent>
                                </div>
                            </form>
                        </div>
                    </div>
                </template>
                <template #footer>
                    <div class="flex justify-between mt-3 gap-5 items-center">
                        <div class="flex-1 flex-row justify-center">
                            <messageComponent
                                messageType="error"
                                v-show="form.hasErrors"
                                :description="form.errors"
                                :icons="IconExclamationCircleFilled"
                                :message="form.errors"
                            >
                            </messageComponent>
                        </div>
                        <div class="flex gap-3">
                            <Button
                                @click="logout"
                                class="!rounded-lg"
                                severity="danger"
                                variant="text"
                            >
                                <div class="flex items-center gap-2 mx-3">
                                    <div class="text-sm">Logout</div>
                                </div>
                            </Button>
                            <Button
                                @click="submit"
                                class="!rounded-lg"
                                :loading="loading"
                            >
                                <div class="flex items-center gap-2 mx-3">
                                    <img
                                        src="/loading/loading_white.svg"
                                        alt="Loading"
                                        class="h-[1rem]"
                                        v-show="loading"
                                    />
                                    <div class="text-sm">Unlock</div>
                                </div>
                            </Button>
                        </div>
                    </div>
                </template>
            </Card>
        </div>
    </HeadOnlyLayout>
</template>
<script setup>
import InputComponent from "@/Components/inputComponent.vue";
import HeadOnlyLayout from "@/Layouts/HeadOnlyLayout.vue";
import messageComponent from "@/Components/messageComponent.vue";
import { Head, useForm, usePage, router } from "@inertiajs/vue3";
import { IconExclamationCircleFilled } from "@tabler/icons-vue";
import { ref } from "vue";

const page = usePage();
const loading = ref(false);

const form = useForm({
    pass: "",
});

const logout = () => {
    router.post(route("logout"));
};

const submit = () => {
    form.post(route("locked.store"), {
        onStart: () => {
            loading.value = true;
        },

        onFinish: () => {
            loading.value = false;
            form.reset();
        },
    });
};
</script>
