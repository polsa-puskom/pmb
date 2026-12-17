<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";

const props = defineProps({
    installment: Object,
    userInstallments: Array,
    canReceiveNim: Boolean,
});

const form = useForm({});
const isZoomed = ref(false);
const isDoubleZoomed = ref(false);

const toggleZoom = () => {
    isZoomed.value = !isZoomed.value;
    if (!isZoomed.value) {
        isDoubleZoomed.value = false;
    }
};

const toggleDoubleZoom = () => {
    isDoubleZoomed.value = !isDoubleZoomed.value;
};

const approve = () => {
    form.patch(route("admin.student-installments.approve", props.installment.id));
};

const reject = () => {
    const note = prompt("Alasan penolakan (wajib):");
    if (!note) return;
    const rejectForm = useForm({ notes: note });
    rejectForm.patch(route("admin.student-installments.reject", props.installment.id));
};

const saveNotes = () => {
    const note = prompt("Ubah catatan:", props.installment.notes || "");
    if (note === null) return;
    const notesForm = useForm({ notes: note });
    notesForm.patch(route("admin.student-installments.update-notes", props.installment.id));
};

const removeInstallment = () => {
    if (!confirm('Hapus cicilan ini? Tindakan tidak dapat dibatalkan.')) return;
    form.delete(route('admin.student-installments.destroy', props.installment.id));
};

const formatCurrency = (n) => new Intl.NumberFormat("id-ID", { style: "currency", currency: "IDR" }).format(n);
const formatDate = (d) => new Date(d).toLocaleDateString("id-ID", { day: "2-digit", month: "long", year: "numeric" });
</script>

