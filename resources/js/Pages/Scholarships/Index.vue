<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import SimpleLayout from '@/Layouts/SimpleLayout.vue';

defineProps({
    scholarships: Object,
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
    <Head title="Daftar Beasiswa" />

    <SimpleLayout>
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl font-bold mb-4">Jalur Beasiswa</h1>
                    <p class="text-xl text-green-100">Jalur untuk siswa kurang mampu berprestasi</p>
                </div>
            </div>
        </div>

        <!-- Scholarships List -->
        <div class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="scholarship in scholarships.data" :key="scholarship.id" 
                         class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        <!-- Card Header -->
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-semibold text-gray-900">{{ scholarship.name }}</h3>
                                <span :class="getStatusBadge(scholarship.status)" 
                                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                    {{ scholarship.status }}
                                </span>
                            </div>
                            <p class="text-gray-600 text-sm mb-3">{{ scholarship.description }}</p>
                            <div class="flex items-center space-x-2">
                                <span :class="getTypeBadge(scholarship.type)" 
                                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                    {{ scholarship.type }}
                                </span>
                                <span class="text-sm text-gray-500">{{ scholarship.sponsor || 'POLSA' }}</span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6">
                            <!-- Amount -->
                            <div class="mb-4">
                                <div class="text-2xl font-bold text-green-600">
                                    {{ formatCurrency(scholarship.amount) }}
                                </div>
                                <div class="text-sm text-gray-500">Jumlah Beasiswa</div>
                            </div>

                            <!-- Quota Info -->
                            <div class="mb-4">
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Kuota Tersedia</span>
                                    <span>{{ scholarship.approved_applications_count }}/{{ scholarship.quota }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-600 h-2 rounded-full" 
                                         :style="`width: ${(scholarship.approved_applications_count / scholarship.quota) * 100}%`"></div>
                                </div>
                            </div>

                            <!-- Period -->
                            <div class="mb-4 text-sm text-gray-600">
                                <div><strong>Periode:</strong></div>
                                <div>{{ formatDate(scholarship.start_date) }} - {{ formatDate(scholarship.end_date) }}</div>
                            </div>

                            <!-- Requirements Preview -->
                            <div class="mb-4" v-if="scholarship.requirements?.length">
                                <div class="text-sm font-medium text-gray-700 mb-2">Persyaratan:</div>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    <li v-for="req in scholarship.requirements.slice(0, 2)" :key="req" 
                                        class="flex items-start">
                                        <span class="text-green-500 mr-2">✓</span>
                                        {{ req }}
                                    </li>
                                    <li v-if="scholarship.requirements.length > 2" class="text-gray-500 italic">
                                        +{{ scholarship.requirements.length - 2 }} persyaratan lainnya
                                    </li>
                                </ul>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-2">
                                <Link :href="route('scholarships.show', scholarship.id)" 
                                      class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded text-center block">
                                    Lihat Detail
                                </Link>
                                
                                <template v-if="canApply(scholarship)">
                                    <Link v-if="$page.props.auth.user" 
                                          :href="route('scholarships.apply', scholarship.id)" 
                                          class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded text-center block">
                                        Daftar Sekarang
                                    </Link>
                                    <Link v-else 
                                          :href="route('register') + '?path=scholarship'" 
                                          class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded text-center block">
                                        Daftar Sekarang
                                    </Link>
                                </template>
                                <template v-else>
                                    <button disabled 
                                            class="w-full bg-gray-300 text-gray-500 font-medium py-2 px-4 rounded cursor-not-allowed">
                                        <span v-if="scholarship.status !== 'active'">Tidak Aktif</span>
                                        <span v-else-if="isExpired(scholarship.end_date)">Sudah Berakhir</span>
                                        <span v-else-if="isQuotaFull(scholarship)">Kuota Penuh</span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-8" v-if="scholarships.links">
                    <nav class="flex justify-center">
                        <div class="flex space-x-2">
                            <Link v-for="link in scholarships.links" 
                                  :key="link.label"
                                  :href="link.url"
                                  v-html="link.label"
                                  :class="[
                                      'px-3 py-2 text-sm rounded',
                                      link.active 
                                          ? 'bg-green-500 text-white' 
                                          : 'bg-white text-gray-700 hover:bg-gray-50'
                                  ]"
                                  class="border">
                            </Link>
                        </div>
                    </nav>
                </div>

                <!-- Empty State -->
                <div v-if="!scholarships.data.length" class="text-center py-12">
                    <div class="text-gray-500">
                        <i class="fas fa-graduation-cap text-4xl mb-4"></i>
                        <p class="text-lg">Belum ada beasiswa yang tersedia</p>
                        <p class="text-sm">Silakan cek kembali nanti</p>
                    </div>
                </div>
            </div>
        </div>
    </SimpleLayout>
</template>