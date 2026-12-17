<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import { ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";

const props = defineProps({
    registrationFee: Object,
    hasExistingInstallments: Boolean,
    payment: Object,
    installments: Array,
    isScholarshipStudent: Boolean,
    message: String
});

const selectedPaymentType = ref(null);

const paymentForm = useForm({
    payment_type: null // 'full' or 'installment'
});

const selectPaymentType = (type) => {
    selectedPaymentType.value = type;
    paymentForm.payment_type = type;
};

const proceedWithPayment = () => {
    if (!selectedPaymentType.value) return;

    const url = selectedPaymentType.value === 'full'
        ? route('student.registration-payment.full')
        : route('student.registration-payment.installment');

    router.post(url, {}, {
        preserveScroll: true,
    });
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};

const calculateInstallmentAmount = () => {
    if (!props.registrationFee?.allow_installments) return 0;
    
    const remaining = props.registrationFee.total_fee - (props.registrationFee.down_payment || 0);
    return remaining / props.registrationFee.max_installments;
};

const getStatusBadge = (status) => {
    const badges = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'paid': 'bg-green-100 text-green-800',
        'overdue': 'bg-red-100 text-red-800',
        'cancelled': 'bg-gray-100 text-gray-800'
    };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const getStatusText = (status) => {
    const texts = {
        'pending': 'Menunggu Pembayaran',
        'paid': 'Sudah Dibayar',
        'overdue': 'Terlambat',
        'cancelled': 'Dibatalkan'
    };
    return texts[status] || status;
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};
</script>

<template>
    <Head title="Pilihan Pembayaran Registrasi" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Pilihan Pembayaran Registrasi
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Pesan untuk Mahasiswa Beasiswa -->
                <div v-if="isScholarshipStudent" class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-graduation-cap text-4xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-green-800 mb-2">Mahasiswa Beasiswa</h3>
                    <p class="text-green-700 mb-4">{{ message }}</p>
                    <div class="bg-green-100 rounded-lg p-4">
                        <p class="text-sm text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            Anda tidak perlu melakukan pembayaran registrasi. Silakan tunggu informasi lebih lanjut dari admin untuk proses selanjutnya.
                        </p>
                    </div>
                </div>
                <!-- Status Pembayaran (jika sudah ada) -->
                <div v-if="payment" class="mb-8">
                    <!-- Payment Summary -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        Status Pembayaran Registrasi
                                    </h3>
                                    <p class="text-gray-600">{{ payment.registration_fee.program_name }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
                                          :class="getStatusBadge(payment.status)">
                                        {{ getStatusText(payment.status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div class="text-center p-4 bg-blue-50 rounded-lg">
                                    <p class="text-sm text-gray-600">Total Biaya</p>
                                    <p class="text-xl font-bold text-blue-600">{{ formatCurrency(payment.total_amount) }}</p>
                                </div>
                                <div class="text-center p-4 bg-green-50 rounded-lg">
                                    <p class="text-sm text-gray-600">Sudah Dibayar</p>
                                    <p class="text-xl font-bold text-green-600">{{ formatCurrency(payment.paid_amount) }}</p>
                                </div>
                                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                                    <p class="text-sm text-gray-600">Sisa Pembayaran</p>
                                    <p class="text-xl font-bold text-yellow-600">{{ formatCurrency(payment.remaining_amount) }}</p>
                                </div>
                                <div class="text-center p-4 bg-purple-50 rounded-lg">
                                    <p class="text-sm text-gray-600">Progress</p>
                                    <p class="text-xl font-bold text-purple-600">{{ Math.round(payment.payment_progress) }}%</p>
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mt-6">
                                <div class="flex justify-between text-sm text-gray-600 mb-2">
                                    <span>Progress Pembayaran</span>
                                    <span>{{ Math.round(payment.payment_progress) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-blue-600 h-3 rounded-full transition-all duration-300"
                                         :style="{ width: payment.payment_progress + '%' }"></div>
                                </div>
                            </div>

                            <!-- NIM Status -->
                            <div class="mt-6 p-4 rounded-lg"
                                 :class="payment.nim_issued ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200'">
                                <div class="flex items-center">
                                    <i :class="payment.nim_issued ? 'fas fa-check-circle text-green-500' : 'fas fa-clock text-yellow-500'"
                                       class="mr-3"></i>
                                    <div>
                                        <h4 class="font-semibold"
                                            :class="payment.nim_issued ? 'text-green-800' : 'text-yellow-800'">
                                            Status NIM
                                        </h4>
                                        <p :class="payment.nim_issued ? 'text-green-700' : 'text-yellow-700'">
                                            <span v-if="payment.nim_issued">
                                                NIM Anda: <strong>{{ payment.nim }}</strong>
                                                <br>
                                                <small>Diterbitkan pada {{ formatDate(payment.nim_issued_at) }}</small>
                                            </span>
                                            <span v-else>
                                                NIM akan diterbitkan setelah {{ payment.payment_type === 'full' ? 'pembayaran lunas disetujui' : 'semua cicilan lunas' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div class="mt-6 text-center">
                                <a :href="route('student.installments.index')" 
                                   class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <i class="fas fa-credit-card mr-2"></i>
                                    Kelola Cicilan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Program Info -->
                <div v-if="!payment && !isScholarshipStudent" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Informasi Program
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Program Studi</p>
                                <p class="font-semibold">{{ registrationFee.program_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Total Biaya Registrasi</p>
                                <p class="font-semibold text-blue-600 text-xl">{{ formatCurrency(registrationFee.total_fee) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Options -->
                <div v-if="!payment && !isScholarshipStudent" class="grid grid-cols-1 gap-6 mb-6"
                     :class="registrationFee.allow_installments ? 'md:grid-cols-2' : 'md:grid-cols-1 max-w-2xl mx-auto'">
                    <!-- Full Payment Option -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg cursor-pointer transition-all duration-200"
                         :class="selectedPaymentType === 'full' ? 'ring-2 ring-blue-500 bg-blue-50' : 'hover:shadow-md'"
                         @click="selectPaymentType('full')">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    <i class="fas fa-money-bill-wave text-green-500 mr-2"></i>
                                    Bayar Lunas
                                </h3>
                                <div class="w-4 h-4 rounded-full border-2"
                                     :class="selectedPaymentType === 'full' ? 'bg-blue-500 border-blue-500' : 'border-gray-300'">
                                </div>
                            </div>
                            
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Total Pembayaran:</span>
                                    <span class="font-semibold text-green-600">{{ formatCurrency(registrationFee.total_fee) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Pembayaran:</span>
                                    <span class="font-semibold">1x Bayar</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Status NIM:</span>
                                    <span class="font-semibold text-green-600">Langsung Bisa</span>
                                </div>
                            </div>
                            
                            <div class="mt-4 p-3 bg-green-50 rounded-lg">
                                <p class="text-sm text-green-700">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Bayar sekali, langsung selesai. NIM bisa diterima setelah pembayaran disetujui.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Installment Payment Option -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg cursor-pointer transition-all duration-200"
                         :class="selectedPaymentType === 'installment' ? 'ring-2 ring-blue-500 bg-blue-50' : 'hover:shadow-md'"
                         @click="selectPaymentType('installment')"
                         v-if="registrationFee.allow_installments">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    <i class="fas fa-credit-card text-blue-500 mr-2"></i>
                                    Bayar Cicilan
                                </h3>
                                <div class="w-4 h-4 rounded-full border-2"
                                     :class="selectedPaymentType === 'installment' ? 'bg-blue-500 border-blue-500' : 'border-gray-300'">
                                </div>
                            </div>
                            
                            <div class="space-y-3">
                                <div class="flex justify-between" v-if="registrationFee.down_payment">
                                    <span class="text-gray-600">Uang Muka:</span>
                                    <span class="font-semibold text-blue-600">{{ formatCurrency(registrationFee.down_payment) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Cicilan per Bulan:</span>
                                    <span class="font-semibold text-blue-600">{{ formatCurrency(calculateInstallmentAmount()) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Jumlah Cicilan:</span>
                                    <span class="font-semibold">{{ registrationFee.max_installments }}x</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Status NIM:</span>
                                    <span class="font-semibold text-yellow-600">Setelah Lunas</span>
                                </div>
                            </div>
                            
                            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                                <p class="text-sm text-blue-700">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Bayar bertahap lebih ringan. NIM diberikan setelah semua cicilan lunas.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info when installments not allowed -->
                <div v-if="!payment && !isScholarshipStudent && !registrationFee.allow_installments" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <i class="fas fa-info-circle text-blue-400 mr-3 mt-1"></i>
                        <div>
                            <h4 class="text-blue-800 font-semibold">Informasi Pembayaran</h4>
                            <p class="text-blue-700 text-sm mt-1">
                                Program studi ini hanya menerima pembayaran lunas. Pembayaran cicilan tidak tersedia.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div v-if="!payment && !isScholarshipStudent" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    Pilihan Pembayaran Anda
                                </h3>
                                <p class="text-gray-600 mt-1">
                                    {{ selectedPaymentType === 'full' ? 'Pembayaran Lunas' : 
                                       selectedPaymentType === 'installment' ? 'Pembayaran Cicilan' : 
                                       'Silakan pilih metode pembayaran' }}
                                </p>
                            </div>
                            
                            <div class="flex space-x-3">
                                <SecondaryButton @click="selectedPaymentType = null">
                                    Reset Pilihan
                                </SecondaryButton>
                                <form @submit.prevent="proceedWithPayment">
                                    <PrimaryButton 
                                        type="submit"
                                        :disabled="!selectedPaymentType || paymentForm.processing">
                                        Lanjutkan Pembayaran
                                    </PrimaryButton>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Existing Installments Warning -->
                <div v-if="!payment && hasExistingInstallments" class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex">
                        <i class="fas fa-exclamation-triangle text-yellow-400 mr-3 mt-1"></i>
                        <div>
                            <h4 class="text-yellow-800 font-semibold">Cicilan Sudah Ada</h4>
                            <p class="text-yellow-700 text-sm mt-1">
                                Anda sudah memiliki cicilan yang sedang berjalan. Silakan lanjutkan pembayaran cicilan atau hubungi admin untuk mengubah metode pembayaran.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
