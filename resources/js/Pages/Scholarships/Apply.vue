<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import SimpleLayout from '@/Layouts/SimpleLayout.vue';

const props = defineProps({
    scholarship: Object,
});

// Initialize documents object based on scholarship requirements
const initializeDocuments = () => {
    const docs = {};
    if (props.scholarship.scholarship_requirements) {
        props.scholarship.scholarship_requirements.forEach(req => {
            docs[`requirement_${req.id}`] = null;
        });
    }
    return docs;
};

const form = useForm({
    scholarship_id: props.scholarship.id,
    motivation_letter: '',
    gpa: '',
    family_income: '',
    documents: initializeDocuments(),
    additional_info: '',
    // KIP specific fields
    kip_registration_number: '',
    kip_nama: '',
    kip_jenjang: '',
    kip_prodi: '',
    kip_whatsapp: '',
});

const handleFileUpload = (field, event) => {
    const file = event.target.files[0];
    if (file) {
        form.documents[field] = file;
    }
};

const getAcceptedFileTypes = (fileTypes) => {
    return fileTypes.split(',').map(type => `.${type.trim()}`).join(',');
};

const submit = () => {
    form.post(route('scholarships.store-application'), {
        forceFormData: true,
    });
};

const formatCurrency = (amount) => {
    if (!amount) return 'Tidak ditentukan';
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};
</script>

