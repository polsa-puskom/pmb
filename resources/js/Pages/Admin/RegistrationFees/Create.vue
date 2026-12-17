<template>
    <Head title="Tambah Biaya Registrasi" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Tambah Biaya Registrasi</h2>
                                <p class="text-gray-600 mt-1">Buat biaya registrasi baru untuk program studi</p>
                            </div>
                            <Link :href="route('admin.registration-fees.index')" 
                                  class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali
                            </Link>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Program Selection -->
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <h3 class="text-lg font-medium text-blue-800 mb-4">Pilih Program Studi</h3>
                                <div class="grid grid-cols-1 gap-4">
                                    <div>
                                        <label for="prodi_id" class="block text-sm font-medium text-gray-700 mb-2">
                                            Program Studi dari Database
                                        </label>
                                        <select
                                            id="prodi_id"
                                            v-model="form.prodi_id"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        >
                                            <option value="">-- Pilih Program Studi --</option>
                                            <option v-for="prodi in prodis" :key="prodi.id" :value="prodi.id">
                                                {{ prodi.nama_prodi }} ({{ prodi.jenjang }}) - {{ prodi.kode_jurusan }}
                                            </option>
                                        </select>
                                        <div v-if="errors.prodi_id" class="text-red-500 text-sm mt-1">{{ errors.prodi_id }}</div>
                                        <p class="text-sm text-gray-600 mt-1">
                                            Pilih dari program studi yang sudah ada, atau kosongkan untuk input manual
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Manual Program Information (when no prodi selected) -->
                            <div v-if="!form.prodi_id" class="border border-gray-200 rounded-lg p-4">
                                <h3 class="text-lg font-medium text-gray-800 mb-4">Input Manual Program Studi</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="program_name" class="block text-sm font-medium text-gray-700 mb-2">
                                            Nama Program Studi *
                                        </label>
                                        <input
                                            id="program_name"
                                            v-model="form.program_name"
                                            type="text"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            placeholder="Contoh: Teknik Informatika"
                                            :required="!form.prodi_id"
                                        />
                                        <div v-if="errors.program_name" class="text-red-500 text-sm mt-1">{{ errors.program_name }}</div>
                                    </div>

                                    <div>
                                        <label for="program_code" class="block text-sm font-medium text-gray-700 mb-2">
                                            Kode Program
                                        </label>
                                        <input
                                            id="program_code"
                                            v-model="form.program_code"
                                            type="text"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            placeholder="Contoh: TI"
                                        />
                                        <div v-if="errors.program_code" class="text-red-500 text-sm mt-1">{{ errors.program_code }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Selected Program Preview -->
                            <div v-if="selectedProdi" class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <h3 class="text-lg font-medium text-green-800 mb-2">Program Studi Terpilih</h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="font-medium text-gray-600">Nama:</span>
                                        <p class="text-gray-900">{{ selectedProdi.nama_prodi }}</p>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Jenjang:</span>
                                        <p class="text-gray-900">{{ selectedProdi.jenjang }}</p>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Kode:</span>
                                        <p class="text-gray-900">{{ selectedProdi.kode_jurusan }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Fee Information -->
                            <div>
                                <label for="total_fee" class="block text-sm font-medium text-gray-700 mb-2">
                                    Total Biaya Registrasi *
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                                    <input
                                        id="total_fee"
                                        v-model="form.total_fee"
                                        type="number"
                                        min="0"
                                        step="1000"
                                        class="w-full border border-gray-300 rounded-lg pl-12 pr-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        placeholder="0"
                                        required
                                    />
                                </div>
                                <div v-if="errors.total_fee" class="text-red-500 text-sm mt-1">{{ errors.total_fee }}</div>
                            </div>

                            <!-- Installment Options -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center mb-4">
                                    <input
                                        id="allow_installments"
                                        v-model="form.allow_installments"
                                        type="checkbox"
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                    />
                                    <label for="allow_installments" class="ml-2 block text-sm font-medium text-gray-700">
                                        Izinkan Pembayaran Cicilan
                                    </label>
                                </div>

                                <div v-if="form.allow_installments" class="space-y-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="max_installments" class="block text-sm font-medium text-gray-700 mb-2">
                                                Maksimal Cicilan
                                            </label>
                                            <select
                                                id="max_installments"
                                                v-model="form.max_installments"
                                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            >
                                                <option value="2">2x Cicilan</option>
                                                <option value="3">3x Cicilan</option>
                                                <option value="4">4x Cicilan</option>
                                                <option value="6">6x Cicilan</option>
                                                <option value="12">12x Cicilan</option>
                                            </select>
                                            <div v-if="errors.max_installments" class="text-red-500 text-sm mt-1">{{ errors.max_installments }}</div>
                                        </div>

                                        <div>
                                            <label for="down_payment" class="block text-sm font-medium text-gray-700 mb-2">
                                                Uang Muka (Opsional)
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                                                <input
                                                    id="down_payment"
                                                    v-model="form.down_payment"
                                                    type="number"
                                                    min="0"
                                                    step="1000"
                                                    class="w-full border border-gray-300 rounded-lg pl-12 pr-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                    placeholder="0"
                                                />
                                            </div>
                                            <div v-if="errors.down_payment" class="text-red-500 text-sm mt-1">{{ errors.down_payment }}</div>
                                        </div>
                                    </div>

                                    <!-- Installment Preview -->
                                    <div v-if="installmentPreview" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                        <h4 class="font-medium text-blue-800 mb-2">Preview Cicilan:</h4>
                                        <div class="text-sm text-blue-700">
                                            <div v-if="form.down_payment && form.down_payment > 0">
                                                Uang muka: <span class="font-medium">{{ formatCurrency(form.down_payment) }}</span>
                                            </div>
                                            <div>
                                                {{ form.max_installments }}x cicilan @ <span class="font-medium">{{ formatCurrency(installmentPreview) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Deskripsi (Opsional)
                                </label>
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    rows="3"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Deskripsi tambahan tentang biaya registrasi ini..."
                                ></textarea>
                                <div v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description }}</div>
                            </div>

                            <!-- Status -->
                            <div class="flex items-center">
                                <input
                                    id="is_active"
                                    v-model="form.is_active"
                                    type="checkbox"
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                />
                                <label for="is_active" class="ml-2 block text-sm font-medium text-gray-700">
                                    Aktifkan biaya registrasi ini
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end space-x-3">
                                <Link :href="route('admin.registration-fees.index')" 
                                      class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-medium py-2 px-4 rounded-lg">
                                    Batal
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg disabled:opacity-50"
                                >
                                    <i v-if="form.processing" class="fas fa-spinner fa-spin mr-2"></i>
                                    {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    errors: Object,
    prodis: Array,
});

const form = useForm({
    prodi_id: '',
    program_name: '',
    program_code: '',
    total_fee: '',
    allow_installments: false,
    max_installments: 2,
    down_payment: '',
    description: '',
    is_active: true,
});

// Watch for prodi selection to auto-fill program details
const selectedProdi = computed(() => {
    return props.prodis.find(prodi => prodi.id == form.prodi_id);
});

// Auto-fill program details when prodi is selected
watch(() => form.prodi_id, (newProdiId) => {
    if (newProdiId && selectedProdi.value) {
        form.program_name = selectedProdi.value.nama_prodi;
        form.program_code = selectedProdi.value.kode_jurusan;
    } else {
        form.program_name = '';
        form.program_code = '';
    }
});

const installmentPreview = computed(() => {
    if (!form.allow_installments || !form.total_fee || form.max_installments <= 1) {
        return null;
    }
    
    const totalFee = parseFloat(form.total_fee) || 0;
    const downPayment = parseFloat(form.down_payment) || 0;
    const remaining = totalFee - downPayment;
    
    return remaining / form.max_installments;
});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(amount);
};

const submit = () => {
    form.post(route('admin.registration-fees.store'));
};
</script>