<template>
    <svg class="icon" :class="size ? 'icon-' + size : ''" aria-hidden="true" focusable="false">
        <use :href="`#i-${name}`" />
    </svg>
</template>

<script setup>
    defineProps({
        name: {
            type: String,
            required: true
        },
        size: {
            type: String,
            default: ''   // '', 'sm', atau 'lg'
        },
    });
</script>