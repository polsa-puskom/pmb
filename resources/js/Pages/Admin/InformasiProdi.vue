<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Modal from "@/Components/Modal.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import InputLabel from "@/Components/InputLabel.vue";
import InputError from "@/Components/InputError.vue";

const props = defineProps({
    informasiProdi: { type: Array, default: () => [] },
});

const showModal = ref(false);
const isEdit = ref(false);
const editId = ref(null);
const showDeleteModal = ref(false);
const deleteId = ref(null);

const form = useForm({
    nama_prodi: '',
    jenjang: '',
    akreditasi: '',
    fakultas: '',
    deskripsi: '',
    prospek_karir: [],
    keunggulan: [],
    fasilitas: [],
    is_active: true,
    foto: null,
});

const openCreate = () => {
    form.reset();
    form.prospek_karir = [];
    form.keunggulan = [];
    form.fasilitas = [];
    form.is_active = true;
    isEdit.value = false;
    editId.value = null;
    showModal.value = true;
};

const openEdit = (item) => {
    form.nama_prodi = item.nama_prodi;
    form.jenjang = item.jenjang || '';
    form.akreditasi = item.akreditasi || '';
    form.fakultas = item.fakultas || '';
    form.deskripsi = item.deskripsi || '';
    form.prospek_karir = item.prospek_karir ? JSON.parse(JSON.stringify(item.prospek_karir)) : [];
    form.keunggulan = item.keunggulan ? JSON.parse(JSON.stringify(item.keunggulan)) : [];
    form.fasilitas = item.fasilitas ? JSON.parse(JSON.stringify(item.fasilitas)) : [];
    form.is_active = item.is_active;
    form.foto = null;
    isEdit.value = true;
    editId.value = item.id;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const submit = () => {
    if (isEdit.value) {
        form.post(route('admin.informasi-prodi.update', editId.value), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('admin.informasi-prodi.store'), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    }
};

const confirmDelete = (id) => {
    deleteId.value = id;
    showDeleteModal.value = true;
};

const doDelete = () => {
    form.delete(route('admin.informasi-prodi.destroy', deleteId.value), {
        preserveScroll: true,
        onSuccess: () => { showDeleteModal.value = false; deleteId.value = null; },
    });
};

// Prospek Karir helpers
const addProspek = () => form.prospek_karir.push({ judul: '', deskripsi: '' });
const removeProspek = (i) => form.prospek_karir.splice(i, 1);

// Keunggulan helpers
const addKeunggulan = () => form.keunggulan.push({ judul: '', deskripsi: '' });
const removeKeunggulan = (i) => form.keunggulan.splice(i, 1);

// Fasilitas helpers
const addFasilitas = () => form.fasilitas.push('');
const removeFasilitas = (i) => form.fasilitas.splice(i, 1);

const akreditasiOptions = ['A', 'B', 'C', 'Unggul', 'Baik Sekali', 'Baik'];
</script>

<template>

    <Head title="Informasi Prodi" />
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto">
            <div class="shadow-md sm:shadow-lg p-4 sm:p-8 bg-white">
                <div class="flex items-center justify-between pb-4">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">Informasi Prodi</h2>
                        <p class="text-sm text-gray-500">Kelola informasi program studi untuk halaman publik</p>
                    </div>
                    <PrimaryButton @click="openCreate">
                        <i class="fas fa-plus mr-2"></i> Tambah Prodi
                    </PrimaryButton>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="item in informasiProdi" :key="item.id"
                        class="border rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div class="h-40 bg-gray-200 relative">
                            <img v-if="item.foto_url" :src="item.foto_url" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="fas fa-image text-4xl"></i>
                            </div>
                            <span class="absolute top-2 right-2 text-xs font-semibold px-2 py-1 rounded-full"
                                :class="item.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
                                {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <span v-if="item.akreditasi"
                                class="absolute top-2 left-2 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full">
                                ★ {{ item.akreditasi }}
                            </span>
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-gray-400 uppercase">{{ item.jenjang }}</p>
                            <h3 class="font-semibold text-gray-800 mt-1">{{ item.nama_prodi }}</h3>
                            <p v-if="item.fakultas" class="text-xs text-gray-500 mt-1">{{ item.fakultas }}</p>
                            <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ item.deskripsi }}</p>
                            <div class="flex gap-2 mt-4">
                                <button @click="openEdit(item)"
                                    class="flex-1 text-sm py-1.5 rounded-md border border-indigo-300 text-indigo-600 hover:bg-indigo-50">
                                    <i class="fas fa-pencil mr-1"></i> Edit
                                </button>
                                <button @click="confirmDelete(item.id)"
                                    class="flex-1 text-sm py-1.5 rounded-md border border-red-300 text-red-600 hover:bg-red-50">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    <div v-if="informasiProdi.length === 0" class="col-span-3 text-center py-16 text-gray-400">
                        <i class="fas fa-graduation-cap text-5xl mb-3"></i>
                        <p>Belum ada informasi prodi. Klik "Tambah Prodi" untuk mulai.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" max-width="2xl">
            <div class="p-6 max-h-[85vh] overflow-y-auto">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    {{ isEdit ? 'Edit Informasi Prodi' : 'Tambah Informasi Prodi' }}
                </h2>

                <div class="space-y-4">
                    <!-- Basic Info -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <InputLabel value="Nama Prodi" />
                            <TextInput v-model="form.nama_prodi" class="mt-1 w-full"
                                placeholder="Cth: Teknik Informatika" />
                            <InputError :message="form.errors.nama_prodi" class="mt-1" />
                        </div>
                        <div>
                            <InputLabel value="Jenjang" />
                            <select v-model="form.jenjang"
                                class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Pilih Jenjang</option>
                                <option value="Diploma Tiga">Diploma Tiga</option>
                                <option value="Diploma Empat">Diploma Empat</option>
                                <option value="Sarjana Terapan">Sarjana Terapan</option>
                                <option value="Sarjana">Sarjana (S1)</option>
                                <option value="Magister">Magister (S2)</option>
                            </select>
                        </div>
                        <div>
                            <InputLabel value="Akreditasi" />
                            <select v-model="form.akreditasi"
                                class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Pilih Akreditasi</option>
                                <option v-for="a in akreditasiOptions" :key="a" :value="a">{{ a }}</option>
                            </select>
                        </div>
                        <div>
                            <InputLabel value="Fakultas" />
                            <TextInput v-model="form.fakultas" class="mt-1 w-full"
                                placeholder="Cth: Sains & Teknologi" />
                        </div>
                    </div>

                    <!-- Foto -->
                    <div>
                        <InputLabel value="Foto Prodi" />
                        <input type="file" accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                            @change="form.foto = $event.target.files[0]" />
                        <InputError :message="form.errors.foto" class="mt-1" />
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <InputLabel value="Deskripsi" />
                        <textarea v-model="form.deskripsi" rows="3"
                            class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            placeholder="Deskripsi singkat program studi..."></textarea>
                    </div>

                    <!-- Prospek Karir -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <InputLabel value="Prospek Karir" />
                            <button type="button" @click="addProspek"
                                class="text-xs text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-plus mr-1"></i> Tambah
                            </button>
                        </div>
                        <div v-for="(p, i) in form.prospek_karir" :key="i"
                            class="border rounded-lg p-3 mb-2 bg-gray-50 space-y-2">
                            <div class="flex gap-2">
                                <TextInput v-model="p.judul" class="flex-1 text-sm" placeholder="Judul karir" />
                                <button type="button" @click="removeProspek(i)" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <textarea v-model="p.deskripsi" rows="2"
                                class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Deskripsi karir..."></textarea>
                        </div>
                        <p v-if="form.prospek_karir.length === 0" class="text-xs text-gray-400">Belum ada prospek karir.
                        </p>
                    </div>

                    <!-- Keunggulan -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <InputLabel value="Keunggulan Program" />
                            <button type="button" @click="addKeunggulan"
                                class="text-xs text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-plus mr-1"></i> Tambah
                            </button>
                        </div>
                        <div v-for="(k, i) in form.keunggulan" :key="i"
                            class="border rounded-lg p-3 mb-2 bg-gray-50 space-y-2">
                            <div class="flex gap-2">
                                <TextInput v-model="k.judul" class="flex-1 text-sm" placeholder="Judul keunggulan" />
                                <button type="button" @click="removeKeunggulan(i)"
                                    class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <textarea v-model="k.deskripsi" rows="2"
                                class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Deskripsi keunggulan..."></textarea>
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <InputLabel value="Fasilitas" />
                            <button type="button" @click="addFasilitas"
                                class="text-xs text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-plus mr-1"></i> Tambah
                            </button>
                        </div>
                        <div v-for="(f, i) in form.fasilitas" :key="i" class="flex gap-2 mb-2">
                            <TextInput v-model="form.fasilitas[i]" class="flex-1 text-sm"
                                placeholder="Cth: Lab Komputer" />
                            <button type="button" @click="removeFasilitas(i)" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="is_active" v-model="form.is_active"
                            class="rounded border-gray-300 text-indigo-600" />
                        <InputLabel for="is_active" value="Tampilkan di halaman publik" />
                    </div>
                </div>

                <div class="flex gap-2 mt-6">
                    <PrimaryButton @click="submit" :disabled="form.processing">
                        {{ isEdit ? 'Simpan Perubahan' : 'Tambah' }}
                    </PrimaryButton>
                    <SecondaryButton @click="closeModal">Batal</SecondaryButton>
                </div>
            </div>
        </Modal>

        <!-- Delete Modal -->
        <Modal :show="showDeleteModal" @close="showDeleteModal = false">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Hapus Informasi Prodi</h2>
                <p class="mt-2 text-sm text-gray-600">Yakin ingin menghapus data ini? Tindakan tidak dapat dibatalkan.
                </p>
                <div class="flex gap-2 mt-6">
                    <button @click="doDelete"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">Hapus</button>
                    <SecondaryButton @click="showDeleteModal = false">Batal</SecondaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