<template>

    <Head :title="`Daftar Beasiswa: ${scholarship.name}`" />

    <SimpleLayout>
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center space-x-4 mb-4">
                    <Link :href="route('scholarships.show', scholarship.id)" class="text-green-100 hover:text-white">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </Link>
                </div>
                <h1 class="text-3xl font-bold">Daftar Beasiswa</h1>
                <p class="text-green-100 mt-2">{{ scholarship.name }}</p>
            </div>
        </div>

        <div class="py-12 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-6">Formulir Pendaftaran</h2>

                            <form @submit.prevent="submit" class="space-y-6">
                                <!-- Motivation Letter (only for non-KIP scholarships) -->
                                <div v-if="!scholarship.is_kip">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Surat Motivasi <span class="text-red-500">*</span>
                                    </label>
                                    <textarea v-model="form.motivation_letter" rows="6"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                                        placeholder="Jelaskan mengapa Anda layak mendapat beasiswa ini..."
                                        required></textarea>
                                    <div v-if="form.errors.motivation_letter" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.motivation_letter }}
                                    </div>
                                </div>

                                <!-- KIP Specific Fields -->
                                <div v-if="scholarship.is_kip"
                                    class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6">
                                    <div class="flex items-center mb-4">
                                        <i class="fas fa-graduation-cap text-blue-600 text-xl mr-3"></i>
                                        <h3 class="text-lg font-semibold text-blue-900">Data KIP Kuliah</h3>
                                    </div>
                                    <p class="text-sm text-blue-700 mb-4">
                                        Pastikan Anda sudah mendaftar di <a
                                            href="https://kip-kuliah.kemdiktisaintek.go.id/" target="_blank"
                                            class="underline font-medium">https://kip-kuliah.kemdiktisaintek.go.id/</a>
                                    </p>

                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Nomor Pendaftaran KIP Kuliah <span class="text-red-500">*</span>
                                            </label>
                                            <input v-model="form.kip_registration_number" type="text"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Contoh: 1125.203.51611.1706.778" required>
                                            <div v-if="form.errors.kip_registration_number"
                                                class="text-red-600 text-sm mt-1">
                                                {{ form.errors.kip_registration_number }}
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Nama Lengkap <span class="text-red-500">*</span>
                                            </label>
                                            <input v-model="form.kip_nama" type="text"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="Nama sesuai KTP" required>
                                            <div v-if="form.errors.kip_nama" class="text-red-600 text-sm mt-1">
                                                {{ form.errors.kip_nama }}
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Jenjang <span class="text-red-500">*</span>
                                                </label>
                                                <select v-model="form.kip_jenjang"
                                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                    required>
                                                    <option value="">Pilih Jenjang</option>
                                                    <option value="D3">D3</option>
                                                    <option value="D4">D4</option>
                                                    <option value="S1">S1</option>
                                                </select>
                                                <div v-if="form.errors.kip_jenjang" class="text-red-600 text-sm mt-1">
                                                    {{ form.errors.kip_jenjang }}
                                                </div>
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Program Studi <span class="text-red-500">*</span>
                                                </label>
                                                <input v-model="form.kip_prodi" type="text"
                                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                    placeholder="Contoh: Teknik Informatika" required>
                                                <div v-if="form.errors.kip_prodi" class="text-red-600 text-sm mt-1">
                                                    {{ form.errors.kip_prodi }}
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Nomor WhatsApp Aktif <span class="text-red-500">*</span>
                                            </label>
                                            <input v-model="form.kip_whatsapp" type="text"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                placeholder="08123456789" required>
                                            <div v-if="form.errors.kip_whatsapp" class="text-red-600 text-sm mt-1">
                                                {{ form.errors.kip_whatsapp }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Academic Info (only for non-KIP scholarships) -->
                                <div v-if="!scholarship.is_kip" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Nilai Rata-rata Rapor <span class="text-red-500">*</span>
                                        </label>
                                        <input v-model="form.gpa" type="number" step="0.01" min="0" max="100"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                                            placeholder="85.50" required>
                                        <p class="text-xs text-gray-500 mt-1">Nilai rata-rata rapor (skala 0-100)</p>
                                        <div v-if="form.errors.gpa" class="text-red-600 text-sm mt-1">
                                            {{ form.errors.gpa }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Penghasilan Keluarga/Bulan <span class="text-red-500">*</span>
                                        </label>
                                        <input v-model="form.family_income" type="number" min="0"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                                            placeholder="2000000" required>
                                        <div v-if="form.errors.family_income" class="text-red-600 text-sm mt-1">
                                            {{ form.errors.family_income }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Document Uploads -->
                                <div
                                    v-if="scholarship.scholarship_requirements && scholarship.scholarship_requirements.length > 0">
                                    <h3 class="text-lg font-medium text-gray-900 mb-4">Dokumen Pendukung</h3>
                                    <div class="space-y-4">
                                        <div v-for="requirement in scholarship.scholarship_requirements"
                                            :key="requirement.id">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                {{ requirement.name }}
                                                <span v-if="requirement.is_required" class="text-red-500">*</span>
                                            </label>
                                            <p v-if="requirement.description" class="text-sm text-gray-600 mb-2">
                                                {{ requirement.description }}
                                            </p>
                                            <input type="file"
                                                @change="handleFileUpload(`requirement_${requirement.id}`, $event)"
                                                :accept="getAcceptedFileTypes(requirement.file_types)"
                                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100"
                                                :required="requirement.is_required">
                                            <div class="text-xs text-gray-500 mt-1">
                                                Format: {{ requirement.file_types.toUpperCase() }} (Max: {{
                                                Math.round(requirement.max_size / 1024) }}MB)
                                            </div>
                                            <div v-if="form.errors[`documents.requirement_${requirement.id}`]"
                                                class="text-red-600 text-sm mt-1">
                                                {{ form.errors[`documents.requirement_${requirement.id}`] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fallback if no requirements configured -->
                                <div v-else>
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                                        <div class="flex">
                                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-2 mt-1"></i>
                                            <div class="text-sm text-yellow-800">
                                                <div class="font-medium mb-1">Dokumen Persyaratan Belum Dikonfigurasi
                                                </div>
                                                <p>Admin belum mengatur dokumen persyaratan untuk beasiswa ini. Silakan
                                                    hubungi admin untuk informasi lebih lanjut.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Additional Info -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Informasi Tambahan
                                    </label>
                                    <textarea v-model="form.additional_info" rows="4"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                                        placeholder="Informasi tambahan yang ingin Anda sampaikan..."></textarea>
                                    <div v-if="form.errors.additional_info" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.additional_info }}
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="flex justify-end space-x-3 pt-6">
                                    <Link :href="route('scholarships.show', scholarship.id)"
                                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-6 rounded">
                                    Batal
                                    </Link>
                                    <button type="submit" :disabled="form.processing"
                                        class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-6 rounded disabled:opacity-50">
                                        <span v-if="form.processing">Mengirim...</span>
                                        <span v-else>Kirim Aplikasi</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div>
                        <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Beasiswa</h3>

                            <div class="space-y-4">
                                <div>
                                    <div class="text-sm font-medium text-gray-700">Nama Beasiswa</div>
                                    <div class="text-gray-900">{{ scholarship.name }}</div>
                                </div>

                                <div>
                                    <div class="text-sm font-medium text-gray-700">Jumlah</div>
                                    <div class="text-green-600 font-semibold">{{ formatCurrency(scholarship.amount) }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-sm font-medium text-gray-700">Sponsor</div>
                                    <div class="text-gray-900">{{ scholarship.sponsor || 'POLSA' }}</div>
                                </div>

                                <div>
                                    <div class="text-sm font-medium text-gray-700">Kuota Tersisa</div>
                                    <div class="text-gray-900">{{ scholarship.quota -
                                        scholarship.approved_applications_count }} dari {{ scholarship.quota }}</div>
                                </div>
                            </div>

                            <div v-if="scholarship.is_kip" class="mt-6 p-4 bg-blue-50 rounded-lg">
                                <div class="flex">
                                    <i class="fas fa-info-circle text-blue-400 mr-2 mt-1"></i>
                                    <div class="text-sm text-blue-800">
                                        <div class="font-medium mb-1">Info KIP Kuliah:</div>
                                        <ul class="space-y-1 text-xs">
                                            <li>• Surat pernyataan akan otomatis didownload setelah submit</li>
                                            <li>• Pastikan data KIP sudah benar</li>
                                            <li>• Anda bisa download ulang surat kapan saja</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div v-else class="mt-6 p-4 bg-yellow-50 rounded-lg">
                                <div class="flex">
                                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-2 mt-1"></i>
                                    <div class="text-sm text-yellow-800">
                                        <div class="font-medium mb-1">Perhatian:</div>
                                        <ul class="space-y-1 text-xs">
                                            <li>• Pastikan semua dokumen sudah benar</li>
                                            <li>• Aplikasi tidak dapat diubah setelah dikirim</li>
                                            <li>• Proses seleksi membutuhkan waktu 1-2 minggu</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </SimpleLayout>
</template>