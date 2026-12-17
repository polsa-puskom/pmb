<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    paymentDetails: {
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

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getStatusBadge = (status) => {
    const badges = {
        'pending': 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'overdue': 'bg-red-100 text-red-800 border-red-200',
        'paid': 'bg-green-100 text-green-800 border-green-200'
    };
    return badges[status] || 'bg-gray-100 text-gray-800 border-gray-200';
};

const getStatusText = (status) => {
    const statusMap = {
        'pending': 'Belum Bayar',
        'overdue': 'Terlambat',
        'paid': 'Sudah Bayar'
    };
    return statusMap[status] || status;
};

const getStatusIcon = (status) => {
    const iconMap = {
        'pending': 'fa-clock text-yellow-600',
        'overdue': 'fa-exclamation-triangle text-red-600',
        'paid': 'fa-check-circle text-green-600'
    };
    return iconMap[status] || 'fa-question-circle text-gray-600';
};

const urgentInstallments = computed(() => {
    return props.paymentDetails.pending_details?.filter(installment => {
        const dueDate = new Date(installment.due_date);
        const today = new Date();
        const diffDays = Math.ceil((dueDate - today) / (1000 * 60 * 60 * 24));
        return diffDays <= 7; // Due within 7 days
    }) || [];
});

const getDaysUntilDue = (dueDate) => {
    const due = new Date(dueDate);
    const today = new Date();
    const diffDays = Math.ceil((due - today) / (1000 * 60 * 60 * 24));
    
    if (diffDays < 0) return `${Math.abs(diffDays)} hari terlambat`;
    if (diffDays === 0) return 'Jatuh tempo hari ini';
    if (diffDays === 1) return 'Jatuh tempo besok';
    return `${diffDays} hari lagi`;
};
</script>

<template>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold">Detail Kekurangan Pembayaran</h3>
                    <p class="text-blue-100 text-sm">
                        {{ paymentDetails.payment_type === 'full' ? 'Pembayaran Lunas' : 'Pembayaran Cicilan' }}
                    </p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold">
                        {{ formatCurrency(paymentDetails.remaining_amount) }}
                    </div>
                    <div class="text-xs text-blue-100">Sisa Pembayaran</div>
                </div>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="p-6 border-b border-gray-200">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center p-3 bg-blue-50 rounded-lg">
                    <div class="text-lg font-bold text-blue-600">
                        {{ paymentDetails.installments_summary.total }}
                    </div>
                    <div class="text-xs text-gray-600">Total Cicilan</div>
                </div>
                <div class="text-center p-3 bg-green-50 rounded-lg">
                    <div class="text-lg font-bold text-green-600">
                        {{ paymentDetails.installments_summary.paid }}
                    </div>
                    <div class="text-xs text-gray-600">Sudah Bayar</div>
                </div>
                <div class="text-center p-3 bg-yellow-50 rounded-lg">
                    <div class="text-lg font-bold text-yellow-600">
                        {{ paymentDetails.installments_summary.pending }}
                    </div>
                    <div class="text-xs text-gray-600">Belum Bayar</div>
                </div>
                <div class="text-center p-3 bg-red-50 rounded-lg">
                    <div class="text-lg font-bold text-red-600">
                        {{ paymentDetails.installments_summary.overdue }}
                    </div>
                    <div class="text-xs text-gray-600">Terlambat</div>
                </div>
            </div>
        </div>

        <!-- Urgent Payments Alert -->
        <div v-if="urgentInstallments.length > 0" class="bg-red-50 border-l-4 border-red-400 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <h4 class="text-sm font-medium text-red-800">Perhatian!</h4>
                    <p class="text-sm text-red-700">
                        Ada {{ urgentInstallments.length }} cicilan yang akan jatuh tempo dalam 7 hari ke depan.
                    </p>
                </div>
            </div>
        </div>

        <!-- Overdue Payments -->
        <div v-if="paymentDetails.overdue_details && paymentDetails.overdue_details.length > 0" class="p-6 border-b border-gray-200">
            <h4 class="text-lg font-semibold text-red-700 mb-4 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                Cicilan Terlambat
            </h4>
            <div class="space-y-3">
                <div v-for="installment in paymentDetails.overdue_details" :key="installment.id" 
                     class="flex items-center justify-between p-4 bg-red-50 rounded-lg border border-red-200">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div>
                            <h5 class="font-medium text-gray-900">
                                {{ installment.installment_number === 0 ? 'Uang Muka Registrasi' : `Cicilan Registrasi ke-${installment.installment_number}` }}
                            </h5>
                            <p class="text-sm text-red-600">
                                Jatuh tempo: {{ formatDate(installment.due_date) }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-red-700">
                            {{ formatCurrency(installment.amount) }}
                        </div>
                        <div class="text-xs text-red-600">
                            {{ getDaysUntilDue(installment.due_date) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Payments -->
        <div v-if="paymentDetails.pending_details && paymentDetails.pending_details.length > 0" class="p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-clock text-yellow-500 mr-2"></i>
                Cicilan Belum Bayar
            </h4>
            <div class="space-y-3">
                <div v-for="installment in paymentDetails.pending_details" :key="installment.id" 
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
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-gray-900">
                            {{ formatCurrency(installment.amount) }}
                        </div>
                        <div class="text-xs" :class="installment.is_overdue ? 'text-red-600' : 'text-gray-500'">
                            {{ getDaysUntilDue(installment.due_date) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    Progress: {{ Math.round(paymentDetails.payment_progress) }}% dari total pembayaran
                </div>
                <div class="flex space-x-3">
                    <Link :href="route('student.registration-payment.status')" 
                          class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition duration-150 ease-in-out">
                        <i class="fas fa-eye mr-2"></i>
                        Lihat Detail
                    </Link>
                    <Link :href="route('student.installments.index')" 
                          class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150 ease-in-out">
                        <i class="fas fa-credit-card mr-2"></i>
                        Bayar Sekarang
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>