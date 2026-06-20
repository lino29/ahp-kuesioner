<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import RespondentLayout from '@/Layouts/RespondentLayout.vue';
import PairwiseWidget from '@/Components/AHP/PairwiseWidget.vue';
import CriterionValidation from '@/Components/AHP/CriterionValidation.vue';
import SignaturePad from '@/Components/SignaturePad.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps<{
    project: any;
    version: any;
    expert: any;
    ahpPairs: Record<string, Array<[any, any]>>;
    draft?: any;
}>();

// Construct steps dynamically
const steps = [
    { id: 'profil', label: 'Profil Pakar', roman: 'I' },
    { id: 'persetujuan', label: 'Kesediaan', roman: 'II' },
    { id: 'validasi', label: 'Validasi Kriteria', roman: 'III' },
    { id: 'petunjuk', label: 'Petunjuk AHP', roman: 'IV' },
];

props.version.asset_categories.forEach((cat: any, index: number) => {
    steps.push({ 
        id: `banding_${cat.code}`, 
        label: cat.name, 
        roman: ['V', 'VI', 'VII', 'VIII', 'IX', 'X'][index] || '' 
    });
});

steps.push({ id: 'umum', label: 'Penilaian Umum', roman: 'VIII' }); // roman needs adjustment later but it's fine
steps.push({ id: 'konfirmasi', label: 'Konfirmasi Akhir', roman: 'IX' });

const currentStepIndex = ref(0);
const currentStepId = computed(() => steps[currentStepIndex.value].id);

// Initialize massive state
const formState: any = {
    profil: {
        expert_id: props.expert.id,
        nama: props.expert.full_name,
        instansi: props.expert.institution,
        jabatan: props.expert.position,
        pendidikan: props.expert.education,
        bidang: props.expert.expertise_field,
        lama: props.expert.experience_years,
        pengalaman: props.expert.experience_summary,
        kategori: [],
        kategoriLainnya: '',
    },
    persetujuan: {
        checks: props.version.consent_items.map(() => false),
        nama: '',
        tanggal: new Date().toISOString().slice(0, 10),
        ttd: '',
        ttd_base64: null,
    },
    validasi: {},
    perbandingan: {},
    umum: {
        items: {},
        saran: '',
    },
    konfirmasi: {
        nama: '',
        tempatTanggal: '',
        ttd: '',
        ttd_base64: null,
    }
};

props.version.asset_categories.forEach((cat: any) => {
    formState.validasi[cat.code] = { items: {}, tambahan: '' };
    cat.criteria.forEach((crit: any) => {
        formState.validasi[cat.code].items[crit.code] = { rel: null, saran: '' };
    });

    formState.perbandingan[cat.code] = { pairs: {}, catatan: '' };
    props.ahpPairs[cat.code].forEach(([a, b]) => {
        formState.perbandingan[cat.code].pairs[`${a.code}__${b.code}`] = null; // null = untouched.
    });
});

props.version.general_statements.forEach((stmt: any) => {
    formState.umum.items[stmt.id] = null;
});

