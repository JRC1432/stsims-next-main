<template>
    <Head title="Account Activation" />
    <HeadOnlyLayout>
        <div class="w-full flex flex-col items-center justify-center p-5">
            <Card class="w-full md:w-2/6 flex-1 !rounded-[20px]">
                <template #title>
                    <div class="flex items-center">
                        <img
                            src="/images/seilogo.png"
                            class="size-12"
                            alt="Logo SEI"
                        />
                        <div class="ml-4 w-full">
                            <div
                                class="text-[12px] sm:text-[12px] md:text-[13px] lg:text-[15px] font-semibold text-gray-900 text-shadow-lg"
                            >
                                Department of Science and Technology
                            </div>
                            <div
                                class="text-xs sm:text-[12px] md:text-[12px] lg:text-[13px] text-gray-400 uppercase text-shadow-lg"
                            >
                                Science and Technology Scholarship Division
                            </div>
                        </div>
                    </div>
                </template>
                <template #content>
                    <div class="flex justify-center my-5">
                        <div class="text-gray-400">
                            We’re almost done! Please take a moment to fill in
                            your personal information to finalize your account
                            setup and gain access to all features.
                        </div>
                    </div>
                    <div class="flex flex-col gap-5">
                        <div class="flex justify-center my-3">
                            <Avatar
                                class="shadow-md mb-4 relative !w-[90px] !h-[90px]"
                                shape="circle"
                            >
                                <div class="relative h-full">
                                    <div
                                        class="h-full flex justify-center items-center"
                                    >
                                        <div
                                            class="text-[30px] w-fit font-semibold"
                                            v-if="!avatarPreview"
                                        >
                                            {{
                                                page.props.auth.user.email
                                                    .charAt(0)
                                                    .toUpperCase()
                                            }}
                                        </div>
                                        <img
                                            v-else
                                            :src="avatarPreview"
                                            alt="Avatar"
                                            class="w-full h-full object-cover rounded-full"
                                        />
                                    </div>
                                    <Button
                                        :class="[
                                            'fixed m-0 !p-0 bottom-[45px] translate-x-1/2 translate-y-1/2',
                                            avatarPreview
                                                ? 'left-[40px]'
                                                : 'left-[13px]',
                                        ]"
                                        style="transform-origin: 100%"
                                        variant="text"
                                        @click="toggle"
                                        rounded
                                    >
                                        <IconCirclePlusFilled size="35" />
                                    </Button>
                                </div>
                            </Avatar>

                            <Menu ref="menu" :model="items" :popup="true">
                                <template #item="{ item, props }">
                                    <a
                                        v-ripple
                                        class="flex items-center p-2 text-gray-600 cursor-pointer"
                                        v-bind="props.action"
                                        @click="item.command"
                                    >
                                        <component
                                            :is="item.icon"
                                            size="20"
                                            class="mr-2"
                                        />
                                        <span>{{ item.label }}</span>
                                    </a>
                                </template>
                            </Menu>
                            <FileUpload
                                ref="fileUpload"
                                mode="basic"
                                customUpload
                                class="!hidden"
                                @select="onFileSelect"
                                accept="image/*"
                                auto
                            />
                        </div>
                        <div class="flex gap-2">
                            <InputComponent
                                type="text"
                                class="flex-1 capitalize-input"
                                id="fname"
                                style="text-transform: capitalize !important"
                                v-model="form.fname"
                                label="First Name"
                            >
                            </InputComponent>

                            <InputComponent
                                type="text"
                                class="flex-1 capitalize-input"
                                id="lname"
                                v-model="form.lname"
                                label="Last Name"
                            >
                            </InputComponent>
                        </div>

                        <SelectInputComponent
                            class="flex-1"
                            id="workplace"
                            v-if="
                                !page.props.auth.user.role ===
                                'University Coordinator'
                            "
                            label="Workplace"
                            :option="page.props.agencies"
                            v-model="form.workplace"
                        >
                        </SelectInputComponent>

                        <SelectInputComponent
                            class="flex-1"
                            v-if="
                                page.props.auth.user.role ===
                                    'University Coordinator' ||
                                page.props.auth.user.role === 'PSTO Staff'
                            "
                            id="workplace"
                            label="School Affiliation"
                            :option="page.props.school"
                            v-model="form.school"
                            filter
                        >
                        </SelectInputComponent>
                        <InputComponent
                            type="text"
                            class="flex-1 capitalize-input"
                            v-model="form.designation"
                            id="designation"
                            label="Designation"
                        >
                        </InputComponent>
                        <SelectInputComponent
                            label="Sex"
                            :option="options"
                            v-model="form.sex"
                        ></SelectInputComponent>
                        <InputComponent
                            type="text"
                            class="flex-1"
                            id="cnum"
                            label="Contact Number"
                            :keyfilter="/^[0-9]*$/"
                            v-model="form.cnum"
                        >
                        </InputComponent>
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
                        <div class="gap-2 flex">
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
                                    <div class="text-sm">Submit</div>
                                </div>
                            </Button>
                        </div>
                    </div>
                </template>
            </Card>
        </div>
    </HeadOnlyLayout>

    <toastComponent></toastComponent>
</template>
<script setup>
import InputComponent from "@/Components/inputComponent.vue";
import SelectInputComponent from "@/Components/selectInputComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import HeadOnlyLayout from "@/Layouts/HeadOnlyLayout.vue";
import messageComponent from "@/Components/messageComponent.vue";
import { Head, useForm, usePage, router } from "@inertiajs/vue3";
import {
    IconCirclePlusFilled,
    IconCameraPlus,
    IconPhoto,
    IconExclamationCircleFilled,
} from "@tabler/icons-vue";
import { ref } from "vue";

const page = usePage();
const menu = ref(null);
const fileUpload = ref(null);
const avatarPreview = ref(null);
const loading = ref(false);
const options = ref([
    { name: "Female", value: "Female" },
    { name: "Male", value: "Male" },
]);

const form = useForm({
    id: page.props.auth.user?.id || null,
    fname: page.props.auth.user?.firstname || "",
    lname: page.props.auth.user?.lastname || "",
    workplace: [],
    sex: [],
    school: [],
    designation: "",
    cnum: "",
    avatar: null,
});

const items = ref([
    {
        label: "Add your Photo",
        items: [
            // {
            //     label: "Take Photo (Maintenance)",
            //     icon: IconCameraPlus,
            // },

            {
                label: "Upload Photo",
                icon: IconPhoto,
                command: () => {
                    fileUpload.value.choose();
                },
            },
        ],
    },
]);

const submit = () => {
    loading.value = true;

    form.post(route("activation.update", { id: form.id }), {
        forceFormData: true,
        onFinish: () => {
            loading.value = false;
        },
    });
};

const toggle = (event) => {
    menu.value.toggle(event);
};

const logout = () => {
    router.post(route("logout"));
};

function onFileSelect(event) {
    const file = event.files[0];
    const reader = new FileReader();

    form.avatar = file;

    reader.onload = async (e) => {
        avatarPreview.value = e.target.result;
    };

    reader.readAsDataURL(file);
}
</script>
