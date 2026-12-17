<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    scholarships: Object,
});

const deleteScholarship = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus beasiswa ini?')) {
        router.delete(route('admin.scholarships.destroy', id));
    }
};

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
</script>

<template>
    <Head title="Kelola Beasiswa" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Kelola Beasiswa
                </h2>
                <Link :href="route('admin.scholarships.create')" 
                      class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Tambah Beasiswa
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <!-- Action Buttons -->
                        <div class="mb-6 flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900">Daftar Beasiswa</h3>
                            <div class="flex space-x-3">
                                <Link :href="route('admin.scholarships.create') + '?type=kip'" 
                                      class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Buat Beasiswa KIP
                                </Link>
                                <Link :href="route('admin.scholarships.create')" 
                                      class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Tambah Beasiswa Reguler
                                </Link>
                            </div>
                        </div>
                        
                        <!-- Stats Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-blue-600">{{ scholarships.total }}</div>
                                <div class="text-sm text-gray-600">Total Beasiswa</div>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-green-600">
                                    {{ scholarships.data.filter(s => s.status === 'active').length }}
                                </div>
                                <div class="text-sm text-gray-600">Aktif</div>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-yellow-600">
                                    {{ scholarships.data.reduce((sum, s) => sum + s.applications_count, 0) }}
                                </div>
                                <div class="text-sm text-gray-600">Total Aplikasi</div>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-purple-600">
                                    {{ scholarships.data.reduce((sum, s) => sum + s.approved_applications_count, 0) }}
                                </div>
                                <div class="text-sm text-gray-600">Disetujui</div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nama Beasiswa
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tipe
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jumlah
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Kuota
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aplikasi
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="scholarship in scholarships.data" :key="scholarship.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center space-x-2">
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ scholarship.name }}
                                                    </div>
                                                    <div class="text-sm text-gray-500">
                                                        {{ scholarship.sponsor || 'POLSA' }}
                                                    </div>
                                                </div>
                                                <span v-if="scholarship.is_kip" 
                                                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    KIP
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="getTypeBadge(scholarship.type)" 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                                {{ scholarship.type }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span v-if="scholarship.amount">
                                                Rp {{ Number(scholarship.amount).toLocaleString('id-ID') }}
                                            </span>
                                            <span v-else class="text-gray-400">-</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ scholarship.approved_applications_count }}/{{ scholarship.quota }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="getStatusBadge(scholarship.status)" 
                                                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                                {{ scholarship.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ scholarship.applications_count }} aplikasi
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <Link :href="route('admin.scholarships.show', scholarship.id)" 
                                                      class="text-blue-600 hover:text-blue-900">
                                                    Lihat
                                                </Link>
                                                <Link v-if="scholarship.is_kip" 
                                                      :href="route('admin.kip.index')" 
                                                      class="text-green-600 hover:text-green-900">
                                                    Kelola KIP
                                                </Link>
                                                <Link v-else 
                                                      :href="route('admin.scholarships.requirements.index', scholarship.id)" 
                                                      class="text-green-600 hover:text-green-900">
                                                    Dokumen
                                                </Link>
                                                <Link :href="route('admin.scholarships.edit', scholarship.id)" 
                                                      class="text-indigo-600 hover:text-indigo-900">
                                                    Edit
                                                </Link>
                                                <button v-if="!scholarship.is_kip" 
                                                        @click="deleteScholarship(scholarship.id)" 
                                                        class="text-red-600 hover:text-red-900">
                                                    Hapus
                                                </button>
                                                <span v-else class="text-gray-400 cursor-not-allowed">
                                                    Tidak dapat dihapus
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4" v-if="scholarships.links">
                            <nav class="flex justify-between">
                                <div class="flex space-x-2">
                                    <Link v-for="link in scholarships.links" 
                                          :key="link.label"
                                          :href="link.url"
                                          v-html="link.label"
                                          :class="[
                                              'px-3 py-2 text-sm rounded',
                                              link.active 
                                                  ? 'bg-blue-500 text-white' 
                                                  : 'bg-white text-gray-700 hover:bg-gray-50'
                                          ]"
                                          class="border">
                                    </Link>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>