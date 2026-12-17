<template>
    <Head title="Kelola Biaya Registrasi" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Kelola Biaya Registrasi</h2>
                                <p class="text-gray-600 mt-1">Atur biaya registrasi berdasarkan program studi dan cicilan</p>
                            </div>
                            <Link :href="route('admin.registration-fees.create')" 
                                  class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg shadow-sm">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Biaya Registrasi
                            </Link>
                        </div>

                        <!-- Registration Fees Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Program Studi
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Total Biaya
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Cicilan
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
                                    <tr v-for="fee in registrationFees.data" :key="fee.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ fee.program_name }}</div>
                                                <div v-if="fee.program_code" class="text-sm text-gray-500">{{ fee.program_code }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ fee.formatted_total_fee }}</div>
                                            <div v-if="fee.formatted_down_payment" class="text-sm text-gray-500">
                                                Uang muka: {{ fee.formatted_down_payment }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div v-if="fee.allow_installments" class="text-sm text-gray-900">
                                                <div>{{ fee.max_installments }}x cicilan</div>
                                                <div class="text-gray-500">{{ fee.formatted_installment_amount }}/cicilan</div>
                                            </div>
                                            <div v-else class="text-sm text-gray-500">Tidak ada cicilan</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="fee.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                                                  class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                                {{ fee.is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <Link :href="route('admin.registration-fees.show', fee.id)" 
                                                  class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-eye"></i>
                                            </Link>
                                            <Link :href="route('admin.registration-fees.edit', fee.id)" 
                                                  class="text-indigo-600 hover:text-indigo-900">
                                                <i class="fas fa-edit"></i>
                                            </Link>
                                            <button @click="toggleStatus(fee)" 
                                                    :class="fee.is_active ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900'">
                                                <i :class="fee.is_active ? 'fas fa-toggle-off' : 'fas fa-toggle-on'"></i>
                                            </button>
                                            <button @click="confirmDelete(fee)" 
                                                    class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            <Pagination :links="registrationFees.links" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';

defineProps({
    registrationFees: Object,
});

const toggleStatus = (fee) => {
    if (confirm(`Apakah Anda yakin ingin ${fee.is_active ? 'menonaktifkan' : 'mengaktifkan'} biaya registrasi ini?`)) {
        router.patch(route('admin.registration-fees.toggle-status', fee.id));
    }
};

const confirmDelete = (fee) => {
    if (confirm(`Apakah Anda yakin ingin menghapus biaya registrasi untuk ${fee.program_name}?`)) {
        router.delete(route('admin.registration-fees.destroy', fee.id));
    }
};
</script>