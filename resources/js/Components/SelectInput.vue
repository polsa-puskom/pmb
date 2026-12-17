<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: [String, Number],
    id: String,
    class: String,
    disabled: Boolean,
    required: Boolean
});

const emit = defineEmits(['update:modelValue']);

const value = computed({
    get() {
        return props.modelValue;
    },
    set(value) {
        emit('update:modelValue', value);
    }
});
</script>

<template>
    <select
        :id="id"
        v-model="value"
        :class="[
            'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm',
            props.class
        ]"
        :disabled="disabled"
        :required="required"
    >
        <slot />
    </select>
</template>