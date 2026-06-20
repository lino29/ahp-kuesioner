<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ref } from 'vue';

const props = defineProps<{
    project: {
        id: number;
        title: string;
    };
    version: {
        id: number;
        version_number: number;
        status: string;
        public_title: string;
        introduction: string | null;
        estimated_minutes: number;
        questionnaire: {
            id: number;
            name: string;
        };
        categories: Array<{
            id: number | null;
            code: string;
            name: string;
            display_order: number;
            criteria: Array<{
                id: number | null;
                code: string;
                name: string;
                definition: string;
                display_order: number;
            }>;
        }>;
        consent_items: Array<{
            id: number | null;
            statement: string;
            is_required: boolean;
            display_order: number;
        }>;
        general_statements: Array<{
            id: number | null;
            statement: string;
            is_required: boolean;
            display_order: number;
        }>;
    };
}>();

const isDraft = props.version.status === 'draft';

// The form payload can be massive, so we dump everything into a reactive useForm.
const form = useForm({
    public_title: props.version.public_title,
    introduction: props.version.introduction || '',
    estimated_minutes: props.version.estimated_minutes,
    categories: props.version.categories ? JSON.parse(JSON.stringify(props.version.categories)) : [],
    consent_items: props.version.consent_items ? JSON.parse(JSON.stringify(props.version.consent_items)) : [],
    general_statements: props.version.general_statements ? JSON.parse(JSON.stringify(props.version.general_statements)) : [],
});

const currentTab = ref('kriteria'); // 'kriteria', 'consent', 'general'

const addCategory = () => {
    form.categories.push({
        id: null,
        code: `C${form.categories.length + 1}`,
        name: 'Kategori Baru',
        display_order: form.categories.length,
        criteria: [],
    });
};

const addCriterion = (catIndex: number) => {
    const cat = form.categories[catIndex];
    cat.criteria.push({
        id: null,
        code: `${cat.code}-${cat.criteria.length + 1}`,
        name: 'Kriteria Baru',
        definition: '',
        display_order: cat.criteria.length,
    });
};

const removeCategory = (index: number) => {
    form.categories.splice(index, 1);
};

const removeCriterion = (catIndex: number, critIndex: number) => {
    form.categories[catIndex].criteria.splice(critIndex, 1);
};

const addConsent = () => {
    form.consent_items.push({
        id: null,
        statement: '',
        is_required: true,
        display_order: form.consent_items.length,
    });
};

const removeConsent = (index: number) => {
    form.consent_items.splice(index, 1);
};

const addStatement = () => {
    form.general_statements.push({
        id: null,
        statement: '',
        is_required: false,
        display_order: form.general_statements.length,
    });
};

const removeStatement = (index: number) => {
    form.general_statements.splice(index, 1);
};

const saveDraft = () => {
    form.put(route('admin.versions.builder.update', props.version.id), {
        preserveScroll: true,
    });
};

const publishVersion = () => {
    if (confirm('Yakin ingin mempublikasikan versi ini? Setelah di-publish, kriteria tidak dapat diubah lagi.')) {
        router.post(route('admin.versions.publish', props.version.id));
    }
};
</script>

