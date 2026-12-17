<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    applications: Object,
});

const statusForm = useForm({
    status: '',
    admin_notes: '',
});

const selectedApplication = ref(null);
const showModal = ref(false);
const showDetailModal = ref(false);

const updateStatus = (application) => {
    selectedApplication.value = application;
    statusForm.status = application.status;
    statusForm.admin_notes = application.admin_notes || '';
    showModal.value = true;
};

const viewDetail = (application) => {
    selectedApplication.value = application;
    showDetailModal.value = true;
    
    // Debug: Log application data to see documents structure
    console.log('Application data:', application);
    console.log('Documents:', application.documents);
    console.log('Documents keys:', Object.keys(application.documents || {}));
};

const deleteApplication = (application) => {
    if (confirm(`Apakah Anda yakin ingin menghapus aplikasi beasiswa dari ${application.user.name}?`)) {
        router.delete(route('admin.scholarship-applications.delete', application.id), {
            onSuccess: () => {
                // Success message will be shown by the redirect
            }
        });
    }
};

const submitStatusUpdate = () => {
    statusForm.patch(route('admin.scholarship-applications.update-status', selectedApplication.value.id), {
        onSuccess: () => {
            showModal.value = false;
            statusForm.reset();
        }
    });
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

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID');
};

const downloadDocument = (application, documentType) => {
    window.open(route('admin.scholarship-documents.download', {
        application: application.id,
        document: documentType
    }), '_blank');
};

const previewDocument = (application, documentType) => {
    window.open(route('admin.scholarship-documents.preview', {
        application: application.id,
        document: documentType
    }), '_blank');
};

const isImageFile = (filePath) => {
    if (!filePath) return false;
    const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.bmp', '.webp'];
    const extension = filePath.toLowerCase().substring(filePath.lastIndexOf('.'));
    return imageExtensions.includes(extension);
};

const getFileIcon = (filePath) => {
    if (isImageFile(filePath)) {
        return 'fas fa-image text-green-500';
    }
    return 'fas fa-file-pdf text-red-500';
};

const getDocumentName = (docKey, scholarship) => {
    // If it's a requirement_X format, find the requirement name
    if (docKey.startsWith('requirement_')) {
        const requirementId = docKey.replace('requirement_', '');
        const requirement = scholarship?.scholarship_requirements?.find(req => req.id == requirementId);
        return requirement ? requirement.name : docKey;
    }

    // Legacy field names
    const nameMap = {
        'transcript': 'Transkrip Nilai',
        'family_card': 'Kartu Keluarga',
        'income_certificate': 'Surat Keterangan Penghasilan',
        'achievement_certificate': 'Sertifikat Prestasi'
    };

    return nameMap[docKey] || docKey;
};
</script>

