<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';

const props = defineProps<{
    experts: {
        data: Array<{
            id: number;
            expert_code: string;
            full_name: string;
            email: string;
            institution: string;
            position: string;
            expertise_field: string;
        }>;
    };
}>();

const isModalOpen = ref(false);
const isEditMode = ref(false);

const form = useForm({
    id: null as number | null,
    expert_code: '',
    full_name: '',
    email: '',
    institution: '',
    position: '',
    education: '',
    expertise_field: '',
    experience_years: 0,
    experience_summary: '',
});

const openModal = (expert: any = null) => {
    isEditMode.value = !!expert;
    if (expert) {
        form.id = expert.id;
        form.expert_code = expert.expert_code;
        form.full_name = expert.full_name;
        form.email = expert.email;
        form.institution = expert.institution;
        form.position = expert.position;
        form.education = expert.education;
        form.expertise_field = expert.expertise_field;
        form.experience_years = expert.experience_years;
        form.experience_summary = expert.experience_summary;
    } else {
        form.reset();
        form.id = null;
    }
    isModalOpen.value = true;
};

const submit = () => {
    if (isEditMode.value && form.id) {
        form.put(route('admin.experts.update', form.id), {
            onSuccess: () => isModalOpen.value = false,
        });
    } else {
        form.post(route('admin.experts.store'), {
            onSuccess: () => isModalOpen.value = false,
        });
    }
};

const deleteExpert = (id: number) => {
    if (confirm('Yakin ingin menghapus pakar ini?')) {
        form.delete(route('admin.experts.destroy', id));
    }
};
</script>

<template>
    <Head title="Manajemen Pakar" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Data Pakar</h2>
                <button @click="openModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded font-bold">
                    + Tambah Pakar
                </button>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase">Kode</th>
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase">Nama Lengkap</th>
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase">Email</th>
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase">Institusi / Posisi</th>
                                <th class="p-4 text-sm font-bold text-gray-600 uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="expert in experts.data" :key="expert.id" class="border-b hover:bg-gray-50">
                                <td class="p-4">{{ expert.expert_code }}</td>
                                <td class="p-4">{{ expert.full_name }}</td>
                                <td class="p-4">{{ expert.email }}</td>
                                <td class="p-4">
                                    <div class="text-sm font-bold">{{ expert.institution }}</div>
                                    <div class="text-xs text-gray-500">{{ expert.position }}</div>
                                </td>
                                <td class="p-4 text-right space-x-2">
                                    <button @click="openModal(expert)" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</button>
                                    <button @click="deleteExpert(expert.id)" class="text-red-600 hover:text-red-900 text-sm">Hapus</button>
                                </td>
                            </tr>
                            <tr v-if="experts.data.length === 0">
                                <td colspan="5" class="p-4 text-center text-gray-500">Belum ada data pakar.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center overflow-x-hidden overflow-y-auto outline-none focus:outline-none">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-50" @click="isModalOpen = false"></div>
            
            <div class="relative w-auto max-w-2xl mx-auto my-6 z-50 bg-white rounded-lg shadow-lg">
                <form @submit.prevent="submit" class="w-full sm:w-[600px]">
                    <div class="flex items-start justify-between p-5 border-b border-solid rounded-t">
                        <h3 class="text-xl font-semibold">{{ isEditMode ? 'Edit Data Pakar' : 'Tambah Pakar Baru' }}</h3>
                        <button type="button" class="p-1 ml-auto border-0 text-black float-right text-3xl leading-none font-semibold outline-none focus:outline-none" @click="isModalOpen = false">×</button>
                    </div>
                    
                    <div class="relative p-6 flex-auto max-h-[70vh] overflow-y-auto space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kode Pakar</label>
                                <input v-model="form.expert_code" type="text" class="mt-1 block w-full rounded-md border-gray-300" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input v-model="form.full_name" type="text" class="mt-1 block w-full rounded-md border-gray-300" required>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input v-model="form.email" type="email" class="mt-1 block w-full rounded-md border-gray-300" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Institusi</label>
                                <input v-model="form.institution" type="text" class="mt-1 block w-full rounded-md border-gray-300" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Posisi / Jabatan</label>
                                <input v-model="form.position" type="text" class="mt-1 block w-full rounded-md border-gray-300" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pendidikan Terakhir</label>
                                <input v-model="form.education" type="text" class="mt-1 block w-full rounded-md border-gray-300" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Lama Pengalaman (Tahun)</label>
                                <input v-model="form.experience_years" type="number" class="mt-1 block w-full rounded-md border-gray-300" required>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Bidang Keahlian</label>
                                <input v-model="form.expertise_field" type="text" class="mt-1 block w-full rounded-md border-gray-300" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end p-6 border-t border-solid rounded-b">
                        <button type="button" class="text-gray-500 bg-transparent font-bold px-6 py-2 text-sm outline-none focus:outline-none mr-1 mb-1 ease-linear transition-all duration-150" @click="isModalOpen = false">Batal</button>
                        <button type="submit" class="bg-indigo-600 text-white font-bold text-sm px-6 py-3 rounded shadow hover:bg-indigo-700 outline-none focus:outline-none mr-1 mb-1 ease-linear transition-all duration-150" :disabled="form.processing">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    </AuthenticatedLayout>
</template>
