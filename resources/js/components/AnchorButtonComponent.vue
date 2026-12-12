<template>
    <a
        :href="href"
        :class="['btn', `btn-${variant}`, size ? `btn-${size}` : '', block ? 'w-100' : '']"
    >
        <icon-component v-if="icon" :name="icon" />
        <slot />
    </a>
</template>

<script setup>
    import IconComponent from './IconComponent.vue';

    defineProps({
        href: {
            type: String,
            default: '#'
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