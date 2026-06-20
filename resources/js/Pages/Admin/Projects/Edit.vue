<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Project {
    id: number;
    code: string;
    title: string;
    researcher_name: string;
    institution: string | null;
    contact_phone: string | null;
    contact_email: string | null;
    cr_threshold: string;
    cvi_threshold: string;
}

const props = defineProps<{
    project: Project;
}>();

const form = useForm({
    code: props.project.code,
    title: props.project.title,
    researcher_name: props.project.researcher_name,
    institution: props.project.institution ?? '',
    contact_phone: props.project.contact_phone ?? '',
    contact_email: props.project.contact_email ?? '',
    cr_threshold: parseFloat(props.project.cr_threshold),
    cvi_threshold: parseFloat(props.project.cvi_threshold),
});

const submit = () => {
    form.put(route('admin.projects.update', props.project.id));
};
</script>

<template>
    <Head title="Edit Proyek" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('admin.projects.show', project.id)" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </Link>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Edit Proyek: {{ project.code }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <InputLabel for="code" value="Kode Proyek *" />
                                <TextInput id="code" v-model="form.code" type="text" class="mt-1 block w-full" required />
                                <InputError class="mt-2" :message="form.errors.code" />
                            </div>

                            <div>
                                <InputLabel for="title" value="Judul Penelitian *" />
                                <TextInput id="title" v-model="form.title" type="text" class="mt-1 block w-full" required />
                                <InputError class="mt-2" :message="form.errors.title" />
                            </div>

                            <div>
                                <InputLabel for="researcher_name" value="Nama Peneliti *" />
                                <TextInput id="researcher_name" v-model="form.researcher_name" type="text" class="mt-1 block w-full" required />
                                <InputError class="mt-2" :message="form.errors.researcher_name" />
                            </div>

                            <div>
                                <InputLabel for="institution" value="Institusi" />
                                <TextInput id="institution" v-model="form.institution" type="text" class="mt-1 block w-full" />
                                <InputError class="mt-2" :message="form.errors.institution" />
                            </div>

                            <div>
                                <InputLabel for="contact_phone" value="Telepon" />
                                <TextInput id="contact_phone" v-model="form.contact_phone" type="text" class="mt-1 block w-full" />
                                <InputError class="mt-2" :message="form.errors.contact_phone" />
                            </div>

                            <div>
                                <InputLabel for="contact_email" value="Email Kontak" />
                                <TextInput id="contact_email" v-model="form.contact_email" type="email" class="mt-1 block w-full" />
                                <InputError class="mt-2" :message="form.errors.contact_email" />
                            </div>

                            <div>
                                <InputLabel for="cr_threshold" value="Ambang CR" />
                                <input id="cr_threshold" v-model.number="form.cr_threshold" type="number" step="0.01" min="0" max="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                <p class="mt-1 text-xs text-gray-500">Default: 0.10 (rekomendasi Saaty)</p>
                                <InputError class="mt-2" :message="form.errors.cr_threshold" />
                            </div>

                            <div>
                                <InputLabel for="cvi_threshold" value="Ambang CVI" />
                                <input id="cvi_threshold" v-model.number="form.cvi_threshold" type="number" step="0.01" min="0" max="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                <p class="mt-1 text-xs text-gray-500">Default: 0.75</p>
                                <InputError class="mt-2" :message="form.errors.cvi_threshold" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <Link :href="route('admin.projects.show', project.id)" class="text-sm text-gray-600 hover:text-gray-900">
                                Batal
                            </Link>
                            <PrimaryButton :disabled="form.processing">
                                Simpan Perubahan
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
