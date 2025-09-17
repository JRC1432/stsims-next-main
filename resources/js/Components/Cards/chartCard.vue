<template>
    <Card class="!rounded-[15px] shadow-md w-full h-full">
        <template #header>
            <div class="px-3 py-2 flex items-center gap-3">
                <Avatar
                    style="height: 50px; width: 50px"
                    :class="[
                        'w-1/6 !rounded-[12px]',
                        backgroundColor,
                        iconColor,
                    ]"
                >
                    <component :is="icon" size="30" />
                </Avatar>
                <div class="w-5/6">
                    <div class="text-lg">{{ title }}</div>
                    <span class="text-gray-400 text-xs">{{ caption }}</span>
                </div>
            </div>
        </template>
        <template #content>
            <slot />
        </template>
    </Card>
</template>
<script setup>
defineProps({
    backgroundColor: String,
    iconColor: String,
    title: String,
    caption: String,
    icon: Function,
});
</script>
