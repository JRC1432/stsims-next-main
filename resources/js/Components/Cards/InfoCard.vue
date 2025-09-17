<template>
    <div class="bg-slate-50 p-3 rounded-[15px] shadow-md w-full h-full flex">
        <div class="flex-1 flex flex-col justify-between">
            <div
                class="text-[16px] md:text-[16px] font-semibold min-[2080px]:text-[18px] text-gray-500"
            >
                {{ title }}
            </div>
            <div
                class="text-[30px] min-[2080px]:text-[50px] font-bold flex items-center gap-2"
            >
                <div>{{ number }}</div>
                <span
                    :class="[
                        'text-[10px] lg:text-[11px] min-[2080px]:text-[16px]  px-3 py-1 rounded-[20px]',
                        backgroundColor,
                        textColor,
                    ]"
                    >{{ span }}</span
                >
            </div>
            <div
                class="text-[12px] min-[2080px]:text-[16px] subpixel-antialiased"
            >
                {{ caption }}
            </div>
        </div>
        <div>
            <Avatar
                style="height: 55px; width: 55px"
                shape="circle"
                class="flex justify-center w-full h-full items-center"
            >
                <slot name="icon"></slot>
            </Avatar>
        </div>
    </div>
</template>
<script setup>
defineProps({
    title: String,
    number: Number,
    caption: String,
    backgroundColor: String,
    textColor: String,
    span: String,
});
</script>
