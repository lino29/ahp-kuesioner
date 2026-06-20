<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps<{
    project: any;
    questionnaire: any;
    version: any;
    stats: {
        total: number;
        submitted: number;
        draft: number;
    };
    latestRun: any;
    groupWeights: Record<number, Array<{
        criterion_name: string;
        criterion_code: string;
        weight: number;
        rank: number;
    }>>;
    assetCategories: any[];
    respondents: any[];
}>();

const aggregateForm = useForm({});

const runAggregation = () => {
    aggregateForm.post(route('admin.versions.dashboard.aggregate', props.version.id), {
        preserveScroll: true,
        onSuccess: () => alert('Agregasi Berhasil!')
    });
};
</script>

<template>
    <Head :title="`Dashboard Analitik - Versi ${version.version_number}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('admin.projects.questionnaires.show', [project.id, questionnaire.id])" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </Link>
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        Dashboard Analitik
                    </h2>
                    <p class="text-sm text-gray-500">Versi {{ version.version_number }}</p>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <!-- Status Responden -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm font-medium">Total Responden</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2">{{ stats.total }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-green-500">
                        <div class="text-gray-500 text-sm font-medium">Kuesioner Selesai (Submitted)</div>
                        <div class="text-3xl font-bold text-green-600 mt-2">{{ stats.submitted }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-yellow-400">
                        <div class="text-gray-500 text-sm font-medium">Masih Mengisi (Draft)</div>
                        <div class="text-3xl font-bold text-yellow-600 mt-2">{{ stats.draft }}</div>
                    </div>
                </div>

                <!-- Aggregation Action -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Agregasi AHP (AIJ)</h3>
                        <p class="text-sm text-gray-500 mt-1">Jalankan ulang kalkulasi agregasi bobot dari responden yang valid.</p>
                        <p v-if="latestRun" class="text-xs text-gray-400 mt-2">Update Terakhir: {{ latestRun.created_at }} (Method: {{ latestRun.method }})</p>
                    </div>
                    <div>
                        <PrimaryButton 
                            @click="runAggregation" 
                            :disabled="aggregateForm.processing || stats.submitted === 0"
                        >
                            {{ aggregateForm.processing ? 'Menghitung...' : 'Jalankan Agregasi' }}
                        </PrimaryButton>
                    </div>
                </div>

                <!-- Hasil Agregasi per Kategori -->
                <div v-if="latestRun" class="space-y-6">
                    <div v-for="cat in assetCategories" :key="cat.id" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">{{ cat.name }} ({{ cat.code }})</h3>
                        </div>
                        <div class="p-6">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peringkat</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kriteria</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot (AIJ)</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="item in groupWeights[cat.id] || []" :key="item.criterion_code">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">#{{ item.rank }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ item.criterion_name }} ({{ item.criterion_code }})</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ (item.weight * 100).toFixed(2) }}%</td>
                                    </tr>
                                    <tr v-if="!(groupWeights[cat.id]?.length)">
                                        <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data bobot.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div v-else class="bg-gray-50 rounded-lg p-12 text-center">
                    <p class="text-gray-500">Belum ada hasil agregasi. Silakan jalankan agregasi untuk melihat bobot.</p>
                </div>

                <!-- Daftar Responden dan Tanda Tangan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Responden Pakar</h3>
                    </div>
                    <div class="p-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pakar</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanda Tangan</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="resp in respondents" :key="resp.id">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ resp.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                                              :class="resp.status === 'Submitted' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'">
                                            {{ resp.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div v-if="resp.signature_image" class="h-12 w-32 border border-gray-200 rounded overflow-hidden bg-gray-50">
                                            <img :src="resp.signature_image" alt="Tanda Tangan" class="h-full w-full object-contain">
                                        </div>
                                        <span v-else class="text-gray-400 italic">Belum ada</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <Link v-if="resp.status === 'Submitted'" :href="route('admin.versions.dashboard.submission', [version.id, resp.id])" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1 rounded-md border border-indigo-100 hover:bg-indigo-100 transition-colors">
                                            Lihat Hasil
                                        </Link>
                                    </td>
                                </tr>
                                <tr v-if="!respondents || respondents.length === 0">
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada responden.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
