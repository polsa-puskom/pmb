<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    scholarship: Object,
});

const form = useForm({
    name: props.scholarship.name,
    description: props.scholarship.description,
    amount: props.scholarship.amount,
    quota: props.scholarship.quota,
    start_date: props.scholarship.start_date,
    end_date: props.scholarship.end_date,
    requirements: props.scholarship.requirements || [],
    type: props.scholarship.type,
    status: props.scholarship.status,
    sponsor: props.scholarship.sponsor,
    terms_conditions: props.scholarship.terms_conditions,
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
    form.patch(route('admin.scholarships.update', props.scholarship.id));
};
</script>

<template>
    <Head title="Edit Beasiswa" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Beasiswa: {{ scholarship.name }}
                </h2>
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
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Nama Beasiswa -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Beasiswa</label>
                                <input v-model="form.name" 
                                       type="text" 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       required>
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
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="full">Beasiswa Penuh</option>
                                        <option value="partial">Beasiswa Sebagian</option>
                                        <option value="monthly">Beasiswa Bulanan</option>
                                    </select>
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
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50">
                                    <span v-if="form.processing">Menyimpan...</span>
                                    <span v-else>Update Beasiswa</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>