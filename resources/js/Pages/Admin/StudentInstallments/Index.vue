<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";

const props = defineProps({
    installments: Object, // paginated
    summary: Object,
    filters: Object,
});

const filterForm = useForm({
    status: props.filters?.status || "",
    search: props.filters?.search || "",
});

const statuses = [
    { value: "", label: "Semua" },
    { value: "pending", label: "Menunggu" },
    { value: "paid", label: "Lunas" },
    { value: "overdue", label: "Terlambat" },
];

const applyFilters = () => {
    filterForm.get(route("admin.student-installments.index"), {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ["installments", "filters", "summary"],
    });
};

const approve = (id) => {
    const form = useForm({});
    form.patch(route("admin.student-installments.approve", id), {
        preserveScroll: true,
        replace: true,
    });
};

const reject = (id) => {
    const note = prompt("Alasan penolakan (wajib):");
    if (!note) return;
    const form = useForm({ notes: note });
    form.patch(route("admin.student-installments.reject", id), {
        preserveScroll: true,
        replace: true,
    });
};

const getBadge = (status) => {
    return {
        pending: "bg-yellow-100 text-yellow-800",
        paid: "bg-green-100 text-green-800",
        overdue: "bg-red-100 text-red-800",
    }[status] || "bg-gray-100 text-gray-800";
};

const statusText = (status) => ({
    pending: "Menunggu",
    paid: "Lunas",
    overdue: "Terlambat",
})[status] || status;

const formatCurrency = (n) => new Intl.NumberFormat("id-ID", { style: "currency", currency: "IDR" }).format(n);
const formatDate = (d) => new Date(d).toLocaleDateString("id-ID", { day: "2-digit", month: "long", year: "numeric" });

const removeInstallment = (id) => {
    if (!confirm('Hapus cicilan ini? Tindakan tidak dapat dibatalkan.')) return;
    const form = useForm({});
    form.delete(route('admin.student-installments.destroy', id), {
        preserveScroll: true,
        replace: true,
    });
};
</script>

<template>
    <Head title="Cicilan Mahasiswa" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Cicilan Mahasiswa</h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Summary -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                        <div class="text-sm text-gray-500">Total</div>
                        <div class="text-2xl font-bold">{{ summary.total }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                        <div class="text-sm text-gray-500">Menunggu</div>
                        <div class="text-2xl font-bold text-yellow-600">{{ summary.pending }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                        <div class="text-sm text-gray-500">Lunas</div>
                        <div class="text-2xl font-bold text-green-600">{{ summary.paid }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                        <div class="text-sm text-gray-500">Terlambat</div>
                        <div class="text-2xl font-bold text-red-600">{{ summary.overdue }}</div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                    <div class="flex flex-col md:flex-row md:items-end md:space-x-3 space-y-3 md:space-y-0">
                        <div class="flex-1">
                            <label class="block text-sm text-gray-600 mb-1">Status</label>
                            <select v-model="filterForm.status" class="w-full border rounded px-3 py-2">
                                <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm text-gray-600 mb-1">Cari Mahasiswa</label>
                            <input v-model="filterForm.search" type="text" placeholder="Nama mahasiswa" class="w-full border rounded px-3 py-2" />
                        </div>
                        <PrimaryButton type="button" @click="applyFilters">Terapkan</PrimaryButton>
                    </div>
                </div>

                <!-- Table -->
                <div class="bg-white dark:bg-gray-800 p-0 rounded shadow overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mahasiswa</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cicilan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="i in installments.data" :key="i.id">
                                <td class="px-4 py-3">
                                    <div class="font-semibold">{{ i.user.name }}</div>
                                    <div class="text-xs text-gray-500">{{ i.user.email }}</div>
                                </td>
                                <td class="px-4 py-3">{{ i.registration_fee?.program_name }}</td>
                                <td class="px-4 py-3">{{ i.installment_number === 0 ? 'Uang Muka' : `Cicilan ${i.installment_number}` }}</td>
                                <td class="px-4 py-3">{{ formatCurrency(i.amount) }}</td>
                                <td class="px-4 py-3">{{ formatDate(i.due_date) }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-1 text-xs rounded-full font-medium" :class="getBadge(i.status)">
                                        {{ statusText(i.status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 space-x-2 whitespace-nowrap">
                                    <Link class="text-blue-600 hover:underline" :href="route('admin.student-installments.show', i.id)">Detail</Link>
                                    <PrimaryButton v-if="i.status !== 'paid'" type="button" @click="approve(i.id)">Setujui</PrimaryButton>
                                    <SecondaryButton v-if="i.status !== 'paid'" type="button" @click="reject(i.id)">Tolak</SecondaryButton>
                                    <SecondaryButton type="button" @click="removeInstallment(i.id)">Hapus</SecondaryButton>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination (simple) -->
                <div class="flex justify-between items-center text-sm text-gray-600">
                    <span>Menampilkan {{ installments.from }}-{{ installments.to }} dari {{ installments.total }}</span>
                    <div class="space-x-2">
                        <Link v-if="installments.prev_page_url" :href="installments.prev_page_url" preserve-scroll class="px-3 py-1 border rounded">Sebelumnya</Link>
                        <Link v-if="installments.next_page_url" :href="installments.next_page_url" preserve-scroll class="px-3 py-1 border rounded">Berikutnya</Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
