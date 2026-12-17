<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    applications: Object,
});

const showNimModal = ref(false);
const selectedApplication = ref(null);

const nimForm = useForm({
    nim: '',
});

const openNimModal = (application) => {
    selectedApplication.value = application;
    nimForm.nim = application.nim || '';
    showNimModal.value = true;
};

const closeNimModal = () => {
    showNimModal.value = false;
    selectedApplication.value = null;
    nimForm.reset();
};

const submitNim = () => {
    if (selectedApplication.value.nim) {
        // Update existing NIM
        nimForm.put(route('admin.kip.update-nim', selectedApplication.value.id), {
            onSuccess: () => {
                closeNimModal();
            }
        });
    } else {
        // Assign new NIM
        nimForm.post(route('admin.kip.assign-nim', selectedApplication.value.id), {
            onSuccess: () => {
                closeNimModal();
            }
        });
    }
};

const removeNim = (application) => {
    if (confirm(`Yakin ingin menghapus NIM untuk ${application.kip_nama}?`)) {
        useForm().delete(route('admin.kip.remove-nim', application.id));
    }
};

const getStatusBadge = (status) => {
    const badges = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'approved': 'bg-green-100 text-green-800',
        'rejected': 'bg-red-100 text-red-800',
        'interview': 'bg-blue-100 text-blue-800'
    };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const getStatusText = (status) => {
    const texts = {
        'pending': 'Menunggu Review',
        'approved': 'Disetujui',
        'rejected': 'Ditolak',
        'interview': 'Tahap Wawancara'
    };
    return texts[status] || status;
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID');
};
</script>

<template>
    <Head title="Manajemen Mahasiswa KIP" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Manajemen Mahasiswa KIP Kuliah
                </h2>
                <div class="text-sm text-gray-600">
                    Total: {{ applications.total }} mahasiswa
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Statistics Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-blue-600">{{ applications.total }}</div>
                                <div class="text-sm text-blue-800">Total Pendaftar KIP</div>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-green-600">
                                    {{ applications.data.filter(app => app.nim).length }}
                                </div>
                                <div class="text-sm text-green-800">Sudah Dapat NIM</div>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-yellow-600">
                                    {{ applications.data.filter(app => !app.nim).length }}
                                </div>
                                <div class="text-sm text-yellow-800">Belum Dapat NIM</div>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-purple-600">
                                    {{ applications.data.filter(app => app.status === 'approved').length }}
                                </div>
                                <div class="text-sm text-purple-800">Disetujui</div>
                            </div>
                        </div>

                        <!-- Applications Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Mahasiswa
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Data KIP
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            NIM
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tanggal Daftar
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="application in applications.data" :key="application.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ application.kip_nama }}
                                                    </div>
                                                    <div class="text-sm text-gray-500">
                                                        {{ application.user.email }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900">
                                                <div><strong>No. KIP:</strong> {{ application.kip_registration_number }}</div>
                                                <div><strong>Jenjang:</strong> {{ application.kip_jenjang }}</div>
                                                <div><strong>Prodi:</strong> {{ application.kip_prodi }}</div>
                                                <div><strong>WhatsApp:</strong> {{ application.kip_whatsapp }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div v-if="application.nim" class="text-sm">
                                                <div class="font-medium text-green-600">{{ application.nim }}</div>
                                                <div class="text-xs text-gray-500">
                                                    {{ formatDate(application.nim_assigned_at) }}
                                                </div>
                                            </div>
                                            <div v-else class="text-sm text-gray-400">
                                                Belum ada NIM
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="getStatusBadge(application.status)" 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                                {{ getStatusText(application.status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ formatDate(application.applied_at) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <button @click="openNimModal(application)"
                                                    :class="application.nim ? 'text-blue-600 hover:text-blue-900' : 'text-green-600 hover:text-green-900'">
                                                {{ application.nim ? 'Edit NIM' : 'Berikan NIM' }}
                                            </button>
                                            <button v-if="application.nim" 
                                                    @click="removeNim(application)"
                                                    class="text-red-600 hover:text-red-900">
                                                Hapus NIM
                                            </button>
                                            <Link :href="route('admin.kip.show', application.id)" 
                                                  class="text-indigo-600 hover:text-indigo-900">
                                                Detail
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6" v-if="applications.links">
                            <nav class="flex justify-center">
                                <div class="flex space-x-2">
                                    <Link v-for="link in applications.links" 
                                          :key="link.label"
                                          :href="link.url"
                                          v-html="link.label"
                                          :class="[
                                              'px-3 py-2 text-sm rounded border',
                                              link.active 
                                                  ? 'bg-blue-500 text-white border-blue-500' 
                                                  : 'bg-white text-gray-700 hover:bg-gray-50 border-gray-300'
                                          ]">
                                    </Link>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NIM Modal -->
        <div v-if="showNimModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ selectedApplication?.nim ? 'Edit NIM' : 'Berikan NIM' }}
                    </h3>
                    <div class="mb-4">
                        <div class="text-sm text-gray-600 mb-2">
                            <strong>Nama:</strong> {{ selectedApplication?.kip_nama }}
                        </div>
                        <div class="text-sm text-gray-600 mb-2">
                            <strong>Prodi:</strong> {{ selectedApplication?.kip_prodi }}
                        </div>
                        <div class="text-sm text-gray-600 mb-4">
                            <strong>No. KIP:</strong> {{ selectedApplication?.kip_registration_number }}
                        </div>
                    </div>
                    <form @submit.prevent="submitNim">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Induk Mahasiswa (NIM)
                            </label>
                            <input v-model="nimForm.nim" 
                                   type="text" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Contoh: 2025001001"
                                   required>
                            <div v-if="nimForm.errors.nim" class="text-red-600 text-sm mt-1">
                                {{ nimForm.errors.nim }}
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" 
                                    @click="closeNimModal"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded">
                                Batal
                            </button>
                            <button type="submit" 
                                    :disabled="nimForm.processing"
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded disabled:opacity-50">
                                <span v-if="nimForm.processing">Menyimpan...</span>
                                <span v-else>{{ selectedApplication?.nim ? 'Update' : 'Simpan' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>