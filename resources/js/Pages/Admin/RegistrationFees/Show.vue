<template>
    <Head title="Detail Biaya Registrasi" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Detail Biaya Registrasi</h2>
                                <p class="text-gray-600 mt-1">{{ registrationFee.program_name }}</p>
                            </div>
                            <div class="flex space-x-3">
                                <Link :href="route('admin.registration-fees.edit', registrationFee.id)" 
                                      class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit
                                </Link>
                                <Link :href="route('admin.registration-fees.index')" 
                                      class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Kembali
                                </Link>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Program Information -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Program</h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Nama Program</label>
                                        <p class="text-gray-900 font-medium">{{ registrationFee.program_name }}</p>
                                    </div>
                                    <div v-if="registrationFee.program_code">
                                        <label class="block text-sm font-medium text-gray-600">Kode Program</label>
                                        <p class="text-gray-900">{{ registrationFee.program_code }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Status</label>
                                        <span :class="registrationFee.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                                              class="px-2 py-1 text-xs font-semibold rounded-full">
                                            {{ registrationFee.is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Fee Information -->
                            <div class="bg-blue-50 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Biaya</h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Total Biaya</label>
                                        <p class="text-2xl font-bold text-blue-600">{{ registrationFee.formatted_total_fee }}</p>
                                    </div>
                                    <div v-if="registrationFee.allow_installments">
                                        <label class="block text-sm font-medium text-gray-600">Opsi Cicilan</label>
                                        <div class="bg-white rounded-lg p-4 mt-2">
                                            <div class="flex items-center text-green-600 mb-2">
                                                <i class="fas fa-check-circle mr-2"></i>
                                                <span class="font-medium">Cicilan Tersedia</span>
                                            </div>
                                            <div class="space-y-2 text-sm">
                                                <div v-if="registrationFee.formatted_down_payment">
                                                    <span class="text-gray-600">Uang muka:</span>
                                                    <span class="font-medium ml-2">{{ registrationFee.formatted_down_payment }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-600">Cicilan:</span>
                                                    <span class="font-medium ml-2">{{ registrationFee.max_installments }}x @ {{ registrationFee.formatted_installment_amount }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <label class="block text-sm font-medium text-gray-600">Opsi Cicilan</label>
                                        <div class="flex items-center text-gray-500 mt-2">
                                            <i class="fas fa-times-circle mr-2"></i>
                                            <span>Tidak tersedia cicilan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div v-if="registrationFee.description" class="mt-8">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">Deskripsi</h3>
                                <p class="text-gray-700 leading-relaxed">{{ registrationFee.description }}</p>
                            </div>
                        </div>

                        <!-- Timestamps -->
                        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-600">Dibuat</label>
                                <p class="text-gray-900">{{ formatDate(registrationFee.created_at) }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-600">Terakhir Diperbarui</label>
                                <p class="text-gray-900">{{ formatDate(registrationFee.updated_at) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    registrationFee: Object,
});

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>