<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import SignaturePad from 'signature_pad';

const props = defineProps<{
    modelValue: string | null;
}>();

const emit = defineEmits(['update:modelValue']);

const canvasRef = ref<HTMLCanvasElement | null>(null);
let signaturePad: SignaturePad | null = null;

const resizeCanvas = () => {
    if (!canvasRef.value) return;
    const canvas = canvasRef.value;
    // When zoomed out to less than 100%, for some very strange reason,
    // some browsers report devicePixelRatio as less than 1
    // and only part of the canvas is cleared then.
    const ratio =  Math.max(window.devicePixelRatio || 1, 1);
    
    // This part causes the canvas to be cleared
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    canvas.getContext('2d')?.scale(ratio, ratio);

    // This library does not listen for canvas changes, so after the canvas is automatically
    // cleared by the browser, SignaturePad#clear might not be called.
    // If we have existing data, we should restore it.
    if (signaturePad && props.modelValue) {
        signaturePad.clear();
        signaturePad.fromDataURL(props.modelValue, { ratio: ratio });
    }
};

onMounted(() => {
    if (canvasRef.value) {
        signaturePad = new SignaturePad(canvasRef.value, {
            penColor: 'rgb(0, 0, 0)',
            backgroundColor: 'rgb(243, 244, 246)' // Tailwind gray-100
        });

        signaturePad.addEventListener('endStroke', () => {
            if (signaturePad && !signaturePad.isEmpty()) {
                emit('update:modelValue', signaturePad.toDataURL());
            }
        });

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        if (props.modelValue) {
            signaturePad.fromDataURL(props.modelValue);
        }
    }
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', resizeCanvas);
});

watch(() => props.modelValue, (newVal) => {
    if (!newVal && signaturePad) {
        signaturePad.clear();
    }
});

const clearPad = () => {
    if (signaturePad) {
        signaturePad.clear();
        emit('update:modelValue', null);
    }
};
</script>

<template>
    <div class="signature-wrapper">
        <canvas ref="canvasRef" class="signature-canvas"></canvas>
        <button type="button" @click="clearPad" class="clear-btn">
            Bersihkan
        </button>
    </div>
</template>

<style scoped>
.signature-wrapper {
    position: relative;
    width: 100%;
    max-width: 500px;
    height: 200px;
    border: 1px solid #d1d5db; /* gray-300 */
    border-radius: 0.375rem; /* rounded-md */
    overflow: hidden;
}

.signature-canvas {
    width: 100%;
    height: 100%;
    cursor: crosshair;
    display: block;
    touch-action: none; /* Prevent scrolling when drawing on touch devices */
}

.clear-btn {
    position: absolute;
    bottom: 8px;
    right: 8px;
    padding: 4px 8px;
    background-color: white;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    font-size: 0.75rem;
    color: #4b5563;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    transition: all 0.2s;
}

.clear-btn:hover {
    background-color: #f3f4f6;
    color: #111827;
}
</style>
