<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    scholarship: Object,
});

const getStatusBadge = (status) => {
    const badges = {
        'active': 'bg-green-100 text-green-800',
        'inactive': 'bg-gray-100 text-gray-800',
        'closed': 'bg-red-100 text-red-800'
    };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const getTypeBadge = (type) => {
    const badges = {
        'full': 'bg-blue-100 text-blue-800',
        'partial': 'bg-yellow-100 text-yellow-800',
        'monthly': 'bg-purple-100 text-purple-800'
    };
    return badges[type] || 'bg-gray-100 text-gray-800';
};

const getApplicationStatusBadge = (status) => {
    const badges = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'approved': 'bg-green-100 text-green-800',
        'rejected': 'bg-red-100 text-red-800',
        'interview': 'bg-blue-100 text-blue-800'
    };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID');
};
</script>

<template>
    <Head :title="`Detail Beasiswa: ${scholarship.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detail Beasiswa
                </h2>
                <div class="flex space-x-2">
                    <Link :href="route('admin.scholarships.requirements.index', scholarship.id)" 
                          class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Kelola Dokumen
                    </Link>
                    <Link :href="route('admin.scholarships.edit', scholarship.id)" 
                          class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </Link>
                    <Link :href="route('admin.scholarships.index')" 
                          class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Kembali
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Scholarship Info Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ scholarship.name }}</h3>
                                <p class="text-gray-600 mb-4">{{ scholarship.description }}</p>
                                
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <span class="font-medium text-gray-700 w-24">Tipe:</span>
                                        <span :class="getTypeBadge(scholarship.type)" 
                                              class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                            {{ scholarship.type }}
                                        </span>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="font-medium text-gray-700 w-24">Status:</span>
                                        <span :class="getStatusBadge(scholarship.status)" 
                                              class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                            {{ scholarship.status }}
                                        </span>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="font-medium text-gray-700 w-24">Sponsor:</span>
                                        <span class="text-gray-900">{{ scholarship.sponsor || 'POLSA' }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="space-y-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <div class="text-2xl font-bold text-blue-600">
                                        {{ scholarship.amount ? formatCurrency(scholarship.amount) : 'Tidak ditentukan' }}
                                    </div>
                                    <div class="text-sm text-gray-600">Jumlah Beasiswa</div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-green-50 p-4 rounded-lg text-center">
                                        <div class="text-xl font-bold text-green-600">{{ scholarship.quota }}</div>
                                        <div class="text-sm text-gray-600">Kuota</div>
                                    </div>
                                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                                        <div class="text-xl font-bold text-purple-600">{{ scholarship.applications?.length || 0 }}</div>
                                        <div class="text-sm text-gray-600">Aplikasi</div>
                                    </div>
                                </div>
                                
                                <div class="text-sm text-gray-600">
                                    <div><strong>Periode:</strong> {{ formatDate(scholarship.start_date) }} - {{ formatDate(scholarship.end_date) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" v-if="scholarship.requirements?.length">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Persyaratan</h4>
                        <ul class="list-disc list-inside space-y-2">
                            <li v-for="req in scholarship.requirements" :key="req" class="text-gray-700">
                                {{ req }}
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" v-if="scholarship.terms_conditions">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Syarat dan Ketentuan</h4>
                        <p class="text-gray-700 whitespace-pre-line">{{ scholarship.terms_conditions }}</p>
                    </div>
                </div>

                <!-- Applications List -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" v-if="scholarship.applications?.length">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Daftar Aplikasi</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nama
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Email
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            IPK
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tanggal Apply
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="application in scholarship.applications" :key="application.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ application.user?.name }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ application.user?.email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ application.gpa || '-' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="getApplicationStatusBadge(application.status)" 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                                {{ application.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ formatDate(application.created_at) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- No Applications Message -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" v-if="!scholarship.applications?.length">
                    <div class="p-6 text-center">
                        <div class="text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-4"></i>
                            <p class="text-lg">Belum ada aplikasi untuk beasiswa ini</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>