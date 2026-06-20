<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

interface Member {
    id: number;
    role: string;
    user: { id: number; name: string; email: string };
}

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
    status: string;
    creator: { id: number; name: string };
    members: Member[];
    created_at: string;
}

defineProps<{
    project: Project;
}>();

const roleLabel = (role: string) => {
    const labels: Record<string, string> = {
        owner: 'Owner',
        researcher: 'Peneliti',
        viewer: 'Viewer',
    };
    return labels[role] ?? role;
};
</script>

<template>
    <Head :title="project.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('admin.projects.index')" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                    </Link>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ project.title }}
                    </h2>
                    <span
                        class="inline-flex rounded-full px-2 text-xs font-semibold leading-5"
                        :class="{
                            'bg-green-100 text-green-800': project.status === 'active',
                            'bg-gray-100 text-gray-800': project.status === 'archived',
                        }"
                    >
                        {{ project.status === 'active' ? 'Aktif' : 'Diarsipkan' }}
                    </span>
                </div>
                <Link
                    :href="route('admin.projects.edit', project.id)"
                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                >
                    Edit
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <!-- Project Detail -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Detail Proyek</h3>
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Kode</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-mono">{{ project.code }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Peneliti</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ project.researcher_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Institusi</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ project.institution || '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Telepon</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ project.contact_phone || '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ project.contact_email || '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Dibuat oleh</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ project.creator.name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Ambang CR</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ project.cr_threshold }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Ambang CVI</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ project.cvi_threshold }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Members -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Anggota Tim</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nama</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Peran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-for="member in project.members" :key="member.id">
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">{{ member.user.name }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500">{{ member.user.email }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm">
                                        <span class="inline-flex rounded-full bg-blue-100 px-2 text-xs font-semibold leading-5 text-blue-800">
                                            {{ roleLabel(member.role) }}
                                        </span>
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
