<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";

const props = defineProps({
    users: Array,
});
</script>

<template>
    <Head title="Kelayakan NIM" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Kelayakan NIM</h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 p-6 rounded shadow overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mahasiswa</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bisa Terima NIM?</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ringkasan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="u in users" :key="u.id">
                                <td class="px-4 py-3">
                                    <div class="font-semibold">{{ u.name }}</div>
                                    <div class="text-xs text-gray-500">{{ u.email }}</div>
                                </td>
                                <td class="px-4 py-3">{{ u.prodi || '-' }}</td>
                                <td class="px-4 py-3">
                                    <span :class="u.can_receive_nim ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold'">
                                        {{ u.can_receive_nim ? 'YA' : 'TIDAK' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    <div>Total: {{ u.installment_summary.total_installments }}</div>
                                    <div>Lunas: {{ u.installment_summary.paid_installments }}</div>
                                    <div>Menunggu: {{ u.installment_summary.pending_installments }}</div>
                                    <div>Terlambat: {{ u.installment_summary.overdue_installments }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <template v-if="u.registration_payment_id">
                                        <a :href="route('admin.student-nim.show', u.registration_payment_id)" class="text-blue-600 hover:underline">
                                            {{ u.nim_issued ? 'Lihat NIM' : (u.can_receive_nim ? 'Terbitkan NIM' : 'Kelola NIM') }}
                                        </a>
                                    </template>
                                    <span v-else class="text-gray-400">-</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
