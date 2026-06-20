<script setup lang="ts">
import '../../../resources/css/respondent.css';
import { computed } from 'vue';

const props = defineProps<{
    progressPercent: number;
    stepsCount: number;
    currentStepIndex: number;
    steps: Array<{ id: string; label: string; roman: string }>;
    saveStatus?: string;
    onStepClick?: (index: number) => void;
}>();

const handleStepClick = (index: number) => {
    if (props.onStepClick) {
        props.onStepClick(index);
    }
};
</script>

<template>
    <div class="respondent-body">
        <header class="topbar no-print">
            <div class="topbar-inner">
                <div class="brand">
                    <svg class="brand-mark" viewBox="0 0 48 48" fill="none">
                        <line x1="24" y1="6" x2="24" y2="38" stroke="#D9B05C" stroke-width="2.5"/>
                        <polygon points="24,6 14,6 24,16" fill="none" stroke="#D9B05C" stroke-width="2"/>
                        <line x1="8" y1="16" x2="40" y2="16" stroke="#D9B05C" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="8" y1="16" x2="8" y2="26" stroke="#D9B05C" stroke-width="2"/>
                        <line x1="40" y1="16" x2="40" y2="26" stroke="#D9B05C" stroke-width="2"/>
                        <path d="M2 26a6 6 0 0 0 12 0z" fill="#D9B05C"/>
                        <path d="M34 26a6 6 0 0 0 12 0z" fill="#D9B05C"/>
                        <line x1="16" y1="38" x2="32" y2="38" stroke="#D9B05C" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    <div class="brand-text">
                        <strong>Kuesioner Penilaian Pakar</strong>
                        <span>Bobot Kriteria · Metode AHP</span>
                    </div>
                </div>
                <div class="progress-wrap">
                    <span v-if="saveStatus" class="text-xs text-yellow-300 font-mono mr-2">{{ saveStatus }}</span>
                    <div class="progress-track"><div class="progress-fill" :style="{ width: progressPercent + '%' }"></div></div>
                    <span class="progress-label">{{ progressPercent }}%</span>
                </div>
            </div>
            
            <nav class="stepper" aria-label="Navigasi bagian kuesioner">
                <button 
                    v-for="(step, i) in steps" 
                    :key="step.id" 
                    @click="handleStepClick(i)"
                    class="step-btn"
                    :class="{ 'active': i === currentStepIndex }"
                >
                    <span class="dot"></span>
                    <span v-if="step.roman" class="roman">{{ step.roman }}</span>
                    <span>{{ step.label }}</span>
                </button>
            </nav>
        </header>

        <main class="resp-main" role="main">
            <slot />
        </main>

        <div class="bottombar no-print">
            <div class="bottombar-inner">
                <slot name="bottombar-left">
                    <button class="resp-btn btn-outline btn-sm" disabled>&larr; Kembali</button>
                </slot>
                
                <span class="step-tag">Langkah {{ currentStepIndex + 1 }} dari {{ stepsCount }}</span>
                
                <slot name="bottombar-right">
                    <button class="resp-btn btn-primary">Lanjut &rarr;</button>
                </slot>
            </div>
        </div>
    </div>
</template>
