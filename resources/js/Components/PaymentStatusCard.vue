<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    paymentStatus: {
        type: Object,
        required: true
    }
});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};

const getStatusText = (status) => {
    const statusMap = {
        'paid': 'Lunas',
        'unpaid': 'Belum Bayar',
        'partial': 'Sebagian',
        'not_applicable': 'Tidak Diperlukan',
        'not_setup': 'Belum Diatur'
    };
    return statusMap[status] || status;
};

const getStatusColor = (status) => {
    const colorMap = {
        'paid': 'text-green-600',
        'unpaid': 'text-red-600',
        'partial': 'text-yellow-600',
        'not_applicable': 'text-gray-500',
        'not_setup': 'text-gray-500'
    };
    return colorMap[status] || 'text-gray-500';
};

const getProgressColor = () => {
    if (props.paymentStatus.progress_percentage === 0) return 'bg-red-500';
    if (props.paymentStatus.progress_percentage < 100) return 'bg-yellow-500';
    return 'bg-green-500';
};

const getMainStatusText = () => {
    if (props.paymentStatus.overall_status === 'paid') return 'Pendaftaran Lunas';
    if (props.paymentStatus.overall_status === 'partial') return 'Pendaftaran Sebagian Lunas';
    return 'Pendaftaran Belum Lunas';
};

const getMainStatusColor = () => {
    if (props.paymentStatus.overall_status === 'paid') return 'text-green-700';
    if (props.paymentStatus.overall_status === 'partial') return 'text-yellow-700';
    return 'text-red-700';
};

const getActionButton = () => {
    switch (props.paymentStatus.next_action) {
        case 'pay_registration_fee':
            return {
                text: 'BAYAR SEKARANG',
                route: 'form.payment',
                color: 'bg-blue-600 hover:bg-blue-700'
            };
        case 'complete_form':
            return {
                text: 'LENGKAPI DATA',
                route: 'form.edit',
                params: { id: 'personal' },
                color: 'bg-green-600 hover:bg-green-700'
            };
        case 'setup_registration_payment':
            return {
                text: 'ATUR PEMBAYARAN',
                route: 'student.registration-payment.index',
                color: 'bg-blue-600 hover:bg-blue-700'
            };
        case 'pay_registration':
            return {
                text: 'BAYAR CICILAN',
                route: 'student.installments.index',
                color: 'bg-blue-600 hover:bg-blue-700'
            };
        default:
            return null;
    }
};

const shouldShowWarning = computed(() => {
    return props.paymentStatus.biaya_pendaftaran.status === 'unpaid' || 
           (props.paymentStatus.biaya_registrasi.required && 
            props.paymentStatus.biaya_registrasi.status !== 'paid');
});

const getWarningMessage = computed(() => {
    if (props.paymentStatus.biaya_pendaftaran.status === 'unpaid') {
        return 'Anda belum melakukan pembayaran biaya pendaftaran.';
    }
    if (props.paymentStatus.biaya_registrasi.required && 
        props.paymentStatus.biaya_registrasi.status === 'not_setup') {
        return 'Anda perlu mengatur pembayaran registrasi sebagai mahasiswa.';
    }
    if (props.paymentStatus.biaya_registrasi.required && 
        props.paymentStatus.biaya_registrasi.status === 'partial') {
        return `Anda masih memiliki sisa pembayaran registrasi sebesar ${formatCurrency(props.paymentStatus.biaya_registrasi.remaining_amount)}.`;
    }
    return '';
});
</script>

<template>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold" :class="getMainStatusColor()">
                        {{ getMainStatusText() }}
                    </h3>
                    <p class="text-sm text-gray-600">
                        {{ $page.props.auth.form?.prodi?.nama_prodi || 'Program Studi' }}
                    </p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold" :class="getMainStatusColor()">
                        {{ Math.round(paymentStatus.progress_percentage) }}%
                    </div>
                    <div class="text-xs text-gray-500">Progress Pembayaran</div>
                </div>
            </div>
            
            <!-- Progress Bar -->
            <div class="mt-3">
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div 
                        class="h-2 rounded-full transition-all duration-500"
                        :class="getProgressColor()"
                        :style="{ width: paymentStatus.progress_percentage + '%' }"
                    ></div>
                </div>
            </div>
        </div>

        <!-- Warning Message -->
        <div v-if="shouldShowWarning" class="bg-red-50 border-l-4 border-red-400 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">
                        {{ getWarningMessage }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Payment Details -->
        <div class="p-6">
            <div class="mb-4">
                <h4 class="text-base font-semibold text-gray-900 mb-3 flex items-center">
                    <i class="fas fa-list-alt text-blue-500 mr-2"></i>
                    Rincian Pembayaran
                </h4>
            </div>

            <div class="space-y-4">
                <!-- Biaya Pendaftaran -->
                <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-file-alt text-blue-600"></i>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-900">Biaya Pendaftaran</h5>
                            <p class="text-sm text-gray-600">{{ paymentStatus.biaya_pendaftaran.description }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-gray-900">
                            {{ formatCurrency(paymentStatus.biaya_pendaftaran.amount) }}
                        </div>
                        <div class="text-sm font-medium" :class="getStatusColor(paymentStatus.biaya_pendaftaran.status)">
                            {{ getStatusText(paymentStatus.biaya_pendaftaran.status) }}
                        </div>
                    </div>
                </div>

                <!-- Biaya Registrasi -->
                <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg border border-green-200">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-graduation-cap text-green-600"></i>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-900">Biaya Registrasi</h5>
                            <p class="text-sm text-gray-600">{{ paymentStatus.biaya_registrasi.description }}</p>
                            
                            <!-- Show installment info if applicable -->
                            <div v-if="paymentStatus.biaya_registrasi.status === 'partial' && paymentStatus.biaya_registrasi.installments_summary" 
                                 class="text-xs text-gray-500 mt-1">
                                {{ paymentStatus.biaya_registrasi.installments_summary.paid_installments }}/{{ paymentStatus.biaya_registrasi.installments_summary.total_installments }} cicilan terbayar
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-gray-900">
                            <span v-if="paymentStatus.biaya_registrasi.amount > 0">
                                {{ formatCurrency(paymentStatus.biaya_registrasi.amount) }}
                            </span>
                            <span v-else class="text-gray-500">-</span>
                        </div>
                        <div class="text-sm font-medium" :class="getStatusColor(paymentStatus.biaya_registrasi.status)">
                            {{ getStatusText(paymentStatus.biaya_registrasi.status) }}
                        </div>
                        
                        <!-- Show remaining amount if partial -->
                        <div v-if="paymentStatus.biaya_registrasi.status === 'partial'" 
                             class="text-xs text-red-600 mt-1">
                            Sisa: {{ formatCurrency(paymentStatus.biaya_registrasi.remaining_amount) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Button -->
            <div v-if="getActionButton()" class="mt-6 flex justify-center">
                <Link 
                    :href="getActionButton().params ? route(getActionButton().route, getActionButton().params) : route(getActionButton().route)" 
                    :class="['inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-md text-white transition duration-150 ease-in-out', getActionButton().color]"
                >
                    <i class="fas fa-credit-card mr-2"></i>
                    {{ getActionButton().text }}
                </Link>
            </div>

            <!-- Summary for completed payments -->
            <div v-if="paymentStatus.overall_status === 'paid'" class="mt-6 p-4 bg-green-50 rounded-lg border border-green-200">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-green-800">Pembayaran Lengkap</h4>
                        <p class="text-sm text-green-700">
                            Semua pembayaran telah selesai. Menunggu penerbitan NIM.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>