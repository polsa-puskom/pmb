<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

// Check if this is KIP creation
const urlParams = new URLSearchParams(window.location.search);
const isKipMode = urlParams.get('type') === 'kip';

const form = useForm({
    name: '',
    description: '',
    amount: '',
    quota: '',
    start_date: '',
    end_date: '',
    requirements: [],
    type: 'partial',
    status: 'active',
    sponsor: '',
    terms_conditions: '',
    is_kip: false,
});

// Auto-fill form if KIP mode
onMounted(() => {
    if (isKipMode) {
        form.name = 'Beasiswa KIP Kuliah';
        form.description = 'Program Kartu Indonesia Pintar (KIP) Kuliah adalah bantuan biaya pendidikan dari pemerintah bagi lulusan Sekolah Menengah Atas (SMA) atau sederajat yang memiliki potensi akademik baik tetapi memiliki keterbatasan ekonomi untuk melanjutkan studi ke perguruan tinggi.';
        form.type = 'full';
        form.sponsor = 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi';
        form.quota = 100;
        form.amount = 0;
        form.is_kip = true;
        
        // Set dates
        const today = new Date();
        const endDate = new Date();
        endDate.setMonth(endDate.getMonth() + 6);
        
        form.start_date = today.toISOString().split('T')[0];
        form.end_date = endDate.toISOString().split('T')[0];
    }
});

const newRequirement = ref('');

const addRequirement = () => {
    if (newRequirement.value.trim()) {
        form.requirements.push(newRequirement.value.trim());
        newRequirement.value = '';
    }
};

const removeRequirement = (index) => {
    form.requirements.splice(index, 1);
};

const submit = () => {
    // Ensure is_kip is set correctly
    if (isKipMode) {
        form.is_kip = true;
    }
    
    form.post(route('admin.scholarships.store'), {
        onSuccess: () => {
            if (isKipMode) {
                alert('Beasiswa KIP berhasil dibuat! Mahasiswa sekarang bisa mendaftar KIP periode ini.');
            }
        }
    });
};
</script>