<template>
    <Head title="Detail Cicilan" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Detail Cicilan</h2>
        </template>

        <div class="py-8">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Main Detail Card -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Left Details (col-span-2) -->
                        <div class="md:col-span-2 space-y-6">
                            <div class="flex justify-between border-b pb-4 dark:border-gray-700">
                                <div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">Mahasiswa</div>
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ installment.user.name }} ({{ installment.user.email }})</div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">Program Studi</div>
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ installment.registration_fee?.program_name }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-gray-600 dark:text-gray-400">Status</div>
                                    <div class="font-semibold text-gray-900 dark:text-white uppercase text-sm px-2.5 py-0.5 rounded-full inline-block mt-0.5"
                                        :class="{
                                            'bg-green-100 text-green-800': installment.status === 'paid',
                                            'bg-yellow-100 text-yellow-800': installment.status === 'pending',
                                            'bg-red-100 text-red-800': installment.status === 'overdue'
                                        }">
                                        {{ installment.status }}
                                    </div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-2">Bisa Terima NIM?</div>
                                    <div class="font-bold text-lg" :class="canReceiveNim ? 'text-green-600' : 'text-red-600'">{{ canReceiveNim ? 'YA' : 'TIDAK' }}</div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <div class="text-sm text-gray-500">Cicilan</div>
                                    <div class="font-semibold text-gray-800 dark:text-gray-200">{{ installment.installment_number === 0 ? 'Uang Muka' : 'Cicilan ' + installment.installment_number }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Jumlah</div>
                                    <div class="font-semibold text-gray-800 dark:text-gray-200">{{ formatCurrency(installment.amount) }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Jatuh Tempo</div>
                                    <div class="font-semibold text-gray-800 dark:text-gray-200">{{ formatDate(installment.due_date) }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Catatan/Notes</div>
                                    <div class="font-semibold text-gray-800 dark:text-gray-200">{{ installment.notes || '-' }}</div>
                                </div>
                            </div>

                            <div class="pt-4 space-x-2 border-t dark:border-gray-700">
                                <PrimaryButton v-if="installment.status !== 'paid'" type="button" @click="approve" :disabled="form.processing">Setujui Pembayaran</PrimaryButton>
                                <SecondaryButton v-if="installment.status !== 'paid'" type="button" @click="reject" :disabled="form.processing">Tolak</SecondaryButton>
                                <SecondaryButton type="button" @click="saveNotes" :disabled="form.processing">Ubah Catatan</SecondaryButton>
                                <SecondaryButton type="button" @click="removeInstallment" class="text-red-600 hover:text-red-800" :disabled="form.processing">Hapus</SecondaryButton>
                                <Link :href="route('admin.student-installments.index')" class="ml-4 text-blue-600 hover:underline text-sm font-medium">Kembali</Link>
                            </div>
                        </div>

                        <!-- Right Payment Proof Column (col-span-1) -->
                        <div class="md:col-span-1 flex flex-col items-center justify-start border-t md:border-t-0 md:border-l border-gray-200 dark:border-gray-700 pt-6 md:pt-0 md:pl-6">
                            <div class="text-sm text-gray-600 dark:text-gray-400 mb-3 self-start font-semibold">Bukti Pembayaran</div>
                            
                            <div v-if="installment.payment_proof" class="w-full">
                                <div class="relative group cursor-zoom-in overflow-hidden rounded border border-gray-300 dark:border-gray-600 bg-gray-50 flex items-center justify-center p-2" @click="toggleZoom">
                                    <img :src="'/storage/' + installment.payment_proof"
                                        :alt="`Bukti pembayaran dari ${installment.user.name}`"
                                        class="max-h-64 max-w-full object-contain transition duration-300 group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-25 flex items-center justify-center transition duration-300">
                                        <span class="text-white bg-black bg-opacity-65 px-3 py-1.5 rounded-full text-xs font-medium opacity-0 group-hover:opacity-100 transition duration-300">
                                            <i class="fa-solid fa-magnifying-glass-plus mr-1.5"></i> Klik untuk Perbesar
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2 text-center">
                                    <a :href="'/storage/' + installment.payment_proof" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 hover:underline">
                                        <i class="fa-solid fa-up-right-from-square mr-1"></i> Buka di Tab Baru
                                    </a>
                                </div>
                            </div>
                            
                            <div v-else class="w-full h-48 bg-gray-50 dark:bg-gray-900/50 border border-dashed border-gray-300 dark:border-gray-600 rounded flex flex-col items-center justify-center text-gray-400">
                                <i class="fa-regular fa-image text-3xl mb-2"></i>
                                <span class="text-xs">Belum ada bukti upload</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Installment List Card -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">
                    <h3 class="font-semibold mb-4 text-gray-900 dark:text-white">Cicilan Lainnya</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Cicilan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jatuh Tempo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                <tr v-for="i in userInstallments" :key="i.id" :class="{ 'bg-gray-50/50 dark:bg-gray-900/20': i.id === installment.id }">
                                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ i.installment_number === 0 ? 'Uang Muka' : `Cicilan ${i.installment_number}` }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ formatCurrency(i.amount) }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ formatDate(i.due_date) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full uppercase"
                                            :class="{
                                                'bg-green-100 text-green-800': i.status === 'paid',
                                                'bg-yellow-100 text-yellow-800': i.status === 'pending',
                                                'bg-red-100 text-red-800': i.status === 'overdue'
                                            }">
                                            {{ i.status }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fullscreen Image Zoom Overlay -->
        <div 
            v-if="isZoomed && installment.payment_proof" 
            class="fixed inset-0 z-[9999] bg-black bg-opacity-95 flex items-center justify-center select-none overflow-auto"
            @click="toggleZoom"
        >
            <button 
                type="button"
                class="fixed top-4 right-4 text-white text-3xl font-bold bg-gray-800 bg-opacity-70 hover:bg-opacity-95 rounded-full w-12 h-12 flex items-center justify-center transition z-50 cursor-pointer"
                @click.stop="toggleZoom"
            >
                &times;
            </button>
            
            <div class="flex items-center justify-center p-4 min-h-screen min-w-full">
                <img 
                    :src="'/storage/' + installment.payment_proof" 
                    class="transition-all duration-200"
                    :class="isDoubleZoomed ? 'max-w-none max-h-none w-[150%] sm:w-[120%] md:w-[100%] lg:w-[80%] cursor-zoom-out' : 'max-w-[95vw] max-h-[95vh] object-contain cursor-zoom-in'"
                    @click.stop="toggleDoubleZoom"
                />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
