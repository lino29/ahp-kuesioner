<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    modelValue: number | null; // -8 to 8 internally, or 1 to 9 mapped. Let's use standard -8 to 8. 0 = Equal (1). -8 = Left 9, 8 = Right 9
    leftName: string;
    leftCode: string;
    rightName: string;
    rightCode: string;
    pairId: string;
}>();

const emit = defineEmits(['update:modelValue']);

const currentValue = computed({
    get: () => props.modelValue !== null ? props.modelValue : 0,
    set: (val: number) => emit('update:modelValue', Number(val))
});

const isTouched = computed(() => props.modelValue !== null);

const readout = computed(() => {
    if (props.modelValue === null) return { text: 'Belum dinilai', class: 'unset' };
    const val = props.modelValue;
    if (val === 0) return { text: 'Kedua kriteria sama penting', class: '' };
    
    const abs = Math.abs(val) + 1; // 1 to 9
    const side = val < 0 ? props.leftCode : props.rightCode;
    
    if (abs === 3) return { text: `Sedikit lebih penting (${side})`, class: '' };
    if (abs === 5) return { text: `Lebih penting (${side})`, class: '' };
    if (abs === 7) return { text: `Sangat lebih penting (${side})`, class: '' };
    if (abs === 9) return { text: `Mutlak lebih penting (${side})`, class: '' };
    
    return { text: `Nilai antara (${side})`, class: '' };
});

const getAbsValue = () => {
    if (props.modelValue === null) return 1;
    return Math.abs(props.modelValue) + 1;
};

// Calculate beam rotation. 0 = 0deg. -8 = -8deg, 8 = 8deg
const beamRotation = computed(() => {
    if (props.modelValue === null) return 0;
    return props.modelValue; // 1 to 1 mapping for slight rotation
});
</script>

<template>
    <div class="pair-card" :class="{ 'touched': isTouched }">
        <div class="pair-labels">
            <div class="pair-crit left">
                <span class="code">{{ leftCode }}</span>
                <span class="name">{{ leftName }}</span>
            </div>
            <div class="pair-vs">VS</div>
            <div class="pair-crit right">
                <span class="code">{{ rightCode }}</span>
                <span class="name">{{ rightName }}</span>
            </div>
        </div>

        <div class="balance">
            <svg viewBox="0 0 340 40">
                <path d="M170 30 L160 40 L180 40 Z" fill="#DCE1E2" />
                <g class="beam" :style="{ transform: `rotate(${beamRotation}deg)` }">
                    <line x1="20" y1="14" x2="320" y2="14" stroke="#AD7F2E" stroke-width="3" stroke-linecap="round"/>
                    <rect x="20" y="14" width="16" height="16" rx="4" fill="#1F3A5F" transform="translate(-8, 0)" />
                    <rect x="320" y="14" width="16" height="16" rx="4" fill="#1F3A5F" transform="translate(-8, 0)" />
                </g>
            </svg>
        </div>

        <input 
            type="range" 
            class="ahp-slider" 
            min="-8" max="8" step="1" 
            v-model="currentValue"
        >
        
        <div class="tick-row">
            <span>9</span><span>7</span><span>5</span><span>3</span>
            <span style="font-weight:700; color:#1F3A5F;">1</span>
            <span>3</span><span>5</span><span>7</span><span>9</span>
        </div>

        <div class="pair-readout" :class="readout.class">
            {{ readout.text }} <span class="val" v-if="props.modelValue !== null">{{ getAbsValue() }}</span>
        </div>
    </div>
</template>
