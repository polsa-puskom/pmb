<script setup>
import { Head, Link } from '@inertiajs/vue3';
import SimpleLayout from '@/Layouts/SimpleLayout.vue';

defineProps({
    scholarship: Object,
    userApplication: Object,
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
    if (!amount) return 'Tidak ditentukan';
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID');
};

const isExpired = (endDate) => {
    return new Date(endDate) < new Date();
};

const isQuotaFull = (scholarship) => {
    return scholarship.approved_applications_count >= scholarship.quota;
};

const canApply = (scholarship) => {
    return scholarship.status === 'active' && 
           !isExpired(scholarship.end_date) && 
           !isQuotaFull(scholarship);
};
</script>

<template>
    <Head :title="`Detail Beasiswa: ${scholarship.name}`" />

    <SimpleLayout>
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center space-x-4 mb-4">
                    <Link :href="route('scholarships.index')" 
                          class="text-green-100 hover:text-white">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </Link>
                </div>
                <h1 class="text-3xl font-bold">{{ scholarship.name }}</h1>
                <p class="text-green-100 mt-2">{{ scholarship.sponsor || 'POLSA' }}</p>
            </div>
        </div>

        <div class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Description -->
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Deskripsi Beasiswa</h2>
                            <p class="text-gray-700 leading-relaxed">{{ scholarship.description }}</p>
                        </div>

                        <!-- Requirements -->
                        <div class="bg-white rounded-lg shadow-md p-6" v-if="scholarship.requirements?.length">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Persyaratan</h2>
                            <ul class="space-y-3">
                                <li v-for="req in scholarship.requirements" :key="req" 
                                    class="flex items-start">
                                    <span class="text-green-500 mr-3 mt-1">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                    <span class="text-gray-700">{{ req }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="bg-white rounded-lg shadow-md p-6" v-if="scholarship.terms_conditions">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Syarat dan Ketentuan</h2>
                            <div class="text-gray-700 whitespace-pre-line">{{ scholarship.terms_conditions }}</div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Application Status (if user has applied) -->
                        <div v-if="userApplication" class="bg-white rounded-lg shadow-md p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Aplikasi Anda</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Status:</span>
                                    <span :class="getApplicationStatusBadge(userApplication.status)" 
                                          class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                        {{ userApplication.status }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Tanggal Apply:</span>
                                    <span class="text-gray-900">{{ formatDate(userApplication.created_at) }}</span>
                                </div>
                                <div v-if="userApplication.admin_notes" class="mt-4">
                                    <div class="text-sm font-medium text-gray-700 mb-2">Catatan Admin:</div>
                                    <div class="text-sm text-gray-600 bg-gray-50 p-3 rounded">
                                        {{ userApplication.admin_notes }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Scholarship Info -->
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Beasiswa</h3>
                            <div class="space-y-4">
                                <!-- Amount -->
                                <div class="text-center bg-green-50 p-4 rounded-lg">
                                    <div class="text-2xl font-bold text-green-600">
                                        {{ formatCurrency(scholarship.amount) }}
                                    </div>
                                    <div class="text-sm text-gray-600">Jumlah Beasiswa</div>
                                </div>

                                <!-- Type & Status -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="text-center">
                                        <span :class="getTypeBadge(scholarship.type)" 
                                              class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
                                            {{ scholarship.type }}
                                        </span>
                                        <div class="text-xs text-gray-500 mt-1">Tipe</div>
                                    </div>
                                    <div class="text-center">
                                        <span :class="getStatusBadge(scholarship.status)" 
                                              class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
                                            {{ scholarship.status }}
                                        </span>
                                        <div class="text-xs text-gray-500 mt-1">Status</div>
                                    </div>
                                </div>

                                <!-- Quota -->
                                <div>
                                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                                        <span>Kuota Tersedia</span>
                                        <span>{{ scholarship.approved_applications_count }}/{{ scholarship.quota }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-green-600 h-3 rounded-full" 
                                             :style="`width: ${(scholarship.approved_applications_count / scholarship.quota) * 100}%`"></div>
                                    </div>
                                </div>

                                <!-- Period -->
                                <div class="text-sm">
                                    <div class="font-medium text-gray-700 mb-1">Periode Pendaftaran:</div>
                                    <div class="text-gray-600">
                                        {{ formatDate(scholarship.start_date) }} - {{ formatDate(scholarship.end_date) }}
                                    </div>
                                </div>

                                <!-- Apply Button -->
                                <div class="pt-4">
                                    <template v-if="userApplication">
                                        <button disabled 
                                                class="w-full bg-gray-300 text-gray-500 font-medium py-3 px-4 rounded cursor-not-allowed">
                                            Sudah Mendaftar
                                        </button>
                                    </template>
                                    <template v-else-if="canApply(scholarship)">
                                        <Link v-if="$page.props.auth.user" 
                                              :href="route('scholarships.apply', scholarship.id)" 
                                              class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-3 px-4 rounded text-center block">
                                            Daftar Beasiswa
                                        </Link>
                                        <Link v-else 
                                              :href="route('register') + '?path=scholarship'" 
                                              class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-3 px-4 rounded text-center block">
                                            Daftar Beasiswa
                                        </Link>
                                    </template>
                                    <template v-else>
                                        <button disabled 
                                                class="w-full bg-gray-300 text-gray-500 font-medium py-3 px-4 rounded cursor-not-allowed">
                                            <span v-if="scholarship.status !== 'active'">Tidak Aktif</span>
                                            <span v-else-if="isExpired(scholarship.end_date)">Sudah Berakhir</span>
                                            <span v-else-if="isQuotaFull(scholarship)">Kuota Penuh</span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </SimpleLayout>
</template>