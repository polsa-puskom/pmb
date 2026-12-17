<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    webSettings: Object,
    files: Object,
});

const uploadingFile = ref(null);
const showUploadModal = ref(false);
const currentFileType = ref('');

const brosurForm = useForm({
    file: null,
});

const rincianBiayaForm = useForm({
    file: null,
});

const deleteForm = useForm({
    type: '',
});

const openUploadModal = (type) => {
    currentFileType.value = type;
    showUploadModal.value = true;
};

const closeUploadModal = () => {
    showUploadModal.value = false;
    currentFileType.value = '';
    brosurForm.reset();
    rincianBiayaForm.reset();
};

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (currentFileType.value === 'brosur') {
        brosurForm.file = file;
    } else if (currentFileType.value === 'rincian_biaya') {
        rincianBiayaForm.file = file;
    }
};

const submitUpload = () => {
    if (currentFileType.value === 'brosur') {
        brosurForm.post(route('admin.file-manager.upload-brosur'), {
            onSuccess: () => {
                closeUploadModal();
            }
        });
    } else if (currentFileType.value === 'rincian_biaya') {
        rincianBiayaForm.post(route('admin.file-manager.upload-rincian-biaya'), {
            onSuccess: () => {
                closeUploadModal();
            }
        });
    }
};

const deleteFile = (type) => {
    if (confirm(`Yakin ingin menghapus file ${props.files[type].name}?`)) {
        deleteForm.type = type;
        deleteForm.delete(route('admin.file-manager.delete-file'));
    }
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const getFileIcon = (type) => {
    return 'fa-file-pdf';
};
</script>

<template>
    <Head title="Kelola File & Dokumen" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Dokumen Website
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Kelola dokumen PDF yang ditampilkan di website (brosur, rincian biaya, dll)
                    </p>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Info Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fa-solid fa-file-pdf text-2xl text-blue-600 mr-3"></i>
                                    <div>
                                        <div class="text-lg font-semibold text-blue-800">PDF Only</div>
                                        <div class="text-sm text-blue-600">Format file yang didukung</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fa-solid fa-cloud-upload text-2xl text-green-600 mr-3"></i>
                                    <div>
                                        <div class="text-lg font-semibold text-green-800">Max 10MB</div>
                                        <div class="text-sm text-green-600">Ukuran maksimal file</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fa-solid fa-shield-alt text-2xl text-purple-600 mr-3"></i>
                                    <div>
                                        <div class="text-lg font-semibold text-purple-800">Auto Replace</div>
                                        <div class="text-sm text-purple-600">File lama otomatis terganti</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Files Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div v-for="(file, key) in files" :key="key" 
                                 class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center">
                                        <i :class="['fa-solid', getFileIcon(key), 'text-3xl text-red-500 mr-4']"></i>
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900">{{ file.name }}</h3>
                                            <p class="text-sm text-gray-600">{{ file.description }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Current File Status -->
                                <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                                    <div v-if="file.current_file" class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <i class="fa-solid fa-check-circle text-green-500 mr-2"></i>
                                            <span class="text-sm text-gray-700">File tersedia</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a :href="file.current_file" 
                                               target="_blank"
                                               class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fa-solid fa-eye mr-1"></i>
                                                Preview
                                            </a>
                                            <a :href="route('admin.file-manager.download', key)"
                                               class="text-green-600 hover:text-green-800 text-sm">
                                                <i class="fa-solid fa-download mr-1"></i>
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                    <div v-else class="flex items-center">
                                        <i class="fa-solid fa-exclamation-triangle text-yellow-500 mr-2"></i>
                                        <span class="text-sm text-gray-700">Belum ada file</span>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex space-x-3">
                                    <button @click="openUploadModal(key)"
                                            class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                        <i class="fa-solid fa-upload mr-2"></i>
                                        {{ file.current_file ? 'Ganti File' : 'Upload File' }}
                                    </button>
                                    <button v-if="file.current_file"
                                            @click="deleteFile(key)"
                                            class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Modal -->
        <div v-if="showUploadModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Upload {{ files[currentFileType]?.name }}
                    </h3>
                    
                    <form @submit.prevent="submitUpload" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pilih File PDF
                            </label>
                            <input type="file" 
                                   @change="handleFileUpload"
                                   accept=".pdf"
                                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                   required>
                            <p class="text-xs text-gray-500 mt-1">
                                Format: PDF, Maksimal: 10MB
                            </p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button type="button" 
                                    @click="closeUploadModal"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded">
                                Batal
                            </button>
                            <button type="submit" 
                                    :disabled="brosurForm.processing || rincianBiayaForm.processing"
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded disabled:opacity-50">
                                <span v-if="brosurForm.processing || rincianBiayaForm.processing">Uploading...</span>
                                <span v-else>Upload</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>