<template>
    <Head title="Tambah Beasiswa" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ isKipMode ? 'Buat Beasiswa KIP Kuliah' : 'Tambah Beasiswa Baru' }}
                    </h2>
                    <p v-if="isKipMode" class="text-sm text-green-600 mt-1">
                        Form khusus untuk membuat periode beasiswa KIP Kuliah baru
                    </p>
                </div>
                <Link :href="route('admin.scholarships.index')" 
                      class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <!-- KIP Mode Alert -->
                        <div v-if="isKipMode" class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <div>
                                    <h3 class="text-sm font-medium text-green-800">Mode Beasiswa KIP</h3>
                                    <p class="text-sm text-green-700 mt-1">
                                        Form ini sudah diisi otomatis dengan template beasiswa KIP. Anda bisa menyesuaikan periode, kuota, dan detail lainnya sesuai kebutuhan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Nama Beasiswa -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Beasiswa</label>
                                <input v-model="form.name" 
                                       type="text" 
                                       :readonly="isKipMode"
                                       :class="[
                                           'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500',
                                           isKipMode ? 'bg-gray-100 cursor-not-allowed' : ''
                                       ]"
                                       required>
                                <div v-if="isKipMode" class="text-xs text-gray-500 mt-1">
                                    Nama beasiswa KIP tidak dapat diubah
                                </div>
                                <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
                            </div>

                            <!-- Deskripsi -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                <textarea v-model="form.description" 
                                          rows="4"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                          required></textarea>
                                <div v-if="form.errors.description" class="text-red-600 text-sm mt-1">{{ form.errors.description }}</div>
                            </div>

                            <!-- Grid 2 kolom -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Tipe Beasiswa -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tipe Beasiswa</label>
                                    <select v-model="form.type" 
                                            :disabled="isKipMode"
                                            :class="[
                                                'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500',
                                                isKipMode ? 'bg-gray-100 cursor-not-allowed' : ''
                                            ]">
                                        <option value="full">Beasiswa Penuh</option>
                                        <option value="partial">Beasiswa Sebagian</option>
                                        <option value="monthly">Beasiswa Bulanan</option>
                                    </select>
                                    <div v-if="isKipMode" class="text-xs text-gray-500 mt-1">
                                        KIP selalu beasiswa penuh
                                    </div>
                                    <div v-if="form.errors.type" class="text-red-600 text-sm mt-1">{{ form.errors.type }}</div>
                                </div>

                                <!-- Status -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Status</label>
                                    <select v-model="form.status" 
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="active">Aktif</option>
                                        <option value="inactive">Tidak Aktif</option>
                                        <option value="closed">Ditutup</option>
                                    </select>
                                    <div v-if="form.errors.status" class="text-red-600 text-sm mt-1">{{ form.errors.status }}</div>
                                </div>

                                <!-- Jumlah Beasiswa -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jumlah Beasiswa (Rp)</label>
                                    <input v-model="form.amount" 
                                           type="number" 
                                           step="0.01"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <div v-if="form.errors.amount" class="text-red-600 text-sm mt-1">{{ form.errors.amount }}</div>
                                </div>

                                <!-- Kuota -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Kuota Penerima</label>
                                    <input v-model="form.quota" 
                                           type="number" 
                                           min="1"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           required>
                                    <div v-if="form.errors.quota" class="text-red-600 text-sm mt-1">{{ form.errors.quota }}</div>
                                </div>

                                <!-- Tanggal Mulai -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                                    <input v-model="form.start_date" 
                                           type="date" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           required>
                                    <div v-if="form.errors.start_date" class="text-red-600 text-sm mt-1">{{ form.errors.start_date }}</div>
                                </div>

                                <!-- Tanggal Selesai -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                                    <input v-model="form.end_date" 
                                           type="date" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           required>
                                    <div v-if="form.errors.end_date" class="text-red-600 text-sm mt-1">{{ form.errors.end_date }}</div>
                                </div>
                            </div>

                            <!-- Sponsor -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Sponsor (Opsional)</label>
                                <input v-model="form.sponsor" 
                                       type="text" 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <div v-if="form.errors.sponsor" class="text-red-600 text-sm mt-1">{{ form.errors.sponsor }}</div>
                            </div>

                            <!-- Persyaratan -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Persyaratan</label>
                                <div class="mt-1 space-y-2">
                                    <div v-for="(req, index) in form.requirements" :key="index" 
                                         class="flex items-center space-x-2">
                                        <span class="flex-1 p-2 bg-gray-50 rounded">{{ req }}</span>
                                        <button type="button" 
                                                @click="removeRequirement(index)"
                                                class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <div class="flex space-x-2">
                                        <input v-model="newRequirement" 
                                               type="text" 
                                               placeholder="Tambah persyaratan..."
                                               class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                               @keyup.enter="addRequirement">
                                        <button type="button" 
                                                @click="addRequirement"
                                                class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">
                                            Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Syarat dan Ketentuan -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Syarat dan Ketentuan</label>
                                <textarea v-model="form.terms_conditions" 
                                          rows="4"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                <div v-if="form.errors.terms_conditions" class="text-red-600 text-sm mt-1">{{ form.errors.terms_conditions }}</div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end space-x-3">
                                <Link :href="route('admin.scholarships.index')" 
                                      class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Batal
                                </Link>
                                <button type="submit" 
                                        :disabled="form.processing"
                                        :class="[
                                            'font-bold py-2 px-4 rounded disabled:opacity-50',
                                            isKipMode 
                                                ? 'bg-green-500 hover:bg-green-700 text-white' 
                                                : 'bg-blue-500 hover:bg-blue-700 text-white'
                                        ]">
                                    <span v-if="form.processing">Menyimpan...</span>
                                    <span v-else>{{ isKipMode ? 'Buat Beasiswa KIP' : 'Simpan Beasiswa' }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>