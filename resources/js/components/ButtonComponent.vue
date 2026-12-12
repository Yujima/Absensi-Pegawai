<template>
    <button
        :type="type"
        :class="['btn', `btn-${variant}`, size ? `btn-${size}` : '', block ? 'w-100' : '']"
    >
        <icon-component v-if="icon" :name="icon" />
        <slot />
    </button>
</template>

<script setup>
    import IconComponent from './IconComponent.vue';

    defineProps({
        type: {
            type: String,
            default: 'button'
        },
        variant: {
            type: String,
            default: 'primary'
        },
        size: {
            type: String,
            default: ''
        },
        icon: {
            type: String,
            default: ''
        },
        block: {
            type: Boolean,
            default: false
        },
    });
</script>