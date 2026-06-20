<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import RespondentLayout from '@/Layouts/RespondentLayout.vue';

const props = defineProps<{
    project: {
        title: string;
        researcher_name: string;
        institution: string;
        contact_phone: string;
        contact_email: string;
    };
    version: {
        public_title: string;
        estimated_minutes: number;
    };
    expert: {
        full_name: string;
    };
}>();
</script>

<template>
    <Head :title="version.public_title" />

    <RespondentLayout
        :progressPercent="0"
        :stepsCount="1"
        :currentStepIndex="0"
        :steps="[{ id: 'mulai', label: 'Sampul', roman: '' }]"
    >
        <div class="resp-card cover-hero">
            <svg class="cover-mark" viewBox="0 0 48 48" fill="none">
                <line x1="24" y1="6" x2="24" y2="38" stroke="#AD7F2E" stroke-width="2.5"/>
                <polygon points="24,6 14,6 24,16" fill="none" stroke="#AD7F2E" stroke-width="2"/>
                <line x1="8" y1="16" x2="40" y2="16" stroke="#AD7F2E" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="8" y1="16" x2="8" y2="26" stroke="#AD7F2E" stroke-width="2"/>
                <line x1="40" y1="16" x2="40" y2="26" stroke="#AD7F2E" stroke-width="2"/>
                <path d="M2 26a6 6 0 0 0 12 0z" fill="#AD7F2E"/>
                <path d="M34 26a6 6 0 0 0 12 0z" fill="#AD7F2E"/>
                <line x1="16" y1="38" x2="32" y2="38" stroke="#AD7F2E" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
            <div class="eyebrow" style="justify-content:center;">Kuesioner Penilaian Pakar</div>
            <h1>{{ version.public_title }}</h1>
            <p class="subjudul">Penelitian: <em>{{ project.title }}</em></p>
            <span class="estimate-chip">⏱ Estimasi pengisian {{ version.estimated_minutes }} menit</span>

            <dl class="meta-box">
                <div class="meta-row"><dt>Nama peneliti</dt><dd>{{ project.researcher_name }}</dd></div>
                <div class="meta-row"><dt>Institusi</dt><dd>{{ project.institution }}</dd></div>
                <div class="meta-row"><dt>Nomor kontak</dt><dd>{{ project.contact_phone }}</dd></div>
                <div class="meta-row"><dt>Alamat surel</dt><dd>{{ project.contact_email }}</dd></div>
            </dl>

            <div style="text-align:left;">
                <p>Yth. {{ expert.full_name }},</p>
                <p>Kuesioner ini disusun untuk memperoleh penilaian pakar mengenai tingkat kepentingan kriteria yang digunakan dalam penentuan rekomendasi nilai limit awal aset lelang.</p>
                <p>Penelitian menggunakan metode <em>Analytical Hierarchy Process</em> (AHP) untuk menentukan bobot kriteria. Kriteria dibedakan berdasarkan beberapa kategori aset.</p>
                <p>Jawaban Bapak/Ibu akan digunakan secara akademis sebagai dasar pembentukan bobot kriteria. Identitas responden akan dijaga kerahasiaannya dan dapat ditampilkan dalam laporan penelitian menggunakan kode pakar.</p>
                <p>Atas kesediaan dan kontribusi Bapak/Ibu, saya menyampaikan terima kasih.<br>Hormat saya,<br><strong>{{ project.researcher_name }}</strong></p>
            </div>

            <Link :href="route('respondent.form')" class="resp-btn btn-brass mt-4">
                Mulai Mengisi Kuesioner &rarr;
            </Link>
            <p class="hint" style="margin-top:14px;">Jawaban Anda akan tersimpan otomatis.</p>
        </div>

        <template #bottombar-left>
            <div></div> <!-- Empty -->
        </template>
        <template #bottombar-right>
            <Link :href="route('respondent.form')" class="resp-btn btn-primary">Lanjut &rarr;</Link>
        </template>
    </RespondentLayout>
</template>
