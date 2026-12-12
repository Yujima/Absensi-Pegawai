<template>
    <span class="status" :class="cls">{{ status }}</span>
</template>

<script setup>
    import { computed } from 'vue';

    const props = defineProps({
        status: {
            type: String,
            default: 'Absen'
        },
    });

    const cls = computed(() => ({
        'status-hadir': props.status === 'Hadir',
        'status-pulang': props.status === 'Pulang',
        'status-absen': props.status !== 'Hadir' && props.status !== 'Pulang',
    }));
</script>