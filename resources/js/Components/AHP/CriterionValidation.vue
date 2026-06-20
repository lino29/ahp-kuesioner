<script setup lang="ts">
const props = defineProps<{
    modelValue: string | null;
    code: string;
    name: string;
    description: string;
}>();

const emit = defineEmits(['update:modelValue']);

const options = [
    { code: 'SR', label: 'Sangat Relevan' },
    { code: 'R', label: 'Relevan' },
    { code: 'KR', label: 'Kurang Relevan' },
    { code: 'TR', label: 'Tidak Relevan' },
];

const setVal = (val: string) => {
    emit('update:modelValue', val);
};
</script>

<template>
    <div class="crit-card" :class="{ 'answered': modelValue !== null }">
        <div class="crit-head">
            <span class="crit-code">{{ code }}</span>
            <span class="crit-name">{{ name }}</span>
        </div>
        <p class="crit-def">{{ description }}</p>
        <div class="opt-group">
            <button 
                v-for="opt in options" 
                :key="opt.code"
                type="button" 
                class="opt-btn"
                :class="[`sel-${opt.code}`, { 'on': modelValue === opt.code }]"
                @click="setVal(opt.code)"
            >
                {{ opt.code }} · {{ opt.label }}
            </button>
        </div>
    </div>
</template>
