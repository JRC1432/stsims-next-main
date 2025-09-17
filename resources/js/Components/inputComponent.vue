<template>
    <div class="">
        <label :for="id" class="block text-md font-semibold text-gray-600">
            {{ label }}
        </label>

        <!-- Date Picker -->
        <DatePicker
            v-if="type === 'date'"
            v-model="modelValue"
            :id="id"
            :disabled="disable"
            dateFormat="mm/dd/yy"
            :placeholder="placeholder || 'MM/DD/YYYY'"
            :pt="{
                day: { class: ' !text-xs' },
                weekDay: { class: ' !text-sm !font-semibold' },
                month: { class: ' !text-sm' },
                panel: { class: '!rounded-[15px]' },
                root: { class: 'rounded-[6px] !text-sm' },
            }"
            :v-keyfilter="keyfilter"
            fluid
        />

        <!-- AutoComplete -->
        <AutoComplete
            v-else-if="type === 'auto'"
            v-model="modelValue"
            :suggestions="option"
            :id="id"
            :disabled="disable"
            optionLabel="name"
            :placeholder="placeholder"
            force-selection
            @complete="onComplete"
            fluid
            :pt="{
                root: { class: '!rounded-[6px] !text-xs' },
            }"
        >
            <template #option="slotProps">
                <slot name="option" v-bind="slotProps.option"></slot>
            </template>
        </AutoComplete>

        <!-- InputMask -->
        <InputMask
            :id="id"
            v-model="modelValue"
            v-else-if="type === 'mask'"
            :mask="mask"
            :placeholder="placeholder || mask"
            class="rounded-[6px] text-sm"
            fluid
        />

        <!-- Text, Password, Textarea -->
        <IconField class="relative" v-else>
            <InputText
                :id="id"
                :type="computedType"
                v-if="type != 'textarea'"
                v-model="modelValue"
                autocomplete="off"
                :placeholder="placeholder"
                class="rounded-[6px] text-sm"
                autofocus
                fluid
                :v-keyfilter="keyfilter"
                :disabled="disable"
            >
            </InputText>

            <Textarea
                v-model="modelValue"
                v-else
                rows="5"
                :placeholder="placeholder"
                fluid
                class="rounded-[6px] !text-[13px]"
            />
            <InputIcon
                v-if="withEye"
                class="pi cursor-pointer"
                :class="computedType === 'password' ? 'pi-eye' : 'pi-eye-slash'"
                @click="togglePassword"
            />
        </IconField>
    </div>
</template>

<script setup>
import { ref, computed } from "vue";

// Props
const props = defineProps({
    label: String,
    placeholder: {
        type: String,
        default: "",
    },
    type: {
        type: String,
        default: "text",
    },
    withEye: Boolean,
    keyfilter: [String, RegExp],
    id: String,
    disable: {
        type: Boolean,
        default: false,
    },
    mask: {
        type: String,
        default: "",
    },
    option: {
        type: [Array, Object],
    },
    typeSearch: String,
});

// v-model binding
const modelValue = defineModel({
    type: [String, Date, Object, null, Number],
    required: true,
});

// Password toggle logic
const showPassword = ref(false);
const togglePassword = () => {
    showPassword.value = !showPassword.value;
};

const emit = defineEmits(["update:modelValue", "complete"]);
function onComplete(event) {
    emit("complete", { event: event.query, type: props.typeSearch });
}

// Determine actual input type
const computedType = computed(() => {
    if (props.withEye && props.type === "password") {
        return showPassword.value ? "text" : "password";
    }
    return props.type;
});
</script>
