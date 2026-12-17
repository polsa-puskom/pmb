<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    application: Object,
});

const showNimModal = ref(false);

const nimForm = useForm({
    nim: props.application.nim || '',
});

const openNimModal = () => {
    nimForm.nim = props.application.nim || '';
    showNimModal.value = true;
};

const closeNimModal = () => {
    showNimModal.value = false;
    nimForm.reset();
};

const submitNim = () => {
    if (props.application.nim) {
        // Update existing NIM
        nimForm.put(route('admin.kip.update-nim', props.application.id), {
            onSuccess: () => {
                closeNimModal();
            }
        });
    } else {
        // Assign new NIM
        nimForm.post(route('admin.kip.assign-nim', props.application.id), {
            onSuccess: () => {
                closeNimModal();
            }
        });
    }
};

const removeNim = () => {
    if (confirm(`Yakin ingin menghapus NIM untuk ${props.application.kip_nama}?`)) {
        useForm().delete(route('admin.kip.remove-nim', props.application.id));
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
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <Head :title="`Detail Mahasiswa KIP - ${application.kip_nama}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <Link :href="route('admin.kip.index')" class="text-blue-600 hover:text-blue-800 mr-4">
                        ← Kembali ke Daftar KIP
                    </Link>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight inline">
                        Detail Mahasiswa KIP
                    </h2>
                </div>
                <div class="flex space-x-2">
                    <button @click="openNimModal"
                            :class="application.nim ? 'bg-blue-500 hover:bg-blue-600' : 'bg-green-500 hover:bg-green-600'"
                            class="text-white font-medium py-2 px-4 rounded">
                        {{ application.nim ? 'Edit NIM' : 'Berikan NIM' }}
                    </button>
                    <button v-if="application.nim" 
                            @click="removeNim"
                            class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded">
                        Hapus NIM
                    </button>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Info -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Personal Info -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Mahasiswa</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.kip_nama }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Email</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.user.email }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Jenjang</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.kip_jenjang }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Program Studi</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.kip_prodi }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">WhatsApp</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.kip_whatsapp }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">No. Pendaftaran KIP</label>
                                        <div class="text-sm text-gray-900 mt-1 font-mono">{{ application.kip_registration_number }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- NIM Info -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi NIM</h3>
                                <div v-if="application.nim" class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nomor Induk Mahasiswa (NIM)</label>
                                        <div class="text-lg font-mono text-green-600 mt-1">{{ application.nim }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Diberikan Pada</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ formatDate(application.nim_assigned_at) }}</div>
                                    </div>
                                    <div v-if="application.nim_assigned_by">
                                        <label class="block text-sm font-medium text-gray-700">Diberikan Oleh</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.nim_assigned_by.name }}</div>
                                    </div>
                                </div>
                                <div v-else class="text-center py-8">
                                    <div class="text-gray-400 mb-4">
                                        <i class="fas fa-id-card text-4xl"></i>
                                    </div>
                                    <div class="text-gray-600">Mahasiswa ini belum mendapat NIM</div>
                                    <button @click="openNimModal"
                                            class="mt-4 bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded">
                                        Berikan NIM Sekarang
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Documents -->
                        <div v-if="application.documents && Object.keys(application.documents).length > 0" 
                             class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Dokumen Pendukung</h3>
                                <div class="space-y-2">
                                    <div v-for="(document, key) in application.documents" :key="key" 
                                         class="flex items-center justify-between p-3 bg-gray-50 rounded">
                                        <div class="flex items-center">
                                            <i class="fas fa-file-pdf text-red-500 mr-3"></i>
                                            <span class="text-sm font-medium">{{ key.replace('requirement_', 'Dokumen ') }}</span>
                                        </div>
                                        <a :href="document" target="_blank" 
                                           class="text-blue-600 hover:text-blue-800 text-sm">
                                            Lihat Dokumen
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Status -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Aplikasi</h3>
                                <div class="space-y-3">
                                    <div>
                                        <span :class="getStatusBadge(application.status)" 
                                              class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
                                            {{ getStatusText(application.status) }}
                                        </span>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Tanggal Daftar</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ formatDate(application.applied_at) }}</div>
                                    </div>
                                    <div v-if="application.reviewed_at">
                                        <label class="block text-sm font-medium text-gray-700">Tanggal Review</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ formatDate(application.reviewed_at) }}</div>
                                    </div>
                                    <div v-if="application.reviewer">
                                        <label class="block text-sm font-medium text-gray-700">Direview Oleh</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.reviewer.name }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Scholarship Info -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Beasiswa</h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama Beasiswa</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.scholarship.name }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Sponsor</label>
                                        <div class="text-sm text-gray-900 mt-1">{{ application.scholarship.sponsor || 'Kemendikti' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Admin Notes -->
                        <div v-if="application.admin_notes" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Catatan Admin</h3>
                                <div class="text-sm text-gray-700 bg-blue-50 p-3 rounded">
                                    {{ application.admin_notes }}
                                </div>
                            </div>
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
                        {{ application.nim ? 'Edit NIM' : 'Berikan NIM' }}
                    </h3>
                    <div class="mb-4">
                        <div class="text-sm text-gray-600 mb-2">
                            <strong>Nama:</strong> {{ application.kip_nama }}
                        </div>
                        <div class="text-sm text-gray-600 mb-2">
                            <strong>Prodi:</strong> {{ application.kip_prodi }}
                        </div>
                        <div class="text-sm text-gray-600 mb-4">
                            <strong>No. KIP:</strong> {{ application.kip_registration_number }}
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
                                <span v-else>{{ application.nim ? 'Update' : 'Simpan' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>