<template>
    <Head title="Questionnaire Builder" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Builder: {{ version.questionnaire.name }} (Versi {{ version.version_number }})
                    <span class="ml-2 text-sm px-2 py-1 bg-gray-200 rounded">{{ version.status.toUpperCase() }}</span>
                </h2>
                <div class="space-x-3" v-if="isDraft">
                    <button @click="saveDraft" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded font-bold" :disabled="form.processing">
                        Simpan Draf
                    </button>
                    <button @click="publishVersion" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-bold">
                        Publish Final
                    </button>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Info Utama -->
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul Publik</label>
                            <input v-model="form.public_title" type="text" class="mt-1 block w-full rounded-md border-gray-300" :disabled="!isDraft">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Estimasi Waktu (menit)</label>
                            <input v-model="form.estimated_minutes" type="number" class="mt-1 block w-full rounded-md border-gray-300" :disabled="!isDraft">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Pendahuluan (Intro)</label>
                            <textarea v-model="form.introduction" rows="3" class="mt-1 block w-full rounded-md border-gray-300" :disabled="!isDraft"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button @click="currentTab = 'kriteria'" :class="[currentTab === 'kriteria' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                            Kategori & Kriteria AHP
                        </button>
                        <button @click="currentTab = 'consent'" :class="[currentTab === 'consent' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                            Informed Consent
                        </button>
                        <button @click="currentTab = 'general'" :class="[currentTab === 'general' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                            Pernyataan Umum (Likert)
                        </button>
                    </nav>
                </div>

                <!-- Tab: Kriteria -->
                <div v-show="currentTab === 'kriteria'" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                    <div v-if="isDraft" class="flex justify-end">
                        <PrimaryButton @click="addCategory" type="button">+ Tambah Kategori</PrimaryButton>
                    </div>

                    <div v-for="(category, catIndex) in form.categories" :key="catIndex" class="border border-gray-300 rounded-lg p-4 bg-gray-50">
                        <div class="flex justify-between items-start mb-4">
                            <div class="grid grid-cols-2 gap-4 w-full mr-4">
                                <div>
                                    <label class="text-xs text-gray-500">Kode Kategori</label>
                                    <input v-model="category.code" type="text" class="block w-full text-sm border-gray-300 rounded" :disabled="!isDraft">
                                </div>
                                <div>
                                    <label class="text-xs text-gray-500">Nama Kategori</label>
                                    <input v-model="category.name" type="text" class="block w-full text-sm border-gray-300 rounded" :disabled="!isDraft">
                                </div>
                            </div>
                            <button v-if="isDraft" @click="removeCategory(catIndex)" type="button" class="text-red-600 hover:text-red-800 text-sm font-bold">Hapus</button>
                        </div>

                        <!-- Criteria list -->
                        <div class="pl-6 border-l-2 border-indigo-200 space-y-3">
                            <h4 class="text-sm font-bold text-gray-700 mb-2">Kriteria dalam kategori ini:</h4>
                            
                            <div v-for="(crit, critIndex) in category.criteria" :key="critIndex" class="bg-white p-3 border rounded shadow-sm flex items-start space-x-4">
                                <div class="w-24">
                                    <label class="text-xs text-gray-500">Kode</label>
                                    <input v-model="crit.code" type="text" class="block w-full text-sm border-gray-300 rounded" :disabled="!isDraft">
                                </div>
                                <div class="flex-1">
                                    <label class="text-xs text-gray-500">Nama Kriteria</label>
                                    <input v-model="crit.name" type="text" class="block w-full text-sm border-gray-300 rounded" :disabled="!isDraft">
                                </div>
                                <div class="flex-1">
                                    <label class="text-xs text-gray-500">Definisi</label>
                                    <textarea v-model="crit.definition" rows="1" class="block w-full text-sm border-gray-300 rounded" :disabled="!isDraft"></textarea>
                                </div>
                                <button v-if="isDraft" @click="removeCriterion(catIndex, critIndex)" type="button" class="mt-5 text-red-500 hover:text-red-700">
                                    &#10005;
                                </button>
                            </div>

                            <button v-if="isDraft" @click="addCriterion(catIndex)" type="button" class="text-sm text-indigo-600 hover:text-indigo-800 mt-2">
                                + Tambah Kriteria
                            </button>
                        </div>
                    </div>
                    <div v-if="form.categories.length === 0" class="text-center text-gray-500 py-4">Belum ada kategori.</div>
                </div>

                <!-- Tab: Consent -->
                <div v-show="currentTab === 'consent'" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                    <p class="text-sm text-gray-600 mb-4">Pernyataan persetujuan akan ditampilkan sebelum responden memulai kuesioner.</p>
                    
                    <div v-for="(consent, cIndex) in form.consent_items" :key="cIndex" class="flex space-x-4 items-start">
                        <div class="flex-1">
                            <textarea v-model="consent.statement" rows="2" class="block w-full text-sm border-gray-300 rounded" placeholder="Pernyataan..." :disabled="!isDraft"></textarea>
                        </div>
                        <div class="flex items-center h-full pt-2">
                            <input v-model="consent.is_required" type="checkbox" class="rounded border-gray-300 text-indigo-600" :disabled="!isDraft">
                            <span class="ml-2 text-sm text-gray-600">Wajib (Required)</span>
                        </div>
                        <button v-if="isDraft" @click="removeConsent(cIndex)" type="button" class="text-red-500 hover:text-red-700 pt-2">&#10005;</button>
                    </div>

                    <button v-if="isDraft" @click="addConsent" type="button" class="text-sm text-indigo-600 hover:text-indigo-800">
                        + Tambah Persetujuan
                    </button>
                </div>

                <!-- Tab: General Statements -->
                <div v-show="currentTab === 'general'" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                    <p class="text-sm text-gray-600 mb-4">Pernyataan umum untuk dinilai responden menggunakan skala Likert (sangat tidak setuju - sangat setuju).</p>
                    
                    <div v-for="(stmt, sIndex) in form.general_statements" :key="sIndex" class="flex space-x-4 items-start">
                        <div class="flex-1">
                            <textarea v-model="stmt.statement" rows="2" class="block w-full text-sm border-gray-300 rounded" placeholder="Pernyataan..." :disabled="!isDraft"></textarea>
                        </div>
                        <button v-if="isDraft" @click="removeStatement(sIndex)" type="button" class="text-red-500 hover:text-red-700 pt-2">&#10005;</button>
                    </div>

                    <button v-if="isDraft" @click="addStatement" type="button" class="text-sm text-indigo-600 hover:text-indigo-800">
                        + Tambah Pernyataan Umum
                    </button>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