if (props.draft) {
    if (props.draft.consents) {
        props.version.consent_items.forEach((item: any, index: number) => {
            const consent = props.draft.consents.find((c: any) => c.consent_item_id === item.id);
            if (consent) formState.persetujuan.checks[index] = consent.accepted;
        });
    }

    if (props.draft.criterion_validations) {
        props.draft.criterion_validations.forEach((cv: any) => {
            const catCode = cv.criterion.asset_category.code;
            const critCode = cv.criterion.code;
            if (formState.validasi[catCode] && formState.validasi[catCode].items[critCode]) {
                formState.validasi[catCode].items[critCode].rel = cv.relevance_code;
                if (cv.suggestion) formState.validasi[catCode].items[critCode].saran = cv.suggestion;
            }
        });
    }

    if (props.draft.pairwise_comparisons) {
        props.draft.pairwise_comparisons.forEach((pc: any) => {
            const catCode = pc.asset_category.code;
            const leftCode = pc.left_criterion.code;
            const rightCode = pc.right_criterion.code;
            const pairKey = `${leftCode}__${rightCode}`;
            if (formState.perbandingan[catCode] && formState.perbandingan[catCode].pairs[pairKey] !== undefined) {
                let sliderValue = pc.intensity - 1;
                if (pc.preferred_criterion_id === pc.left_criterion_id) sliderValue = -sliderValue;
                formState.perbandingan[catCode].pairs[pairKey] = sliderValue;
            }
        });
    }

    if (props.draft.general_ratings) {
        props.draft.general_ratings.forEach((gr: any) => {
            formState.umum.items[gr.general_statement_id] = gr.rating;
        });
    }

    if (props.draft.signature) {
        formState.persetujuan.nama = props.draft.signature.signer_name;
        formState.konfirmasi.nama = props.draft.signature.signer_name;
        formState.konfirmasi.tempatTanggal = props.draft.signature.place_text;
        if (props.draft.signature.signature_type === 'digital') {
            formState.persetujuan.ttd_base64 = props.draft.signature.signature_image_base64;
            formState.konfirmasi.ttd_base64 = props.draft.signature.signature_image_base64;
        } else {
            formState.persetujuan.ttd = props.draft.signature.consent_version_hash;
            formState.konfirmasi.ttd = props.draft.signature.consent_version_hash;
        }
    }
    
    if (props.draft.current_step) {
        const stepIdx = steps.findIndex(s => s.id === props.draft.current_step);
        if (stepIdx !== -1) currentStepIndex.value = stepIdx;
    }
}

// LocalStorage Auto-Load Fallback
const localDraftStr = localStorage.getItem('ahp_draft_' + props.version.id);
if (localDraftStr) {
    try {
        const localDraft = JSON.parse(localDraftStr);
        Object.assign(formState, localDraft);
    } catch (e) {
        console.error('Failed to parse local draft', e);
    }
}

const form = useForm(formState);

const lockVersion = ref(props.draft ? props.draft.lock_version : 1);
const saveStatus = ref('');

const debounce = (fn: Function, delay: number) => {
    let timeoutId: ReturnType<typeof setTimeout>;
    return (...args: any[]) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), delay);
    };
};

const autosave = debounce(async () => {
    saveStatus.value = 'Menyimpan...';
    try {
        const response = await axios.post(route('respondent.submissions.autosave'), {
            state: form.data(),
            currentStep: currentStepId.value,
            progressPercent: progressPercent.value,
            lockVersion: lockVersion.value
        });
        
        lockVersion.value = response.data.lock_version;
        saveStatus.value = 'Tersimpan';
        setTimeout(() => {
            if (saveStatus.value === 'Tersimpan') saveStatus.value = '';
        }, 3000);
    } catch (error: any) {
        if (error.response?.status === 409) {
            saveStatus.value = 'Konflik versi: Harap muat ulang.';
        } else {
            saveStatus.value = 'Gagal menyimpan.';
        }
    }
}, 1500);

// Watch for any changes in the form to trigger autosave
import { watch } from 'vue';
import axios from 'axios';

watch(() => form.data(), (newVal) => {
    localStorage.setItem('ahp_draft_' + props.version.id, JSON.stringify(newVal));
    autosave();
}, { deep: true });

const validationErrors = ref<string[]>([]);
const showValidationModal = ref(false);

