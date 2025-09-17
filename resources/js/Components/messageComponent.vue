<template>
    <Message :severity="messageType">
        <div class="flex items-center gap-2">
            <component stroke="2" size="25px" :is="icons"></component>
            <div>
                <div
                    v-for="(item, key) in message"
                    :key="key"
                    class="text-xs/6 antialiased flex items-center"
                >
                    {{ item }}
                </div>
            </div>
        </div>
    </Message>
</template>
<script setup>
const props = defineProps({
    messageType: String,
    message: [Array, Object],
    icons: [Object, Function],
});
</script>
