<template>
    <PanelMenu
        :model="props.list"
        class="flex-1 overflow-auto"
        v-model:expandedKeys="expandedKeys"
        unstyled
    >
        <template #item="{ item }">
            <Link
                v-if="item.route"
                :href="item.route"
                preserve-state
                preserve-scroll
                :class="[
                    'flex items-center gap-3 px-2  rounded hover:text-blue-600 transition-all duration-300 w-full',
                    componentActive === item.component
                        ? ' text-blue-600 font-semibold'
                        : '',
                    item.subItem ? 'pl-10 py-[8px]' : 'py-[12px]',
                ]"
            >
                <component
                    :is="item.icons"
                    :size="item.subItem ? '20px' : '25px'"
                    :class="item.subItem ? '' : ''"
                    :stroke-width="1.5"
                />
                <span
                    :class="[
                        'text-nowrap truncate',
                        item.subItem ? 'text-[12px] ' : 'text-[14px]',
                    ]"
                    >{{ item.label }}</span
                >
            </Link>

            <a
                v-else
                v-ripple
                :class="[
                    'flex justify-between px-2 py-[12px] items-center cursor-pointer text-surface-700 dark:text-surface-0 w-full hover:text-blue-600 transition-all duration-300',
                    active === item.active
                        ? ' text-blue-600 font-semibold'
                        : '',
                ]"
            >
                <div class="flex items-center">
                    <component
                        :is="item.icons"
                        size="25px"
                        :stroke-width="1.5"
                    />
                    <span class="ml-2 text-[14px] text-nowrap">{{
                        item.label
                    }}</span>
                </div>

                <span
                    v-if="item.items"
                    class="pi pi-angle-down text-primary ml-auto"
                />
            </a>
        </template>
    </PanelMenu>
</template>

<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { ref, onBeforeMount, watch } from "vue";
const page = usePage();
const expandedKeys = ref({});
const active = page.component.split("/")[0];

const componentActive = page.component;
const props = defineProps({
    list: {
        required: true,
        type: Array,
    },
});

function syncExpandedKeys() {
    for (const item of props.list) {
        if (item.items) {
            const match = item.items.some(
                (sub) => sub.component === componentActive
            );
            if (match && item.label) {
                expandedKeys.value[item.label] = true;
            }
        }
    }
}

onBeforeMount(() => {
    syncExpandedKeys();
});

watch(
    () => page.component,
    () => {
        syncExpandedKeys();
    }
);
</script>