const validateForm = () => {
    validationErrors.value = [];
    
    // Profil
    if (!form.profil.nama) validationErrors.value.push("Bagian I: Nama profil belum diisi.");
    
    // Persetujuan
    if (form.persetujuan.checks.some((c: boolean) => !c)) validationErrors.value.push("Bagian II: Belum semua poin pernyataan persetujuan dicentang.");
    if (!form.persetujuan.nama) validationErrors.value.push("Bagian II: Nama pakar belum diisi.");
    if (!form.persetujuan.tanggal) validationErrors.value.push("Bagian II: Tanggal persetujuan belum diisi.");
    if (!form.persetujuan.ttd && !form.persetujuan.ttd_base64) validationErrors.value.push("Bagian II: Tanda tangan elektronik belum digambar.");
    
    // Validasi
    props.version.asset_categories.forEach((cat: any) => {
        let missingCrit = false;
        cat.criteria.forEach((crit: any) => {
            if (!form.validasi[cat.code].items[crit.code].rel) missingCrit = true;
        });
        if (missingCrit) validationErrors.value.push(`Bagian III: Ada validasi kriteria yang terlewat pada kategori ${cat.name}.`);
    });
    
    // Perbandingan
    props.version.asset_categories.forEach((cat: any) => {
        let missingPair = false;
        Object.values(form.perbandingan[cat.code].pairs).forEach((val: any) => {
            if (val === null) missingPair = true;
        });
        if (missingPair) validationErrors.value.push(`Bagian AHP: Masih ada pasangan kriteria yang belum dibandingkan pada kategori ${cat.name}.`);
    });
    
    // Umum
    let missingUmum = false;
    props.version.general_statements.forEach((stmt: any) => {
        if (!form.umum.items[stmt.id]) missingUmum = true;
    });
    if (missingUmum) validationErrors.value.push("Bagian Penilaian Umum: Belum semua pernyataan diberikan nilai.");
    
    if (validationErrors.value.length > 0) {
        showValidationModal.value = true;
        return false;
    }
    return true;
};

const goNext = () => {
    if (currentStepIndex.value < steps.length - 1) {
        currentStepIndex.value++;
        autosave();
        window.scrollTo(0, 0);
    } else {
        if (!validateForm()) return;

        // Final Submit
        saveStatus.value = 'Memproses...';
        axios.post(route('respondent.submissions.submit')).then(() => {
            localStorage.removeItem('ahp_draft_' + props.version.id);
            alert('Kuesioner berhasil disubmit! Terima kasih atas partisipasi Anda.');
            window.location.href = '/';
        }).catch(() => {
            alert('Gagal melakukan submit. Silakan coba lagi.');
        });
    }
};

const goPrev = () => {
    if (currentStepIndex.value > 0) {
        currentStepIndex.value--;
        window.scrollTo(0, 0);
    }
};

const activeValidasiTab = ref(props.version.asset_categories[0]?.code);

// Computed progress
const progressPercent = computed(() => {
    // A very simple progress metric for M4
    const pct = Math.round((currentStepIndex.value / (steps.length - 1)) * 100);
    return pct;
});
</script>

