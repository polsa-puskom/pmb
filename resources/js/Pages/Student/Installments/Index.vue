<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import Modal from "@/Components/Modal.vue";
import InputLabel from "@/Components/InputLabel.vue";
import InputError from "@/Components/InputError.vue";

const props = defineProps({
    registrationFee: Object,
    installments: Array,
    installmentSummary: Object,
    canReceiveNim: Boolean,
    bank_info: Object
});

const showUploadModal = ref(false);
const selectedInstallment = ref(null);

const uploadForm = useForm({
    payment_proof: null
});

const openUploadModal = (installment) => {
    selectedInstallment.value = installment;
    showUploadModal.value = true;
    uploadForm.reset();
};

const closeUploadModal = () => {
    showUploadModal.value = false;
    selectedInstallment.value = null;
    uploadForm.reset();
};

const uploadPaymentProof = () => {
    uploadForm.post(route('student.installments.upload-proof', selectedInstallment.value.id), {
        onSuccess: () => {
            closeUploadModal();
        }
    });
};

const getStatusBadge = (status) => {
    const badges = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'paid': 'bg-green-100 text-green-800',
        'overdue': 'bg-red-100 text-red-800'
    };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const getStatusText = (installment) => {
    if (installment.status === 'pending') {
        // Jika bukti sudah diupload namun belum disetujui admin,
        // tampilkan "Menunggu Verifikasi" agar tidak membingungkan.
        return installment.payment_proof ? 'Menunggu Verifikasi' : 'Menunggu Pembayaran';
    }
    if (installment.status === 'paid') return 'Lunas';
    if (installment.status === 'overdue') return 'Terlambat';
    return installment.status;
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text).then(() => {
        alert('Nomor rekening berhasil disalin!');
    }).catch(() => {
        alert('Gagal menyalin nomor rekening');
    });
};
</script>

<template>
    <Head title="Pembayaran Cicilan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Pembayaran Cicilan Registrasi
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Registration Fee Info -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Informasi Biaya Registrasi
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Program Studi</p>
                                <p class="font-semibold">{{ registrationFee.program_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Total Biaya</p>
                                <p class="font-semibold text-blue-600">{{ formatCurrency(registrationFee.total_fee) }}</p>
                            </div>
                            <div v-if="registrationFee.down_payment">
                                <p class="text-sm text-gray-600">Uang Muka</p>
                                <p class="font-semibold">{{ formatCurrency(registrationFee.down_payment) }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Jumlah Cicilan</p>
                                <p class="font-semibold">{{ registrationFee.max_installments }}x</p>
                            </div>
                        </div>
                        
                        <!-- Bank Information -->
                        <div v-if="bank_info?.bank_name" class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h4 class="font-semibold text-blue-800 mb-3">
                                <i class="fas fa-university mr-2"></i>
                                Informasi Rekening Pembayaran
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm text-blue-600">Bank:</p>
                                    <p class="font-semibold text-blue-800">{{ bank_info.bank_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-blue-600">Nomor Rekening:</p>
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-blue-800">{{ bank_info.account_number }}</p>
                                        <button @click="copyToClipboard(bank_info.account_number)"
                                                class="text-blue-600 hover:text-blue-800 text-sm"
                                                title="Salin nomor rekening">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-blue-600">Atas Nama:</p>
                                    <p class="font-semibold text-blue-800">{{ bank_info.account_name }}</p>
                                </div>
                            </div>
                            <div class="mt-3 p-3 bg-blue-100 rounded">
                                <p class="text-sm text-blue-700">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Lakukan pembayaran sesuai nominal cicilan ke rekening di atas, kemudian upload bukti pembayaran.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Ringkasan Pembayaran
                        </h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-blue-600">{{ installmentSummary.paid_installments }}</p>
                                <p class="text-sm text-gray-600">Cicilan Lunas</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-yellow-600">{{ installmentSummary.pending_installments }}</p>
                                <p class="text-sm text-gray-600">Menunggu Bayar</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-red-600">{{ installmentSummary.overdue_installments }}</p>
                                <p class="text-sm text-gray-600">Terlambat</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold" :class="canReceiveNim ? 'text-green-600' : 'text-red-600'">
                                    {{ canReceiveNim ? 'YA' : 'TIDAK' }}
                                </p>
                                <p class="text-sm text-gray-600">Bisa Terima NIM</p>
                            </div>
                        </div>
                        
                        <div v-if="!canReceiveNim" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-800 text-sm">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Anda belum bisa menerima NIM karena masih ada cicilan yang belum lunas atau terlambat.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Installments List -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Daftar Cicilan
                        </h3>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Cicilan
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jumlah
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jatuh Tempo
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="installment in installments" :key="installment.id">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ installment.installment_number === 0 ? 'Uang Muka' : `Cicilan ${installment.installment_number}` }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ formatCurrency(installment.amount) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ formatDate(installment.due_date) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" 
                                                  :class="getStatusBadge(installment.status)">
                                                {{ getStatusText(installment) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <PrimaryButton 
                                                v-if="installment.status === 'pending' || installment.status === 'overdue'"
                                                @click="openUploadModal(installment)"
                                                class="mr-2">
                                                Upload Bukti
                                            </PrimaryButton>
                                            <span v-else-if="installment.status === 'paid'" class="text-green-600">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Lunas
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Payment Proof Modal -->
        <Modal :show="showUploadModal" @close="closeUploadModal">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Upload Bukti Pembayaran
                </h3>
                
                <div v-if="selectedInstallment" class="mb-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600">
                        {{ selectedInstallment.installment_number === 0 ? 'Uang Muka' : `Cicilan ${selectedInstallment.installment_number}` }}
                    </p>
                    <p class="font-semibold">{{ formatCurrency(selectedInstallment.amount) }}</p>
                    <p class="text-sm text-gray-600">
                        Jatuh Tempo: {{ formatDate(selectedInstallment.due_date) }}
                    </p>
                </div>

                <div class="mb-4">
                    <InputLabel for="payment_proof" value="Bukti Pembayaran" />
                    <input
                        id="payment_proof"
                        type="file"
                        accept="image/*"
                        @input="uploadForm.payment_proof = $event.target.files[0]"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    />
                    <InputError :message="uploadForm.errors.payment_proof" class="mt-2" />
                    <p class="text-xs text-gray-500 mt-1">
                        Format: JPG, PNG. Maksimal 2MB.
                    </p>
                </div>

                <div class="flex justify-end space-x-3">
                    <SecondaryButton @click="closeUploadModal">
                        Batal
                    </SecondaryButton>
                    <PrimaryButton 
                        @click="uploadPaymentProof"
                        :disabled="uploadForm.processing || !uploadForm.payment_proof">
                        Upload
                    </PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
