<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

import QuickActions from '@/Components/QuickActions.vue';

const props = defineProps({
    applications: Object
});

const getStatusBadge = (status) => {
    const badges = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'approved': 'bg-green-100 text-green-800',
        'rejected': 'bg-red-100 text-red-800',
        'interview': 'bg-blue-100 text-blue-800'
    };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const getStatusText = (status) => {
    const texts = {
        'pending': 'Menunggu Review',
        'approved': 'Disetujui',
        'rejected': 'Ditolak',
        'interview': 'Tahap Wawancara'
    };
    return texts[status] || status;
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
</script>

<template>
    <Head title="Aplikasi Beasiswa Saya" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Aplikasi Beasiswa Saya
                </h2>
                <Link :href="route('scholarships.index')" 
                      class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Lihat Beasiswa Tersedia
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Content -->
                    <div class="lg:col-span-2">
                        <!-- NIM Card (if user has NIM) -->
                        <div v-if="$page.props.auth.user.nim || (applications.data.length > 0 && applications.data[0].nim)" class="bg-gradient-to-r from-green-500 to-green-600 overflow-hidden shadow-lg sm:rounded-lg mb-6">
                            <div class="p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-lg font-semibold mb-2">🎉 Selamat! Anda Sudah Menjadi Mahasiswa</h3>
                                        <div class="flex items-center space-x-4">
                                            <div>
                                                <span class="text-green-100">Nomor Induk Mahasiswa (NIM):</span>
                                                <div class="text-2xl font-bold">{{ $page.props.auth.user.nim || (applications.data.length > 0 ? applications.data[0].nim : '') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-6xl opacity-20">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900">
                                <!-- Applications List -->
                                <div v-if="applications.data.length" class="space-y-6">
                                    <div v-for="application in applications.data" :key="application.id" 
                                         class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                            <!-- Main Info -->
                                            <div class="lg:col-span-2">
                                                <div class="flex justify-between items-start mb-4">
                                                    <div>
                                                        <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                                            {{ application.scholarship.name }}
                                                        </h3>
                                                        <p class="text-gray-600 mb-2">{{ application.scholarship.sponsor || 'POLSA' }}</p>
                                                        <div class="text-lg font-semibold text-green-600">
                                                            {{ formatCurrency(application.scholarship.amount) }}
                                                        </div>
                                                    </div>
                                                    <span :class="getStatusBadge(application.status)" 
                                                          class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
                                                        {{ getStatusText(application.status) }}
                                                    </span>
                                                </div>

                                                <div class="grid grid-cols-2 gap-4 text-sm">
                                                    <div>
                                                        <span class="font-medium text-gray-700">Nilai Rata-rata:</span>
                                                        <span class="ml-2">{{ application.gpa || 'Tidak ada' }}</span>
                                                    </div>
                                                    <div>
                                                        <span class="font-medium text-gray-700">Tanggal Apply:</span>
                                                        <span class="ml-2">{{ formatDate(application.applied_at) }}</span>
                                                    </div>
                                                </div>

                                                <!-- KIP Specific Info -->
                                                <div v-if="application.scholarship.is_kip" class="mt-4 p-3 bg-green-50 rounded-lg">
                                                    <h4 class="font-semibold text-green-800 mb-2">Data KIP:</h4>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                                                        <div>
                                                            <span class="font-medium text-green-700">Nama:</span>
                                                            <span class="ml-2">{{ application.kip_nama }}</span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium text-green-700">No. KIP:</span>
                                                            <span class="ml-2">{{ application.kip_registration_number }}</span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium text-green-700">Jenjang:</span>
                                                            <span class="ml-2">{{ application.kip_jenjang }}</span>
                                                        </div>
                                                        <div>
                                                            <span class="font-medium text-green-700">Prodi:</span>
                                                            <span class="ml-2">{{ application.kip_prodi }}</span>
                                                        </div>
                                                        <div v-if="application.nim || $page.props.auth.user.nim" class="md:col-span-2">
                                                            <span class="font-medium text-green-700">NIM:</span>
                                                            <span class="ml-2 font-bold">{{ application.nim || $page.props.auth.user.nim }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Actions -->
                                            <div class="lg:col-span-1">
                                                <div class="space-y-3">
                                                    <Link :href="route('scholarships.show', application.scholarship.id)" 
                                                          class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg text-center block transition-colors">
                                                        Lihat Detail Beasiswa
                                                    </Link>
                                                    
                                                    <Link v-if="application.scholarship.is_kip" 
                                                          :href="route('scholarships.view-kip-letter', application.id)" 
                                                          class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg text-center block transition-colors">
                                                        Lihat Surat KIP
                                                    </Link>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Empty State -->
                                <div v-else class="text-center py-12">
                                    <div class="text-gray-500">
                                        <i class="fas fa-graduation-cap text-4xl mb-4"></i>
                                        <h3 class="text-lg font-semibold mb-2">Belum Ada Aplikasi Beasiswa</h3>
                                        <p class="mb-4">Anda belum mengajukan aplikasi beasiswa apapun.</p>
                                        <Link :href="route('scholarships.index')" 
                                              class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg inline-block transition-colors">
                                            Lihat Beasiswa Tersedia
                                        </Link>
                                    </div>
                                </div>

                                <!-- Pagination -->
                                <div class="mt-8" v-if="applications.links && applications.data.length">
                                    <nav class="flex justify-center">
                                        <div class="flex space-x-2">
                                            <Link v-for="link in applications.links" 
                                                  :key="link.label"
                                                  :href="link.url"
                                                  v-html="link.label"
                                                  :class="[
                                                      'px-3 py-2 text-sm rounded border',
                                                      link.active 
                                                          ? 'bg-green-500 text-white border-green-500' 
                                                          : 'bg-white text-gray-700 hover:bg-gray-50 border-gray-300'
                                                  ]">
                                            </Link>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- NIM Card in Sidebar -->
                        <div v-if="$page.props.auth.user.nim || (applications.data.length > 0 && applications.data[0].nim)" class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-graduation-cap text-2xl text-green-600"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">NIM Anda</h3>
                                <div class="text-2xl font-bold text-green-600 mb-2">{{ $page.props.auth.user.nim || (applications.data.length > 0 ? applications.data[0].nim : '') }}</div>
                                <p class="text-sm text-gray-600">Selamat! Anda sudah resmi menjadi mahasiswa</p>
                            </div>
                        </div>


                        
                        <!-- Quick Actions -->
                        <QuickActions 
                            :userType="'scholarship'"
                            :currentStep="1"
                            :formCompleted="true"
                            :paymentStatus="'not_required'"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>