<template>
    <TieredMenu
        :model="list"
        class="flex-1 !border-none !bg-gray-100 !min-w-1 z-1000"
        :pt="{ submenu: { class: '!min-w-[200px]' } }"
    >
        <template #item="{ item, props, hasSubmenu }">
            <Link
                v-if="item.route"
                :href="item.route"
                :class="[
                    'flex items-center gap-3 px-[0.7rem] py-[10px] rounded hover:text-blue-600 transition-all duration-300 w-full',
                    componentActive === item.component
                        ? ' text-blue-600 font-semibold'
                        : '',
                ]"
                v-tooltip.top="item.subItem ? '' : item.label"
            >
                <component
                    :is="item.icons"
                    :size="item.subItem ? '20px' : '25px'"
                    :class="item.subItem ? '' : ''"
                    :stroke-width="1.5"
                />
                <span class="text-[12px]" v-if="item.subItem">{{
                    item.label
                }}</span>
            </Link>
            <a
                v-ripple
                :class="[
                    'flex items-center py-[10px] px-[0.7rem] hover:text-blue-600 cursor-pointer',
                    active === item.active
                        ? ' text-blue-600 font-semibold'
                        : '',
                ]"
                v-else
                v-tooltip.top="item.label"
            >
                <component
                    :is="item.icons"
                    :size="item.subItem ? '20px' : '25px'"
                    :class="item.subItem ? '' : ''"
                    :stroke-width="1.5"
                />
            </a>
        </template>
    </TieredMenu>
</template>

<script setup>
import { Link, usePage } from "@inertiajs/vue3";

const page = usePage();

const active = page.component.split("/")[0];
const componentActive = page.component;
defineProps({
    list: {
        required: true,
        type: Array,
    },
});
</script>
<style></style>
