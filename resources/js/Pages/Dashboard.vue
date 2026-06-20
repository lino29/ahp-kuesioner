<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    publishedVersionId?: number;
    publishedVersionTitle?: string;
}>();
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        Selamat datang di Dashboard Admin! Anda telah berhasil login.
                    </div>
                </div>

                <!-- Shortcut to Analytics Dashboard -->
                <div v-if="publishedVersionId" class="overflow-hidden bg-indigo-50 border border-indigo-100 shadow-sm sm:rounded-lg">
                    <div class="p-6 flex flex-col sm:flex-row items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-indigo-900">Dashboard Analitik Kuesioner (Aktif)</h3>
                            <p class="text-sm text-indigo-700 mt-1">{{ publishedVersionTitle }}</p>
                        </div>
                        <div class="mt-4 sm:mt-0">
                            <Link
                                :href="route('admin.versions.dashboard.show', publishedVersionId)"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                Buka Dashboard Analitik
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
