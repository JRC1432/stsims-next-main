<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="flex flex-col h-full w-full pt-[30px] md:pt-20">
            <div class="flex flex-col items-center mb-10 w-full text-slate-800">
                <div
                    class="font-semibold text-2xl md:text-[30px] text-center antialiased p-2"
                >
                    Welcome to
                    <span class="text-blue-600 font-[1000]">STSIMS!</span> 👋
                </div>
                <div class="w-full sm:w-3/6 md:w-4/6 text-center text-gray-400">
                    Manage applications, track progress, and streamline
                    scholarship data — all in one place.
                </div>
            </div>
            <div class="p-5 flex flex-row justify-center">
                <messageComponent
                    messageType="error"
                    v-show="form.hasErrors"
                    :description="form.errors"
                    :icons="IconExclamationCircleFilled"
                    :message="form.errors"
                >
                </messageComponent>
            </div>
            <Transition name="fade">
                <div v-if="!hide">
                    <form @submit.prevent="submit">
                        <div class="flex flex-row justify-center gap-5">
                            <div
                                class="w-full sm:w-3/6 md:w-4/6 flex flex-col gap-4"
                            >
                                <div>
                                    <inputComponent
                                        id="email"
                                        type="text"
                                        label="Email"
                                        :withEye="false"
                                        v-model="form.email"
                                    />
                                </div>
                                <div class="w-full">
                                    <inputComponent
                                        id="password"
                                        type="password"
                                        label="Password"
                                        :withEye="true"
                                        v-model="form.password"
                                    >
                                    </inputComponent>
                                    <div
                                        class="flex flex-row justify-between mt-3"
                                    >
                                        <checkboxComponent
                                            v-model="form.remember"
                                            label="Remember me"
                                            id="rememberMe"
                                            name="remember"
                                        ></checkboxComponent>
                                        <div>
                                            <linkComponent
                                                :href="
                                                    route('password.request')
                                                "
                                                label="Forgot password?"
                                            >
                                            </linkComponent>
                                        </div>
                                    </div>
                                </div>
                                <primaryButtonComponent
                                    class="mt-10"
                                    label="Login"
                                    buttonType="submit"
                                    :buttonDisabled="form.processing"
                                ></primaryButtonComponent>
                            </div>
                        </div>
                    </form>
                </div>
                <div v-else class="w-full h-full" key="loading">
                    <div
                        class="flex items-center gap-2 w-full h-full justify-center pb-[10rem]"
                    >
                        <div class="w-[4rem]">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 300 150"
                            >
                                <path
                                    fill="none"
                                    stroke="#18A3FF"
                                    stroke-width="10"
                                    stroke-linecap="round"
                                    stroke-dasharray="300 385"
                                    stroke-dashoffset="0"
                                    d="M275 75c0 31-27 50-50 50-58 0-92-100-150-100-28 0-50 22-50 50s23 50 50 50c58 0 92-100 150-100 24 0 50 19 50 50Z"
                                >
                                    <animate
                                        attributeName="stroke-dashoffset"
                                        calcMode="spline"
                                        dur="2"
                                        values="685;-685"
                                        keySplines="0 0 1 1"
                                        repeatCount="indefinite"
                                    ></animate>
                                </path>
                            </svg>
                        </div>
                        <div class="font-light text-gray-500">
                            Logging in, please wait...
                        </div>
                    </div>
                </div>
            </Transition>
        </div>
    </GuestLayout>
</template>

<script setup>
import inputComponent from "@/Components/inputComponent.vue";
import linkComponent from "@/Components/linkComponent.vue";
import primaryButtonComponent from "@/Components/primaryButtonComponent.vue";
import checkboxComponent from "@/Components/checkboxComponent.vue";
import messageComponent from "@/Components/messageComponent.vue";
import GuestLayout from "@/Layouts/GuestLayout.vue";
import { IconExclamationCircleFilled } from "@tabler/icons-vue";
import { Head, useForm } from "@inertiajs/vue3";
import { ref } from "vue";

const hide = ref(false);
defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    errors: Object,
});

const form = useForm({
    email: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.post("/login", {
        onSuccess: () => {
            form.reset();
            hide.value = true;
            window.location.href = "/dashboard";
        },
    });
};
</script>
<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.4s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
.fade-enter-to,
.fade-leave-from {
    opacity: 1;
}
</style>
