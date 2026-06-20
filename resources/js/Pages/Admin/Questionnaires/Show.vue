<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps<{
    project: {
        id: number;
        title: string;
    };
    questionnaire: {
        id: number;
        name: string;
        description: string | null;
        versions: Array<{
            id: number;
            version_number: number;
            public_title: string;
            status: string;
            published_at: string | null;
        }>;
    };
}>();

const createNewVersion = () => {
    router.post(route('admin.questionnaires.versions.store', props.questionnaire.id));
};

const copyPublicLink = (versionId: number) => {
    const url = route('public.kuesioner.start', versionId);
    navigator.clipboard.writeText(url).then(() => {
        alert('Tautan publik berhasil disalin!');
    }).catch(err => {
        alert('Gagal menyalin tautan.');
        console.error(err);
    });
};
</script>

<template>
    <Head title="Detail Kuesioner" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Kuesioner: {{ questionnaire.name }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Info Kuesioner -->
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-600 mb-4">{{ questionnaire.description || 'Tidak ada deskripsi.' }}</p>
                    <Link :href="route('admin.projects.questionnaires.index', project.id)" class="text-sm text-blue-600 hover:underline">
                        &larr; Kembali ke Daftar Kuesioner
                    </Link>
                </div>

                <!-- Versi -->
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Versi Kuesioner</h3>
                        <button @click="createNewVersion" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                            + Buat Versi Baru (Duplikat dari yang terbaru)
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div v-for="version in questionnaire.versions" :key="version.id" class="border rounded-lg p-4 flex justify-between items-center">
                            <div>
                                <h4 class="font-semibold text-gray-800">Versi {{ version.version_number }} - {{ version.public_title }}</h4>
                                <div class="text-sm text-gray-500 mt-1 flex space-x-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                        :class="{
                                            'bg-gray-100 text-gray-800': version.status === 'draft',
                                            'bg-green-100 text-green-800': version.status === 'published',
                                            'bg-red-100 text-red-800': version.status === 'archived'
                                        }">
                                        {{ version.status.toUpperCase() }}
                                    </span>
                                    <span v-if="version.published_at">Dipublikasikan: {{ new Date(version.published_at).toLocaleDateString() }}</span>
                                </div>
                            </div>
                            <div class="flex space-x-3 items-center">
                                <Link
                                    v-if="version.status === 'draft'"
                                    :href="route('admin.versions.builder.edit', version.id)"
                                    class="text-indigo-600 hover:text-indigo-900 text-sm"
                                >
                                    Edit Kriteria (Builder)
                                </Link>
                                <Link
                                    v-else
                                    :href="route('admin.versions.builder.edit', version.id)"
                                    class="text-gray-600 hover:text-gray-900 text-sm"
                                >
                                    Lihat Detail
                                </Link>

                                <button
                                    v-if="version.status === 'published'"
                                    @click="copyPublicLink(version.id)"
                                    class="text-green-600 hover:text-green-900 font-medium text-sm"
                                    :title="'Salin tautan publik kuesioner'"
                                >
                                    Salin Tautan Publik
                                </button>
                                <Link
                                    v-if="version.status === 'draft'"
                                    :href="route('admin.versions.publish', version.id)"
                                    method="post"
                                    as="button"
                                    class="text-green-600 hover:text-green-900 font-medium text-sm"
                                >
                                    Publish
                                </Link>

                                <Link
                                    :href="route('admin.versions.dashboard.show', version.id)"
                                    class="text-blue-600 hover:text-blue-900 font-medium text-sm"
                                >
                                    Dashboard Analitik
                                </Link>
                            </div>
                        </div>

                        <p v-if="questionnaire.versions.length === 0" class="text-gray-500 text-sm">
                            Belum ada versi kuesioner.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
