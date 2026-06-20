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

const resetForm = useForm({});
const confirmReset = () => {
    if (confirm("PERINGATAN: Anda yakin ingin menghapus SELURUH data responden untuk versi ini? Tindakan ini tidak dapat dibatalkan!")) {
        resetForm.delete(route('admin.versions.dashboard.reset', props.version.id), {
            preserveScroll: true,
            onSuccess: () => alert('Data berhasil di-reset.')
        });
    }
};

const restoreForm = useForm({
    backup_file: null as File | null
});
const handleFileChange = (e: any) => {
    restoreForm.backup_file = e.target.files[0];
};
const submitRestore = () => {
    if (confirm("Apakah Anda yakin ingin memulihkan data dari file ini?")) {
        restoreForm.post(route('admin.versions.dashboard.restore', props.version.id), {
            preserveScroll: true,
            onSuccess: () => {
                alert('Data berhasil dipulihkan.');
                restoreForm.reset();
                if (document.querySelector('input[type="file"]')) {
                    (document.querySelector('input[type="file"]') as HTMLInputElement).value = '';
                }
            }
        });
    }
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

                <!-- Manajemen Data (M8) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8 border border-red-100">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Manajemen Data Kuesioner</h3>
                            <p class="text-xs text-gray-500 mt-1">Backup, Restore, atau Hapus seluruh data responden untuk versi kuesioner ini.</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-6">
                        
                        <!-- Backup & Restore -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Backup -->
                            <div class="border rounded-lg p-5 bg-blue-50/30 border-blue-100 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-semibold text-blue-800">Backup Data (Export)</h4>
                                    <p class="text-sm text-gray-600 mt-2 mb-4">Unduh seluruh isian responden, bobot, dan tanda tangan dalam format JSON.</p>
                                </div>
                                <div>
                                    <a :href="route('admin.versions.dashboard.backup', version.id)" 
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Download Backup
                                    </a>
                                </div>
                            </div>

                            <!-- Restore -->
                            <div class="border rounded-lg p-5 bg-green-50/30 border-green-100 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-semibold text-green-800">Restore Data (Import)</h4>
                                    <p class="text-sm text-gray-600 mt-2 mb-4">Pulihkan data responden dari file JSON backup sebelumnya.</p>
                                </div>
                                <form @submit.prevent="submitRestore" class="flex items-center gap-3">
                                    <input type="file" ref="restoreFileInput" accept=".json" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 border rounded-md" @change="handleFileChange">
                                    <PrimaryButton :disabled="restoreForm.processing || !restoreForm.backup_file" class="bg-green-600 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 whitespace-nowrap">
                                        {{ restoreForm.processing ? 'Uploading...' : 'Restore' }}
                                    </PrimaryButton>
                                </form>
                            </div>
                        </div>

                        <!-- Reset / Hapus -->
                        <div class="border rounded-lg p-5 bg-red-50/30 border-red-200 mt-6 flex items-center justify-between">
                            <div>
                                <h4 class="font-semibold text-red-800">Hapus Seluruh Data Responden (Reset)</h4>
                                <p class="text-sm text-red-600 mt-1">PERINGATAN: Tindakan ini akan menghapus permanen seluruh data isian responden dan hasil kalkulasi pada versi ini.</p>
                            </div>
                            <div>
                                <button @click="confirmReset" :disabled="resetForm.processing" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 whitespace-nowrap">
                                    {{ resetForm.processing ? 'Menghapus...' : 'Hapus Semua Data' }}
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
