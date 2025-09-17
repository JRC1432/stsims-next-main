<template>
    <Head title="Profile" />
    <AuthenticatedLayout>
        <div class="flex flex-col w-full items-center h-full gap-8 mb-5">
            <div class="w-full flex flex-col gap-4 md:!w-[50%]">
                <div class="h-[200px] flex w-full rounded-[20px] shadow-inside">
                    <div class="flex-1 flex items-center gap-2 p-5">
                        <Avatar
                            class="shadow-md mb-4 relative !w-[90px] !h-[90px]"
                            shape="circle"
                        >
                            <div
                                :class="[
                                    'relative h-full',
                                    avatarPreview ? 'w-full' : '',
                                ]"
                            >
                                <div
                                    class="h-full flex justify-center items-center"
                                >
                                    <div
                                        class="text-[30px] w-fit font-semibold"
                                        v-if="
                                            !avatarPreview &&
                                            page.props.auth.user.avatar === null
                                        "
                                    >
                                        {{
                                            page.props.auth.user.email
                                                .charAt(0)
                                                .toUpperCase()
                                        }}
                                    </div>

                                    <img
                                        v-else-if="avatarPreview != null"
                                        :src="avatarPreview"
                                        alt="Avatar"
                                        class="!w-full !h-full object-cover rounded-full"
                                    />
                                    <img
                                        v-else
                                        :src="page.props.auth.user.avatar"
                                        alt="Avatar"
                                        class="!w-full !h-full object-cover rounded-full"
                                    />
                                </div>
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
                        <div class="flex-1 text-left leading-6">
                            <div class="text-[20px] flex items-center gap-2">
                                <div>
                                    {{
                                        page.props.auth.user.fullname ??
                                        page.props.auth.user.email
                                    }}
                                </div>
                                <IconRosetteDiscountCheck
                                    class="text-blue-500"
                                />
                            </div>
                            <span class="text-[14px] text-gray-400">
                                {{ page.props.auth.user.role }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center justify-end p-5">
                        <Button
                            class="!rounded-[10px] w-fit h-fit"
                            @click="toggle"
                            ><div class="!px-4">Change Profile</div></Button
                        >
                    </div>
                </div>
                <div
                    class="h-auto w-full rounded-[20px] shadow-inside bg-slate-50 p-6"
                >
                    <div class="text-lg font-semibold mb-10">
                        User Information
                    </div>
                    <div
                        class="grid grid-cols-2 gap-y-4 gap-x-8 text-sm text-gray-700"
                    >
                        <div>
                            <div class="font-semibold">Full Name</div>
                            <div>{{ page.props.auth.user.fullname }}</div>
                        </div>

                        <div>
                            <div class="font-semibold">Agency</div>
                            <div>{{ page.props.auth.user.agencies }}</div>
                        </div>
                        <div>
                            <div class="font-semibold">Phone</div>
                            <div>{{ page.props.auth.user.phone }}</div>
                        </div>
                        <div>
                            <div class="font-semibold">Position</div>
                            <div>{{ page.props.auth.user.position }}</div>
                        </div>

                        <div>
                            <div class="font-semibold">Email</div>
                            <div>{{ page.props.auth.user.email }}</div>
                        </div>
                        <div>
                            <div class="font-semibold">Location</div>
                            <div>{{ page.props.auth.user.location }}</div>
                        </div>
                    </div>
                </div>
                <div
                    class="h-auto w-full rounded-[20px] shadow-inside bg-slate-50 p-6"
                >
                    <div class="flex justify-between items-center mb-10">
                        <div class="text-lg font-semibold">Update Password</div>
                        <Button
                            @click="submitForm"
                            class="!rounded-[10px] w-fit h-fit"
                            ><div class="!px-4">Update Password</div></Button
                        >
                    </div>

                    <div
                        class="grid grid-cols-2 gap-y-4 gap-x-8 text-sm text-gray-700"
                    >
                        <div class="flex flex-col gap-5">
                            <inputComponent
                                label="Current Password"
                                type="password"
                                id="opass"
                                with-eye
                                v-model="ProfilePassword.current"
                            ></inputComponent>

                            <inputComponent
                                label="New Password"
                                type="password"
                                id="npass"
                                v-model="ProfilePassword.new"
                            ></inputComponent>

                            <inputComponent
                                label="Confirm Password"
                                id="cpass"
                                type="password"
                                v-model="ProfilePassword.confirm"
                            ></inputComponent>
                        </div>
                        <div>
                            <messageComponent
                                v-show="ProfilePassword.hasErrors"
                                :message="ProfilePassword.errors"
                                message-type="error"
                                :icons="IconExclamationCircleFilled"
                            ></messageComponent>
                        </div>
                    </div>
                </div>
                <div
                    class="h-auto w-full rounded-[20px] shadow-inside bg-slate-50 p-6"
                >
                    <div class="flex justify-between items-center mb-10">
                        <div class="text-lg font-semibold">
                            Authentication Logs
                        </div>
                    </div>

                    <div class="text-sm text-gray-700">
                        <div v-for="item in page.props.logs" :key="item.id">
                            <div class="flex items-center gap-2 my-3">
                                <Avatar
                                    class="!w-[50px] !h-[50px] !rounded-[15px] !bg-blue-100"
                                >
                                    <IconDeviceDesktop size="25" />
                                </Avatar>
                                <div class="flex-1">
                                    <div class="text-[14px] font-semibold">
                                        <div>
                                            {{
                                                JSON.parse(item.location)
                                                    .cityName
                                            }}
                                            /
                                            {{
                                                JSON.parse(item.location)
                                                    .regionName
                                            }}
                                        </div>
                                    </div>
                                    <div class="text-[12px] text-gray-500">
                                        Session ID: {{ item.session_id }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full">
                    <Button
                        severity="danger"
                        class="w-full !rounded-[10px]"
                        outlined
                    >
                        Deactive Account
                    </Button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
    <toastComponent></toastComponent>
</template>
<script setup>
import { Head } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import inputComponent from "@/Components/inputComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import tableComponent from "@/Components/tableComponent.vue";
import messageComponent from "@/Components/messageComponent.vue";
import { usePage, useForm } from "@inertiajs/vue3";
import {
    IconRosetteDiscountCheck,
    IconExclamationCircleFilled,
    IconDeviceDesktop,
    IconPhoto,
} from "@tabler/icons-vue";
import { useToast } from "primevue";
import { ref } from "vue";
const toast = useToast();
const page = usePage();
const menu = ref(null);
const fileUpload = ref(null);
const avatarPreview = ref(null);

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
const ProfilePassword = useForm({
    current: "",
    new: "",
    confirm: "",
});
const uploadAvatarForm = useForm({
    avatar: null,
});

const submitForm = () => {
    ProfilePassword.put(route("profile.update"), {
        onSuccess: (res) => {
            var result = res.props.flash;
            ProfilePassword.reset();

            toast.add({
                severity: result.status,
                summary: "Success",
                detail: result.message,
                group: "bc",
                life: 3000,
            });
        },
    });
};

const toggle = (event) => {
    menu.value.toggle(event);
};
function onFileSelect(event) {
    const file = event.files[0];
    const reader = new FileReader();

    uploadAvatarForm.avatar = file;

    reader.onload = async (e) => {
        avatarPreview.value = e.target.result;
    };

    reader.readAsDataURL(file);

    uploadAvatarForm.post(route("profile.upload"), {
        forceFormData: true,
        onSuccess: (res) => {
            var result = res.props.flash;
            toast.add({
                severity: result.status,
                summary: "Success",
                detail: result.message,
                group: "bc",
                life: 3000,
            });
        },
    });
}
</script>
