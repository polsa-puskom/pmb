<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import { computed } from 'vue';

const props = defineProps({
    detailedPaymentStatus: Object,
    paymentBreakdown: Object,
    formPayment: Object,
    form: Object
});

const formatCurrency = (amount) => {
    if (!amount) return 'Rp 0';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

// Computed properties untuk status dinamis
const overallStatusText = computed(() => {
    if (!props.detailedPaymentStatus) return 'Pendaftaran Belum Lunas';
    
    const status = props.detailedPaymentStatus.overall_status;
    if (status === 'paid') return 'Semua Pembayaran Lunas';
    if (status === 'partial') return 'Pembayaran Sebagian Lunas';
    return 'Pendaftaran Belum Lunas';
});

const overallStatusColor = computed(() => {
    if (!props.detailedPaymentStatus) return 'from-red-500 to-red-600';
    
    const status = props.detailedPaymentStatus.overall_status;
    if (status === 'paid') return 'from-green-500 to-green-600';
    if (status === 'partial') return 'from-yellow-500 to-yellow-600';
    return 'from-red-500 to-red-600';
});

const progressPercentage = computed(() => {
    return props.detailedPaymentStatus?.progress_percentage || 0;
});

const shouldShowWarning = computed(() => {
    return props.detailedPaymentStatus?.biaya_pendaftaran?.status === 'unpaid';
});

const prodiName = computed(() => {
    return props.form?.prodi?.nama_prodi || 'TEKNIK INFORMATIKA';
});
</script>

<template>
    <Head title="Status Pembayaran" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Status Pembayaran
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Overall Status Card -->
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="bg-gradient-to-r px-6 py-4 text-white" :class="overallStatusColor">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-white">
                                    {{ overallStatusText }}
                                </h3>
                                <p class="text-white text-opacity-80 text-sm">
                                    {{ prodiName }}
                                </p>
                            </div>
                            <div class="text-right">
                                <div class="text-3xl font-bold">{{ Math.round(progressPercentage) }}%</div>
                                <div class="text-xs text-white text-opacity-80">Progress Pembayaran</div>
                            </div>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="mt-4">
                            <div class="w-full bg-white bg-opacity-30 rounded-full h-3">
                                <div class="bg-white h-3 rounded-full transition-all duration-500" :style="{ width: progressPercentage + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Warning Message -->
                <div v-if="shouldShowWarning" class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-red-800">Perhatian!</h4>
                            <p class="text-sm text-red-700">
                                Anda belum melakukan pembayaran biaya pendaftaran.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Rincian Pembayaran -->
                <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-list-alt text-blue-500 mr-2"></i>
                            Rincian Pembayaran
                        </h3>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            
                            <!-- Biaya Pendaftaran -->
                            <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-file-alt text-blue-600"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-blue-900">Biaya Pendaftaran</h4>
                                            <p class="text-sm text-blue-700">{{ detailedPaymentStatus?.biaya_pendaftaran?.description || 'Biaya untuk pendaftaran sebagai calon mahasiswa' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-semibold text-blue-900">
                                            {{ formatCurrency(detailedPaymentStatus?.biaya_pendaftaran?.amount || 30000) }}
                                        </div>
                                        <div class="text-sm font-medium" :class="detailedPaymentStatus?.biaya_pendaftaran?.status === 'paid' ? 'text-green-600' : 'text-red-600'">
                                            {{ detailedPaymentStatus?.biaya_pendaftaran?.status === 'paid' ? 'Sudah Bayar' : 'Belum Bayar' }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Jika sudah bayar, tampilkan info pembayaran -->
                                <div v-if="detailedPaymentStatus?.biaya_pendaftaran?.status === 'paid' && formPayment" class="bg-green-50 p-3 rounded border border-green-200">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                        <span class="font-medium text-green-800">Pembayaran Berhasil</span>
                                    </div>
                                    <div class="text-sm text-green-700 space-y-1">
                                        <div>Bank: {{ formPayment.bank }}</div>
                                        <div>Atas Nama: {{ formPayment.account_name }}</div>
                                        <div>Tanggal: {{ formatDate(formPayment.date) }}</div>
                                    </div>
                                </div>
                                
                                <!-- Jika belum bayar, tampilkan tombol bayar -->
                                <div v-else-if="detailedPaymentStatus?.biaya_pendaftaran?.status === 'unpaid'" class="text-center">
                                    <Link :href="route('form.payment')" 
                                          class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150 ease-in-out">
                                        <i class="fas fa-credit-card mr-2"></i>
                                        BAYAR SEKARANG
                                    </Link>
                                </div>
                            </div>

                            <!-- Biaya Registrasi -->
                            <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-graduation-cap text-green-600"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-green-900">Biaya Registrasi</h4>
                                            <p class="text-sm text-green-700">{{ detailedPaymentStatus?.biaya_registrasi?.description || 'Biaya untuk registrasi sebagai mahasiswa' }}</p>
                                            <div v-if="detailedPaymentStatus?.biaya_registrasi?.payment_type" class="text-xs text-green-600 mt-1">
                                                {{ detailedPaymentStatus.biaya_registrasi.payment_type === 'full' ? 'Pembayaran Lunas' : 'Pembayaran Cicilan' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-semibold text-green-900">
                                            <span v-if="detailedPaymentStatus?.biaya_registrasi?.amount > 0">
                                                {{ formatCurrency(detailedPaymentStatus.biaya_registrasi.amount) }}
                                            </span>
                                            <span v-else class="text-gray-500">Belum Diatur</span>
                                        </div>
                                        <div class="text-sm font-medium" :class="{
                                            'text-green-600': detailedPaymentStatus?.biaya_registrasi?.status === 'paid',
                                            'text-yellow-600': detailedPaymentStatus?.biaya_registrasi?.status === 'partial',
                                            'text-gray-500': !detailedPaymentStatus?.biaya_registrasi?.required
                                        }">
                                            <span v-if="detailedPaymentStatus?.biaya_registrasi?.status === 'paid'">Sudah Bayar</span>
                                            <span v-else-if="detailedPaymentStatus?.biaya_registrasi?.status === 'partial'">Sebagian Lunas</span>
                                            <span v-else-if="detailedPaymentStatus?.biaya_registrasi?.status === 'not_setup'">Belum Diatur</span>
                                            <span v-else>Tidak Diperlukan</span>
                                        </div>
                                        
                                        <!-- Show remaining amount if partial -->
                                        <div v-if="detailedPaymentStatus?.biaya_registrasi?.status === 'partial'" 
                                             class="text-xs text-red-600 mt-1">
                                            Sisa: {{ formatCurrency(detailedPaymentStatus.biaya_registrasi.remaining_amount) }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status berdasarkan kondisi -->
                                <div v-if="!detailedPaymentStatus?.biaya_registrasi?.required" class="text-center text-gray-600">
                                    <i class="fas fa-clock text-gray-400 text-2xl mb-2"></i>
                                    <div class="text-sm">Akan muncul setelah Anda dinyatakan lulus seleksi</div>
                                </div>
                                
                                <div v-else-if="detailedPaymentStatus.biaya_registrasi.status === 'not_setup'" class="text-center">
                                    <Link :href="route('student.registration-payment.index')" 
                                          class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition duration-150 ease-in-out">
                                        <i class="fas fa-cog mr-2"></i>
                                        ATUR PEMBAYARAN
                                    </Link>
                                </div>
                                
                                <div v-else-if="detailedPaymentStatus.biaya_registrasi.status === 'paid'" class="bg-green-100 p-3 rounded border border-green-300">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                        <div>
                                            <div class="font-medium text-green-800">Pembayaran Lunas</div>
                                            <div class="text-sm text-green-700">
                                                <span v-if="paymentBreakdown?.nim_issued">
                                                    NIM Anda: <strong>{{ paymentBreakdown.nim }}</strong>
                                                </span>
                                                <span v-else>
                                                    Menunggu penerbitan NIM
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div v-else-if="detailedPaymentStatus.biaya_registrasi.status === 'partial'" class="space-y-2">
                                    <div class="bg-yellow-100 p-3 rounded border border-yellow-300">
                                        <div class="text-sm text-yellow-800">
                                            <div>Sudah Dibayar: {{ formatCurrency(detailedPaymentStatus.biaya_registrasi.paid_amount) }}</div>
                                            <div>Sisa Pembayaran: {{ formatCurrency(detailedPaymentStatus.biaya_registrasi.remaining_amount) }}</div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <Link :href="route('student.installments.index')" 
                                              class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition duration-150 ease-in-out">
                                            <i class="fas fa-credit-card mr-2"></i>
                                            BAYAR CICILAN
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Cicilan (jika ada) -->
                <div v-if="paymentBreakdown && paymentBreakdown.has_payment_plan && paymentBreakdown.remaining_amount > 0" 
                     class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-list-alt text-blue-500 mr-2"></i>
                            Rincian Cicilan yang Belum Lunas
                        </h3>
                    </div>
                    
                    <!-- Summary Stats -->
                    <div class="p-6 border-b border-gray-200">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="text-center p-3 bg-blue-50 rounded-lg">
                                <div class="text-lg font-bold text-blue-600">
                                    {{ paymentBreakdown.installments_summary.total }}
                                </div>
                                <div class="text-xs text-gray-600">Total Cicilan</div>
                            </div>
                            <div class="text-center p-3 bg-green-50 rounded-lg">
                                <div class="text-lg font-bold text-green-600">
                                    {{ paymentBreakdown.installments_summary.paid }}
                                </div>
                                <div class="text-xs text-gray-600">Sudah Bayar</div>
                            </div>
                            <div class="text-center p-3 bg-yellow-50 rounded-lg">
                                <div class="text-lg font-bold text-yellow-600">
                                    {{ paymentBreakdown.installments_summary.pending }}
                                </div>
                                <div class="text-xs text-gray-600">Belum Bayar</div>
                            </div>
                            <div class="text-center p-3 bg-red-50 rounded-lg">
                                <div class="text-lg font-bold text-red-600">
                                    {{ paymentBreakdown.installments_summary.overdue }}
                                </div>
                                <div class="text-xs text-gray-600">Terlambat</div>
                            </div>
                        </div>
                    </div>

                    <!-- Cicilan Belum Bayar -->
                    <div v-if="paymentBreakdown.pending_details && paymentBreakdown.pending_details.length > 0" 
                         class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-clock text-yellow-500 mr-2"></i>
                            Cicilan Belum Bayar
                        </h4>
                        <div class="space-y-3">
                            <div v-for="installment in paymentBreakdown.pending_details" :key="installment.id" 
                                 class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-sm font-bold text-yellow-700">
                                            {{ installment.installment_number }}
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="font-medium text-gray-900">
                                            {{ installment.installment_number === 0 ? 'Uang Muka Registrasi' : `Cicilan Registrasi ke-${installment.installment_number}` }}
                                        </h5>
                                        <p class="text-sm text-gray-600">
                                            Jatuh tempo: {{ formatDate(installment.due_date) }}
                                        </p>
                                        <div v-if="installment.payment_proof" class="text-xs text-blue-600 mt-1">
                                            <i class="fas fa-file-image mr-1"></i>
                                            Bukti pembayaran sudah diupload, menunggu verifikasi
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold text-gray-900">
                                        {{ formatCurrency(installment.amount) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-center space-x-4">
                    <Link :href="route('dashboard')" 
                          class="inline-flex items-center px-6 py-3 bg-gray-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-gray-700 transition duration-150 ease-in-out">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Dashboard
                    </Link>
                    
                    <Link v-if="paymentBreakdown && paymentBreakdown.has_payment_plan" 
                          :href="route('student.installments.index')" 
                          class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150 ease-in-out">
                        <i class="fas fa-credit-card mr-2"></i>
                        Kelola Pembayaran
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>