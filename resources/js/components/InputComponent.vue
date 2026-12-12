<template>
    <div class="mb-3">
        <label :for="id" class="form-label"><slot /></label>
        <div :class="{ 'input-icon': icon }">
            <icon-component v-if="icon" :name="icon" />
            <input
                :type="type"
                :class="['form-control', { 'is-invalid': error }]"
                :name="name"
                :id="id"
                :value="value"
                :placeholder="placeholder"
                :autocomplete="autocomplete"
                :required="required"
            >
        </div>
        <div v-if="error" class="invalid-feedback d-block">{{ error }}</div>
        <div v-else-if="hint" class="form-text">{{ hint }}</div>
    </div>
</template>

<script setup>
    import IconComponent from './IconComponent.vue';

    defineProps({
        for: { type: String, default: '' },
        type: { type: String, default: 'text' },
        name: { type: String, default: 'name' },
        id: { type: String, default: 'name' },
        value: { type: String, default: '' },
        placeholder: { type: String, default: '' },
        autocomplete: { type: String, default: 'off' },
        icon: { type: String, default: '' },
        error: { type: String, default: '' },
        hint: { type: String, default: '' },
        required: { type: Boolean, default: false },
    });
</script>