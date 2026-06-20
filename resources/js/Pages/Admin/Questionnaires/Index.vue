<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps<{
    project: {
        id: number;
        code: string;
        title: string;
    };
    questionnaires: {
        data: Array<{
            id: number;
            name: string;
            description: string | null;
            versions_count: number;
        }>;
        links: any[];
    };
}>();
</script>

<template>
    <Head title="Daftar Kuesioner" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Kuesioner - {{ project.title }}
                </h2>
                <Link
                    :href="route('admin.projects.questionnaires.create', project.id)"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                >
                    + Buat Kuesioner
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="border-b py-4 px-6 bg-gray-50 font-bold uppercase text-sm text-gray-600">Nama Kuesioner</th>
                                    <th class="border-b py-4 px-6 bg-gray-50 font-bold uppercase text-sm text-gray-600">Total Versi</th>
                                    <th class="border-b py-4 px-6 bg-gray-50 font-bold uppercase text-sm text-gray-600 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="q in questionnaires.data" :key="q.id" class="hover:bg-gray-50">
                                    <td class="border-b py-4 px-6">{{ q.name }}</td>
                                    <td class="border-b py-4 px-6">{{ q.versions_count }}</td>
                                    <td class="border-b py-4 px-6 text-right space-x-3">
                                        <Link :href="route('admin.projects.questionnaires.show', [project.id, q.id])" class="text-blue-600 hover:text-blue-900">
                                            Detail & Versi
                                        </Link>
                                    </td>
                                </tr>
                                <tr v-if="questionnaires.data.length === 0">
                                    <td colspan="3" class="border-b py-4 px-6 text-center text-gray-500">
                                        Belum ada kuesioner di proyek ini.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
