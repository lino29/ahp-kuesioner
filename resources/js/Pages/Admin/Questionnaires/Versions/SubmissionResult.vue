<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps<{
    version: {
        id: number;
        version_number: number;
        public_title: string;
    };
    submission: {
        id: number;
        status: string;
        submitted_at: string | null;
        expert: {
            name: string;
            institution: string;
            position: string;
        };
        signature_image: string | null;
    };
    consistencyResults: Array<{
        category_name: string;
        cr: number;
        is_consistent: boolean;
    }>;
    individualWeights: Record<number, Array<{
        criterion_name: string;
        criterion_code: string;
        weight: number;
        rank: number;
    }>>;
    assetCategories: any[];
}>();

const formatPercent = (val: number) => {
    return (val * 100).toFixed(2) + '%';
};
</script>

<template>
    <Head :title="`Hasil Kuesioner - ${submission.expert.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center space-x-4">
                <Link :href="route('admin.versions.dashboard.show', version.id)" class="text-gray-500 hover:text-gray-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </Link>
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Hasil Individual: {{ submission.expert.name }}
                    </h2>
                    <p class="text-sm text-gray-500">Versi {{ version.version_number }} &mdash; {{ version.public_title }}</p>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Identitas Pakar -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div class="space-y-2">
                            <h3 class="text-lg font-bold text-gray-800">Profil Responden</h3>
                            <p class="text-sm"><strong>Nama:</strong> {{ submission.expert.name }}</p>
                            <p class="text-sm"><strong>Instansi:</strong> {{ submission.expert.institution || '-' }}</p>
                            <p class="text-sm"><strong>Jabatan:</strong> {{ submission.expert.position || '-' }}</p>
                            <p class="text-sm"><strong>Waktu Submit:</strong> {{ submission.submitted_at || 'Belum' }}</p>
                        </div>
                        <div class="mt-4 md:mt-0 text-right">
                            <p class="text-sm font-semibold mb-2">Tanda Tangan Elektronik:</p>
                            <div v-if="submission.signature_image" class="h-20 w-48 border border-gray-200 rounded overflow-hidden bg-gray-50 ml-auto">
                                <img :src="submission.signature_image" alt="Tanda Tangan" class="h-full w-full object-contain">
                            </div>
                            <p v-else class="text-sm italic text-gray-400">Tidak ada data</p>
                        </div>
                    </div>
                </div>

                <!-- Rasio Konsistensi -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Rasio Konsistensi (CR)</h3>
                        <p class="text-xs text-gray-500 mt-1">Nilai CR &le; 0.1 (10%) dianggap konsisten.</p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div v-for="cr in consistencyResults" :key="cr.category_name" 
                                 class="border rounded p-4 flex flex-col items-center text-center shadow-sm"
                                 :class="cr.is_consistent ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'">
                                <span class="text-sm font-semibold text-gray-700 mb-2">{{ cr.category_name }}</span>
                                <span class="text-2xl font-black" :class="cr.is_consistent ? 'text-green-700' : 'text-red-700'">
                                    {{ formatPercent(cr.cr) }}
                                </span>
                                <span class="text-xs mt-1 font-medium px-2 py-1 rounded"
                                      :class="cr.is_consistent ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800'">
                                    {{ cr.is_consistent ? 'Konsisten' : 'Tidak Konsisten' }}
                                </span>
                            </div>
                            <div v-if="!consistencyResults || consistencyResults.length === 0" class="text-sm text-gray-500">
                                Belum ada perhitungan konsistensi.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bobot Individual per Kategori -->
                <template v-for="cat in assetCategories" :key="cat.id">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="text-lg font-medium text-gray-900">{{ cat.name }} ({{ cat.code }})</h3>
                            <p class="text-xs text-gray-500 mt-1">Urutan prioritas berdasarkan kalkulasi AHP pakar ini.</p>
                        </div>
                        <div class="p-6">
                            <table class="min-w-full divide-y divide-gray-200" v-if="individualWeights[cat.id] && individualWeights[cat.id].length > 0">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-16">Peringkat</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kriteria</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot Individual</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="item in individualWeights[cat.id]" :key="item.criterion_code">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">#{{ item.rank }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ item.criterion_name }} ({{ item.criterion_code }})</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-indigo-600">{{ formatPercent(item.weight) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div v-else class="text-center py-8 text-gray-500">
                                Belum ada data bobot kriteria.
                            </div>
                        </div>
                    </div>
                </template>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
