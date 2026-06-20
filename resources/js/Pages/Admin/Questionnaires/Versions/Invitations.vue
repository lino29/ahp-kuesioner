<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps<{
    project: {
        id: number;
        title: string;
    };
    version: {
        id: number;
        version_number: number;
        public_title: string;
        invitations: Array<{
            id: number;
            token_hash: string;
            status: string;
            sent_at: string | null;
            expert: {
                full_name: string;
                email: string;
                institution: string;
            };
        }>;
    };
    experts: Array<{
        id: number;
        full_name: string;
        email: string;
    }>;
}>();

const form = useForm({
    expert_id: '',
});

const submit = () => {
    form.post(route('admin.versions.invitations.store', props.version.id), {
        onSuccess: () => form.reset(),
    });
};

const revoke = (invitationId: number) => {
    if (confirm('Yakin ingin membatalkan undangan ini?')) {
        useForm({}).post(route('admin.versions.invitations.revoke', [props.version.id, invitationId]));
    }
};
</script>

<template>
    <Head title="Manajemen Undangan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Undangan Pakar (Versi {{ version.version_number }})
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Kirim Undangan Baru</h3>
                    <form @submit.prevent="submit" class="flex items-end space-x-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700">Pilih Pakar dari Master Data</label>
                            <select v-model="form.expert_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                                <option value="" disabled>-- Pilih Pakar --</option>
                                <option v-for="expert in experts" :key="expert.id" :value="expert.id">
                                    {{ expert.full_name }} ({{ expert.email }})
                                </option>
                            </select>
                        </div>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" :disabled="form.processing">
                            Kirim Undangan (Email)
                        </button>
                    </form>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar Undangan Terkirim</h3>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase">Pakar</th>
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase">Status</th>
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase">Terkirim Pada</th>
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="invitation in version.invitations" :key="invitation.id" class="border-b hover:bg-gray-50">
                                <td class="p-4">
                                    <div class="font-bold">{{ invitation.expert.full_name }}</div>
                                    <div class="text-sm text-gray-500">{{ invitation.expert.email }}</div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2 py-1 text-xs rounded font-bold"
                                        :class="{
                                            'bg-yellow-100 text-yellow-800': invitation.status === 'pending',
                                            'bg-blue-100 text-blue-800': invitation.status === 'opened',
                                            'bg-green-100 text-green-800': invitation.status === 'completed',
                                            'bg-red-100 text-red-800': invitation.status === 'revoked',
                                        }">
                                        {{ invitation.status.toUpperCase() }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm text-gray-600">
                                    {{ invitation.sent_at ? new Date(invitation.sent_at).toLocaleString() : '-' }}
                                </td>
                                <td class="p-4 text-right">
                                    <button v-if="invitation.status === 'pending' || invitation.status === 'opened'" @click="revoke(invitation.id)" class="text-red-600 hover:text-red-900 text-sm">
                                        Batalkan
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="version.invitations.length === 0">
                                <td colspan="4" class="p-4 text-center text-gray-500">Belum ada undangan yang dikirim.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
