<script setup>
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    label: String,
});
</script>

<template>
    <Link
        :href="href"
        class="rounded-md text-sm font-semibold text-blue-600 hover:text-blue-600 outline-none"
    >
        {{ label }}
    </Link>
</template>
