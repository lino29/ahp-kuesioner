<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
    laravelVersion: string;
    phpVersion: string;
    publishedVersionId?: number | null;
}>();

function handleImageError() {
    document.getElementById('screenshot-container')?.classList.add('!hidden');
    document.getElementById('docs-card')?.classList.add('!row-span-1');
    document.getElementById('docs-card-content')?.classList.add('!flex-row');
    document.getElementById('background')?.classList.add('!hidden');
}
</script>

<template>
    <Head title="Sistem Kuesioner AHP" />
    <div class="min-h-screen bg-gray-50 text-gray-900 selection:bg-indigo-500 selection:text-white">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-indigo-600 rounded flex items-center justify-center text-white font-bold text-xl">A</div>
                    <span class="font-bold text-xl tracking-tight text-gray-900">AHP Experts</span>
                </div>
                
                <nav v-if="canLogin" class="flex gap-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition"
                    >
                        Masuk Dashboard &rarr;
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition"
                        >
                            Log in Peneliti
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 flex flex-col items-center text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-gray-900 mb-6">
                Sistem Penilaian Pakar <br class="hidden sm:block" />
                <span class="text-indigo-600">Analisis AHP</span>
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mb-10">
                Platform modern untuk mendesain, mendistribusikan, dan menganalisis kuesioner pakar menggunakan metode Analytical Hierarchy Process (AHP) secara presisi dan efisien.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <Link
                    v-if="publishedVersionId"
                    :href="route('public.kuesioner.start', publishedVersionId)"
                    class="px-8 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 transition"
                >
                    Isi Kuesioner Sekarang
                </Link>

                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="px-8 py-3 bg-white text-indigo-600 border border-indigo-600 font-semibold rounded-lg shadow-sm hover:bg-indigo-50 transition"
                >
                    Buka Dashboard
                </Link>
                <Link
                    v-else
                    :href="route('login')"
                    class="px-8 py-3 bg-white text-indigo-600 border border-indigo-600 font-semibold rounded-lg shadow-sm hover:bg-indigo-50 transition"
                >
                    Masuk sebagai Peneliti
                </Link>
            </div>
            
            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-24 text-left w-full max-w-5xl">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Builder Kuesioner</h3>
                    <p class="text-gray-600">Rancang kriteria dan hierarki AHP dengan mudah tanpa perlu coding.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Distribusi Pakar</h3>
                    <p class="text-gray-600">Undang pakar secara eksklusif menggunakan token hash yang aman.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Analitik Otomatis</h3>
                    <p class="text-gray-600">Kalkulasi Consistency Ratio (CR) dan bobot prioritas secara langsung.</p>
                </div>
            </div>
        </main>

        <footer class="mt-auto py-8 text-center text-sm text-gray-500">
            AHP Experts System &copy; 2026. Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }})
        </footer>
    </div>
</template>