<template>

    <Head title="Aplikasi Beasiswa" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Aplikasi Beasiswa
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Pemohon
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Beasiswa
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Nilai Rata-rata
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="application in applications.data" :key="application.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ application.user.name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ application.user.email }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ application.scholarship.name }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ application.gpa }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="getStatusBadge(application.status)"
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                                {{ application.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <button @click="viewDetail(application)"
                                                    class="text-blue-600 hover:text-blue-900">
                                                    Lihat Detail
                                                </button>
                                                <button @click="updateStatus(application)"
                                                    class="text-green-600 hover:text-green-900">
                                                    Update Status
                                                </button>
                                                <button @click="deleteApplication(application)"
                                                    class="text-red-600 hover:text-red-900">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4" v-if="applications.links">
                            <nav class="flex justify-center">
                                <div class="flex space-x-2">
                                    <template v-for="link in applications.links" :key="link.label">
                                        <Link v-if="link.url" :href="link.url"
                                            v-html="link.label" :class="[
                                                'px-3 py-2 text-sm rounded border',
                                                link.active
                                                    ? 'bg-blue-500 text-white'
                                                    : 'bg-white text-gray-700 hover:bg-gray-50'
                                            ]">
                                        </Link>
                                        <span v-else v-html="link.label" :class="[
                                            'px-3 py-2 text-sm rounded border',
                                            'bg-gray-100 text-gray-400 cursor-not-allowed'
                                        ]">
                                        </span>
                                    </template>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail Aplikasi -->
        <div v-if="showDetailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-10 mx-auto p-5 border w-4/5 max-w-4xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">
                            Detail Aplikasi Beasiswa
                        </h3>
                        <button @click="showDetailModal = false" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <div v-if="selectedApplication" class="space-y-6">
                        <!-- Informasi Pemohon -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Informasi Pemohon</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <span class="font-medium text-gray-700">Nama:</span>
                                    <span class="ml-2">{{ selectedApplication.user.name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Email:</span>
                                    <span class="ml-2">{{ selectedApplication.user.email }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Nilai Rata-rata:</span>
                                    <span class="ml-2">{{ selectedApplication.gpa }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Penghasilan Keluarga:</span>
                                    <span class="ml-2">{{ formatCurrency(selectedApplication.family_income) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Beasiswa -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Informasi Beasiswa</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <span class="font-medium text-gray-700">Nama Beasiswa:</span>
                                    <span class="ml-2">{{ selectedApplication.scholarship.name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Jumlah:</span>
                                    <span class="ml-2">{{ formatCurrency(selectedApplication.scholarship.amount)
                                        }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Tanggal Apply:</span>
                                    <span class="ml-2">{{ formatDate(selectedApplication.applied_at) }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Status:</span>
                                    <span :class="getStatusBadge(selectedApplication.status)"
                                        class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                        {{ selectedApplication.status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Surat Motivasi -->
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Surat Motivasi</h4>
                            <p class="text-gray-700 whitespace-pre-line">{{ selectedApplication.motivation_letter }}</p>
                        </div>

                        <!-- Dokumen -->
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Dokumen Pendukung</h4>

                            <!-- Empty State -->
                            <div v-if="!selectedApplication.documents || Object.keys(selectedApplication.documents).length === 0"
                                class="text-center py-8 text-gray-500">
                                <i class="fas fa-folder-open text-4xl mb-3"></i>
                                <p>Tidak ada dokumen yang diupload</p>
                            </div>

                            <div v-else class="grid grid-cols-2 gap-4">
                                <!-- Dynamic Documents based on requirements -->
                                <div v-for="(docUrl, docKey) in selectedApplication.documents" :key="docKey">
                                    <div class="flex items-center justify-between p-3 bg-white rounded border">
                                        <div class="flex items-center">
                                            <i :class="getFileIcon(docUrl)" class="mr-2"></i>
                                            <span class="text-sm font-medium">{{ getDocumentName(docKey,
                                                selectedApplication.scholarship) }}</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button v-if="isImageFile(docUrl)"
                                                @click="previewDocument(selectedApplication, docKey)"
                                                class="text-green-600 hover:text-green-800 text-sm">
                                                <i class="fas fa-eye mr-1"></i>Preview
                                            </button>
                                            <a :href="docUrl" target="_blank" download
                                                class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-download mr-1"></i>Download
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Legacy hardcoded documents (for backward compatibility) -->
                                <div
                                    v-if="selectedApplication.documents.transcript && !selectedApplication.documents.transcript.startsWith('requirement_')">
                                    <div class="flex items-center justify-between p-3 bg-white rounded border">
                                        <div class="flex items-center">
                                            <i :class="getFileIcon(selectedApplication.documents.transcript)"
                                                class="mr-2"></i>
                                            <span class="text-sm font-medium">Transkrip Nilai</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button v-if="isImageFile(selectedApplication.documents.transcript)"
                                                @click="previewDocument(selectedApplication, 'transcript')"
                                                class="text-green-600 hover:text-green-800 text-sm">
                                                <i class="fas fa-eye mr-1"></i>Preview
                                            </button>
                                            <button @click="downloadDocument(selectedApplication, 'transcript')"
                                                class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-download mr-1"></i>Download
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Kartu Keluarga -->
                                <div v-if="selectedApplication.documents.family_card">
                                    <div class="flex items-center justify-between p-3 bg-white rounded border">
                                        <div class="flex items-center">
                                            <i :class="getFileIcon(selectedApplication.documents.family_card)"
                                                class="mr-2"></i>
                                            <span class="text-sm font-medium">Kartu Keluarga</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button v-if="isImageFile(selectedApplication.documents.family_card)"
                                                @click="previewDocument(selectedApplication, 'family_card')"
                                                class="text-green-600 hover:text-green-800 text-sm">
                                                <i class="fas fa-eye mr-1"></i>Preview
                                            </button>
                                            <button @click="downloadDocument(selectedApplication, 'family_card')"
                                                class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-download mr-1"></i>Download
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Surat Keterangan Penghasilan -->
                                <div v-if="selectedApplication.documents.income_certificate">
                                    <div class="flex items-center justify-between p-3 bg-white rounded border">
                                        <div class="flex items-center">
                                            <i :class="getFileIcon(selectedApplication.documents.income_certificate)"
                                                class="mr-2"></i>
                                            <span class="text-sm font-medium">Surat Keterangan Penghasilan</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button v-if="isImageFile(selectedApplication.documents.income_certificate)"
                                                @click="previewDocument(selectedApplication, 'income_certificate')"
                                                class="text-green-600 hover:text-green-800 text-sm">
                                                <i class="fas fa-eye mr-1"></i>Preview
                                            </button>
                                            <button @click="downloadDocument(selectedApplication, 'income_certificate')"
                                                class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-download mr-1"></i>Download
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sertifikat Prestasi -->
                                <div v-if="selectedApplication.documents.achievement_certificate">
                                    <div class="flex items-center justify-between p-3 bg-white rounded border">
                                        <div class="flex items-center">
                                            <i :class="getFileIcon(selectedApplication.documents.achievement_certificate)"
                                                class="mr-2"></i>
                                            <span class="text-sm font-medium">Sertifikat Prestasi</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button
                                                v-if="isImageFile(selectedApplication.documents.achievement_certificate)"
                                                @click="previewDocument(selectedApplication, 'achievement_certificate')"
                                                class="text-green-600 hover:text-green-800 text-sm">
                                                <i class="fas fa-eye mr-1"></i>Preview
                                            </button>
                                            <button
                                                @click="downloadDocument(selectedApplication, 'achievement_certificate')"
                                                class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-download mr-1"></i>Download
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Tambahan -->
                        <div v-if="selectedApplication.additional_info" class="bg-purple-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Informasi Tambahan</h4>
                            <p class="text-gray-700 whitespace-pre-line">{{ selectedApplication.additional_info }}</p>
                        </div>

                        <!-- Catatan Admin -->
                        <div v-if="selectedApplication.admin_notes" class="bg-red-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Catatan Admin</h4>
                            <p class="text-gray-700 whitespace-pre-line">{{ selectedApplication.admin_notes }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Update Status -->
        <div v-if="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Update Status Aplikasi
                    </h3>

                    <form @submit.prevent="submitStatusUpdate" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select v-model="statusForm.status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="pending">Menunggu Review</option>
                                <option value="interview">Interview</option>
                                <option value="approved">Disetujui</option>
                                <option value="rejected">Ditolak</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Catatan Admin</label>
                            <textarea v-model="statusForm.admin_notes" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                placeholder="Tambahkan catatan..."></textarea>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button type="button" @click="showModal = false"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Batal
                            </button>
                            <button type="submit" :disabled="statusForm.processing"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>