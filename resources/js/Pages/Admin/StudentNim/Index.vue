<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { ref, watch } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import SelectInput from "@/Components/SelectInput.vue";
import Pagination from "@/Components/Pagination.vue";

const props = defineProps({
    payments: Object,
    prodis: Array,
    filters: Object
});

const search = ref(props.filters.search || '');
const paymentStatus = ref(props.filters.payment_status || '');
const nimStatus = ref(props.filters.nim_status || '');
const prodiId = ref(props.filters.prodi_id || '');
const studentType = ref(props.filters.student_type || '');

const issueNimForm = useForm({
    nim: ''
});

const selectedPayment = ref(null);
const showIssueNimModal = ref(false);

// Watch for filter changes
watch([search, paymentStatus, nimStatus, prodiId, studentType], () => {
    router.get(route('admin.student-nim.index'), {
        search: search.value,
        payment_status: paymentStatus.value,
        nim_status: nimStatus.value,
        prodi_id: prodiId.value,
        student_type: studentType.value
    }, {
        preserveState: true,
        replace: true
    });
}, { debounce: 300 });

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};

const getStatusBadge = (status) => {
    const badges = {
        pending: 'bg-yellow-100 text-yellow-800',
        partial: 'bg-blue-100 text-blue-800',
        completed: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800'
    };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const getPaymentTypeBadge = (type) => {
    return type === 'full' 
        ? 'bg-green-100 text-green-800' 
        : 'bg-blue-100 text-blue-800';
};

const openIssueNimModal = (payment) => {
    selectedPayment.value = payment;
    issueNimForm.nim = '';
    showIssueNimModal.value = true;
};

const closeIssueNimModal = () => {
    showIssueNimModal.value = false;
    selectedPayment.value = null;
    issueNimForm.reset();
};

const submitIssueNim = () => {
    // Use user ID instead of payment ID for scholarship students
    const targetId = selectedPayment.value.type === 'scholarship' 
        ? selectedPayment.value.user.id 
        : selectedPayment.value.id;
    
    issueNimForm.post(route('admin.student-nim.issue', targetId), {
        onSuccess: () => {
            closeIssueNimModal();
        }
    });
};

const revokeNim = (payment) => {
    if (confirm(`Apakah Anda yakin ingin mencabut NIM dari ${payment.user.name}?`)) {
        // Use user ID for scholarship students, payment ID for regular students
        const targetId = payment.type === 'scholarship' 
            ? payment.user.id 
            : payment.id;
        router.delete(route('admin.student-nim.revoke', targetId));
    }
};
</script>

<template>
    <Head title="Manajemen NIM Mahasiswa" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Manajemen NIM Mahasiswa
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Filters -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                                <TextInput
                                    v-model="search"
                                    placeholder="Nama, email, atau NIM..."
                                    class="w-full"
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                                <SelectInput v-model="paymentStatus" class="w-full">
                                    <option value="">Semua Status</option>
                                    <option value="pending">Belum Lunas</option>
                                    <option value="completed">Sudah Lunas</option>
                                </SelectInput>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status NIM</label>
                                <SelectInput v-model="nimStatus" class="w-full">
                                    <option value="">Semua Status</option>
                                    <option value="not_issued">Belum Diberikan</option>
                                    <option value="issued">Sudah Diberikan</option>
                                </SelectInput>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Mahasiswa</label>
                                <SelectInput v-model="studentType" class="w-full">
                                    <option value="">Semua Tipe</option>
                                    <option value="regular">Reguler</option>
                                    <option value="scholarship">Beasiswa (Non-KIP)</option>
                                </SelectInput>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Program Studi</label>
                                <SelectInput v-model="prodiId" class="w-full">
                                    <option value="">Semua Prodi</option>
                                    <option v-for="prodi in prodis" :key="prodi.id" :value="prodi.id">
                                        {{ prodi.jenjang }} {{ prodi.nama_prodi }}
                                    </option>
                                </SelectInput>
                            </div>
                            <div class="flex items-end">
                                <SecondaryButton 
                                    @click="search = ''; paymentStatus = ''; nimStatus = ''; prodiId = ''; studentType = ''"
                                    class="w-full justify-center">
                                    Reset Filter
                                </SecondaryButton>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payments Table -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Mahasiswa
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Program Studi
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tipe
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pembayaran
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Progress
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        NIM
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="payment in payments.data" :key="payment.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ payment.user.name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ payment.user.email }}
                                            </div>
                                            <div v-if="payment.user.nim" class="text-sm text-blue-600">
                                                NIM: {{ payment.user.nim }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div v-if="payment.user.prodi">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ payment.user.prodi.nama_prodi }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ payment.user.prodi.jenjang }}
                                            </div>
                                        </div>
                                        <div v-else class="text-sm text-gray-500">
                                            Prodi tidak ditemukan
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="space-y-1">
                                            <span v-if="payment.type === 'scholarship'" 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                                Beasiswa Non-KIP
                                            </span>
                                            <span v-else 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                Reguler
                                            </span>
                                            <div v-if="payment.scholarship" class="text-xs text-gray-500">
                                                {{ payment.scholarship.name }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="space-y-1">
                                            <span v-if="payment.type === 'scholarship'"
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                                Beasiswa
                                            </span>
                                            <span v-else
                                                  :class="getPaymentTypeBadge(payment.payment_type)" 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                                {{ payment.payment_type === 'full' ? 'Lunas' : 'Cicilan' }}
                                            </span>
                                            <div class="text-sm text-gray-900">
                                                {{ payment.formatted_total_amount }}
                                            </div>
                                            <div v-if="payment.type !== 'scholarship'" class="text-xs text-gray-500">
                                                Dibayar: {{ payment.formatted_paid_amount }}
                                            </div>
                                            <div v-else class="text-xs text-gray-500">
                                                Bebas biaya registrasi
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="space-y-2">
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-blue-600 h-2 rounded-full" 
                                                     :style="`width: ${payment.payment_progress}%`"></div>
                                            </div>
                                            <div class="text-xs text-gray-600">
                                                {{ Math.round(payment.payment_progress) }}% selesai
                                            </div>
                                            <span v-if="payment.is_fully_paid" 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Lunas
                                            </span>
                                            <span v-else 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                Belum Lunas
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div v-if="payment.nim_issued" class="space-y-1">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Sudah Diberikan
                                            </span>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ payment.nim }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ new Date(payment.nim_issued_at).toLocaleDateString('id-ID') }}
                                            </div>
                                        </div>
                                        <div v-else>
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                Belum Diberikan
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <Link :href="route('admin.student-nim.show', payment.id)"
                                              class="text-blue-600 hover:text-blue-900">
                                            Detail
                                        </Link>
                                        
                                        <button v-if="payment.can_issue_nim"
                                                @click="openIssueNimModal(payment)"
                                                class="text-green-600 hover:text-green-900">
                                            Berikan NIM
                                        </button>
                                        
                                        <button v-if="payment.nim_issued"
                                                @click="revokeNim(payment)"
                                                class="text-red-600 hover:text-red-900">
                                            Cabut NIM
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        <Pagination :links="payments.links" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Issue NIM Modal -->
        <div v-if="showIssueNimModal" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeIssueNimModal"></div>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form @submit.prevent="submitIssueNim">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <i class="fas fa-id-card text-green-600"></i>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                                        Berikan NIM
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500 mb-4">
                                            Berikan NIM untuk mahasiswa: <strong>{{ selectedPayment?.user.name }}</strong>
                                        </p>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                Nomor Induk Mahasiswa (NIM)
                                            </label>
                                            <TextInput
                                                v-model="issueNimForm.nim"
                                                placeholder="Masukkan NIM..."
                                                class="w-full"
                                                required
                                            />
                                            <div v-if="issueNimForm.errors.nim" class="text-red-600 text-sm mt-1">
                                                {{ issueNimForm.errors.nim }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <PrimaryButton type="submit" :disabled="issueNimForm.processing" class="ml-3">
                                Berikan NIM
                            </PrimaryButton>
                            <SecondaryButton @click="closeIssueNimModal">
                                Batal
                            </SecondaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>