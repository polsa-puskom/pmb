<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import TextInput from "@/Components/TextInput.vue";

const props = defineProps({
    payment: Object,
    installments: Array
});

const issueNimForm = useForm({
    nim: props.payment.nim || ''
});

const showIssueNimModal = ref(false);

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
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

const issueNim = () => {
    issueNimForm.post(route('admin.student-nim.issue', props.payment.id), {
        onSuccess: () => {
            showIssueNimModal.value = false;
        }
    });
};
</script>

<template>

    <Head title="Detail Pembayaran Registrasi" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Detail Pembayaran Registrasi
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                <!-- Payment Summary -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    Pembayaran Registrasi - {{ payment.user.name }}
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
                                <p class="text-xl font-bold text-blue-600">{{ formatCurrency(payment.total_amount) }}
                                </p>
                            </div>
                            <div class="text-center p-4 bg-green-50 rounded-lg">
                                <p class="text-sm text-gray-600">Sudah Dibayar</p>
                                <p class="text-xl font-bold text-green-600">{{ formatCurrency(payment.paid_amount) }}
                                </p>
                            </div>
                            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                                <p class="text-sm text-gray-600">Sisa Pembayaran</p>
                                <p class="text-xl font-bold text-yellow-600">{{ formatCurrency(payment.remaining_amount)
                                    }}</p>
                            </div>
                            <div class="text-center p-4 bg-purple-50 rounded-lg">
                                <p class="text-sm text-gray-600">Progress</p>
                                <p class="text-xl font-bold text-purple-600">{{ Math.round(payment.payment_progress) }}%
                                </p>
                            </div>
                        </div>

                        <!-- NIM Status -->
                        <div class="mt-6 p-4 rounded-lg"
                            :class="payment.nim_issued ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200'">
                            <div class="flex items-center justify-between">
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
                                                NIM: <strong>{{ payment.nim }}</strong>
                                                <br>
                                                <small>Diterbitkan pada {{ formatDate(payment.nim_issued_at) }}</small>
                                            </span>
                                            <span v-else>
                                                NIM belum diterbitkan
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div v-if="!payment.nim_issued && payment.is_fully_paid">
                                    <PrimaryButton @click="showIssueNimModal = true">
                                        Terbitkan NIM
                                    </PrimaryButton>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Installments List -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Rincian Pembayaran
                        </h3>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Cicilan
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Deskripsi
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jumlah
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jatuh Tempo
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tanggal Bayar
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="installment in installments" :key="installment.id">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <span v-if="installment.installment_number === 0">
                                                <i class="fas fa-star text-yellow-500 mr-1"></i>
                                                Uang Muka
                                            </span>
                                            <span v-else>
                                                Cicilan {{ installment.installment_number }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ installment.description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ formatCurrency(installment.amount) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ formatDate(installment.due_date) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                                :class="getStatusBadge(installment.status)">
                                                {{ getStatusText(installment.status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <span v-if="installment.paid_date">
                                                {{ formatDate(installment.paid_date) }}
                                            </span>
                                            <span v-else class="text-gray-400">-</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-6">
                    <Link :href="route('admin.student-nim.index')"
                        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                    </Link>
                </div>
            </div>
        </div>

        <!-- Issue NIM Modal -->
        <div v-if="showIssueNimModal" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form @submit.prevent="issueNim">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                                Terbitkan NIM
                            </h3>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor Induk Mahasiswa (NIM)
                                </label>
                                <TextInput v-model="issueNimForm.nim" type="text" class="w-full"
                                    placeholder="Masukkan NIM" required />
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <PrimaryButton type="submit" :disabled="issueNimForm.processing" class="ml-3">
                                Terbitkan NIM
                            </PrimaryButton>
                            <SecondaryButton @click="showIssueNimModal = false">
                                Batal
                            </SecondaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>