<template>
    <Head :title="'Form Kuesioner - ' + version.public_title" />

    <RespondentLayout
        :progressPercent="progressPercent"
        :stepsCount="steps.length"
        :currentStepIndex="currentStepIndex"
        :steps="steps"
        :saveStatus="saveStatus"
        @stepClick="(i) => { currentStepIndex = i; autosave(); }"
    >
        <!-- Profil -->
        <div v-show="currentStepId === 'profil'" class="resp-card">
            <div class="eyebrow"><span class="roman-badge">Bagian I</span> Profil Pakar</div>
            <p class="section-intro">Data ini digunakan untuk mencatat latar belakang keahlian Bapak/Ibu sebagai responden pakar. Identitas akan dijaga kerahasiaannya.</p>
            <hr class="rule">

            <div class="field">
                <label class="flabel">Nama<span class="req">*</span></label>
                <input type="text" class="resp-input" v-model="form.profil.nama" required>
            </div>
            <div class="row2">
                <div class="field">
                    <label class="flabel">Instansi/organisasi</label>
                    <input type="text" class="resp-input" v-model="form.profil.instansi">
                </div>
                <div class="field">
                    <label class="flabel">Jabatan atau profesi</label>
                    <input type="text" class="resp-input" v-model="form.profil.jabatan">
                </div>
            </div>
            <div class="row2">
                <div class="field">
                    <label class="flabel">Pendidikan terakhir</label>
                    <input type="text" class="resp-input" v-model="form.profil.pendidikan">
                </div>
                <div class="field">
                    <label class="flabel">Bidang keahlian</label>
                    <input type="text" class="resp-input" v-model="form.profil.bidang">
                </div>
            </div>
            <div class="field" style="max-width:220px;">
                <label class="flabel">Lama pengalaman (tahun)</label>
                <input type="number" class="resp-input" v-model="form.profil.lama">
            </div>
            <div class="field">
                <label class="flabel">Pengalaman terkait</label>
                <textarea class="resp-input" v-model="form.profil.pengalaman"></textarea>
            </div>
        </div>

        <!-- Persetujuan -->
        <div v-show="currentStepId === 'persetujuan'" class="resp-card">
            <div class="eyebrow"><span class="roman-badge">Bagian II</span> Pernyataan Kesediaan</div>
            <hr class="rule">
            <div class="consent-list">
                <label v-for="(item, i) in version.consent_items" :key="item.id" class="consent-item" :class="{'on': form.persetujuan.checks[i]}">
                    <input type="checkbox" v-model="form.persetujuan.checks[i]">
                    <span>{{ item.statement }}</span>
                </label>
            </div>
            <div class="row2 mt-4">
                <div class="field">
                    <label class="flabel">Nama pakar</label>
                    <input type="text" class="resp-input" v-model="form.persetujuan.nama">
                </div>
                <div class="field">
                    <label class="flabel">Tanggal</label>
                    <input type="date" class="resp-input" v-model="form.persetujuan.tanggal">
                </div>
            </div>
            <div class="field">
                <label class="flabel">Tanda tangan elektronik (Gambarlah di kotak bawah ini)</label>
                <SignaturePad v-model="form.persetujuan.ttd_base64" />
                <p class="text-xs text-gray-500 mt-1">Gunakan mouse atau jari Anda untuk menggambar tanda tangan.</p>
            </div>
        </div>

        <!-- Validasi -->
        <div v-show="currentStepId === 'validasi'" class="resp-card">
            <div class="eyebrow"><span class="roman-badge">Bagian III</span> Validasi Kriteria</div>
            <hr class="rule">
            <div class="tabbar">
                <button 
                    v-for="cat in version.asset_categories" :key="cat.code"
                    class="tab-btn" :class="{'active': activeValidasiTab === cat.code}"
                    @click="activeValidasiTab = cat.code"
                >
                    {{ cat.name }}
                </button>
            </div>

            <div v-for="cat in version.asset_categories" :key="cat.code" v-show="activeValidasiTab === cat.code">
                <CriterionValidation 
                    v-for="crit in cat.criteria" :key="crit.code"
                    :code="crit.code" :name="crit.name" :description="crit.definition"
                    v-model="form.validasi[cat.code].items[crit.code].rel"
                />
                <div class="field mt-4">
                    <label class="flabel">Usulan Kriteria Tambahan - {{ cat.name }}</label>
                    <textarea class="resp-input" v-model="form.validasi[cat.code].tambahan"></textarea>
                </div>
            </div>
        </div>

        <!-- Petunjuk AHP -->
        <div v-show="currentStepId === 'petunjuk'" class="resp-card">
            <div class="eyebrow"><span class="roman-badge">Bagian IV</span> Petunjuk Pengisian AHP</div>
            <hr class="rule">
            <p>Pada bagian selanjutnya, Anda akan membandingkan tingkat kepentingan antar kriteria.</p>
            <table class="scale-table">
                <tr><th>Intensitas</th><th>Keterangan</th></tr>
                <tr><td>1</td><td>Kedua kriteria sama penting</td></tr>
                <tr><td>3</td><td>Sedikit lebih penting</td></tr>
                <tr><td>5</td><td>Lebih penting</td></tr>
                <tr><td>7</td><td>Sangat lebih penting</td></tr>
                <tr><td>9</td><td>Mutlak lebih penting</td></tr>
            </table>
            <div class="example-box">Geser slider ke arah kriteria yang dirasa lebih penting.</div>
        </div>

        <!-- Banding AHP (Loop per category) -->
        <template v-for="(cat, idx) in version.asset_categories" :key="'banding_'+cat.code">
            <div v-show="currentStepId === 'banding_' + cat.code">
                <div class="resp-card">
                    <div class="eyebrow">
                        <span class="roman-badge">{{ steps.find(s => s.id === 'banding_'+cat.code)?.roman }}</span> 
                        Perbandingan Berpasangan — {{ cat.name }}
                    </div>
                    <hr class="rule">
                    
                    <div class="pair-list">
                        <PairwiseWidget 
                            v-for="[a, b] in ahpPairs[cat.code]" 
                            :key="a.code + '__' + b.code"
                            :pairId="a.code + '__' + b.code"
                            :leftCode="a.code" :leftName="a.name"
                            :rightCode="b.code" :rightName="b.name"
                            v-model="form.perbandingan[cat.code].pairs[a.code + '__' + b.code]"
                        />
                    </div>
                    
                    <div class="field mt-4">
                        <label class="flabel">Catatan tambahan (opsional)</label>
                        <textarea class="resp-input" v-model="form.perbandingan[cat.code].catatan"></textarea>
                    </div>
                </div>
            </div>
        </template>

        <!-- Umum -->
        <div v-show="currentStepId === 'umum'" class="resp-card">
            <div class="eyebrow"><span class="roman-badge">Bagian VIII</span> Penilaian Umum</div>
            <hr class="rule">
            <div v-for="stmt in version.general_statements" :key="stmt.id" class="crit-card">
                <div class="crit-name">{{ stmt.statement }}</div>
                <div class="opt-group mt-2">
                    <button 
                        v-for="val in 5" :key="val"
                        class="opt-btn" :class="[`sel-${val}`, {'on': form.umum.items[stmt.id] === val}]"
                        @click="form.umum.items[stmt.id] = val"
                    >
                        {{ val }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Konfirmasi -->
        <div v-show="currentStepId === 'konfirmasi'" class="resp-card">
            <div class="eyebrow"><span class="roman-badge">Bagian IX</span> Konfirmasi Akhir</div>
            <hr class="rule">
            <p>Terima kasih telah mengisi kuesioner ini. Dengan menekan tombol Submit, Anda menyatakan bahwa seluruh isian adalah benar dan sesuai dengan penilaian profesional Anda.</p>
            <div class="row2 mt-4">
                <div class="field">
                    <label class="flabel">Nama pakar</label>
                    <input type="text" class="resp-input" v-model="form.konfirmasi.nama">
                </div>
                <div class="field">
                    <label class="flabel">Tempat, Tanggal</label>
                    <input type="text" class="resp-input" v-model="form.konfirmasi.tempatTanggal" placeholder="Jakarta, 17 Agustus 2026">
                </div>
            </div>
            <div class="field mt-4">
                <label class="flabel">Tanda tangan elektronik (Gambarlah di kotak bawah ini)</label>
                <SignaturePad v-model="form.konfirmasi.ttd_base64" />
                <p class="text-xs text-gray-500 mt-1">Pastikan seluruh bagian kuesioner telah terisi sebelum menekan Submit.</p>
            </div>
        </div>

        <template #bottombar-left>
            <button class="resp-btn btn-outline btn-sm" :disabled="currentStepIndex === 0" @click="goPrev">&larr; Kembali</button>
        </template>
        <template #bottombar-right>
            <button class="resp-btn btn-primary" @click="goNext">
                <span v-if="currentStepIndex === steps.length - 1">Submit Final &rarr;</span>
                <span v-else>Lanjut &rarr;</span>
            </button>
        </template>
    </RespondentLayout>

    <Modal :show="showValidationModal" @close="showValidationModal = false">
        <div class="p-6">
            <h2 class="text-lg font-bold text-red-600 mb-4 flex items-center gap-2">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Validasi Form Belum Lengkap
            </h2>
            <p class="text-gray-700 mb-4">Mohon maaf, Anda belum dapat melakukan submit karena bagian-bagian berikut ini masih kosong atau belum terisi sepenuhnya:</p>
            <ul class="list-disc list-inside text-sm text-gray-800 bg-red-50 p-4 rounded mb-6 space-y-1 border border-red-200">
                <li v-for="(err, idx) in validationErrors" :key="idx">{{ err }}</li>
            </ul>
            <div class="flex justify-end">
                <button @click="showValidationModal = false" class="resp-btn btn-primary px-6 py-2">Mengerti, Saya Akan Mengisi</button>
            </div>
        </div>
    </Modal>
</template>
