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
    jalurList: { type: Array, default: () => [] },
});

const showModal = ref(false);
const isEdit = ref(false);
const editId = ref(null);
const showDeleteModal = ref(false);
const deleteId = ref(null);

const warnaOptions = [
    { label: 'Biru', value: 'from-blue-500 to-blue-700' },
    { label: 'Oranye', value: 'from-orange-500 to-red-600' },
    { label: 'Hijau', value: 'from-green-500 to-emerald-700' },
    { label: 'Ungu', value: 'from-purple-500 to-purple-700' },
    { label: 'Merah', value: 'from-red-500 to-red-700' },
    { label: 'Indigo', value: 'from-indigo-500 to-indigo-700' },
];

const form = useForm({
    nama: '',
    slug: '',
    warna: 'from-blue-500 to-blue-700',
    deskripsi: '',
    persyaratan: [],
    is_active: true,
    urutan: 0,
});

const openCreate = () => {
    form.reset();
    form.persyaratan = [];
    form.is_active = true;
    form.warna = 'from-blue-500 to-blue-700';
    isEdit.value = false;
    editId.value = null;
    showModal.value = true;
};

const openEdit = (item) => {
    form.nama = item.nama;
    form.slug = item.slug;
    form.warna = item.warna;
    form.deskripsi = item.deskripsi || '';
    form.persyaratan = item.persyaratan ? [...item.persyaratan] : [];
    form.is_active = item.is_active;
    form.urutan = item.urutan;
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
        form.patch(route('admin.jalur-pendaftaran.update', editId.value), {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('admin.jalur-pendaftaran.store'), {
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
    form.delete(route('admin.jalur-pendaftaran.destroy', deleteId.value), {
        preserveScroll: true,
        onSuccess: () => { showDeleteModal.value = false; deleteId.value = null; },
    });
};

const addPersyaratan = () => form.persyaratan.push('');
const removePersyaratan = (i) => form.persyaratan.splice(i, 1);
</script>

<template>
    <Head title="Jalur Pendaftaran" />
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto">
            <div class="shadow-md sm:shadow-lg p-4 sm:p-8 bg-white">
                <div class="flex items-center justify-between pb-4">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">Jalur Pendaftaran</h2>
                        <p class="text-sm text-gray-500">Kelola jalur pendaftaran yang tampil di halaman publik</p>
                    </div>
                    <PrimaryButton @click="openCreate">
                        <i class="fas fa-plus mr-2"></i> Tambah Jalur
                    </PrimaryButton>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div v-for="item in jalurList" :key="item.id"
                        class="border rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div :class="`h-28 bg-gradient-to-br ${item.warna} relative p-4`">
                            <h3 class="text-white font-bold text-lg">{{ item.nama }}</h3>
                            <p class="text-white/80 text-xs mt-1">{{ item.deskripsi }}</p>
                            <span class="absolute top-2 right-2 text-xs font-semibold px-2 py-1 rounded-full"
                                :class="item.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
                                {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-gray-400 mb-1">Slug: <span class="font-mono">{{ item.slug }}</span></p>
                            <ul class="text-sm text-gray-600 space-y-1 mb-3">
                                <li v-for="(p, i) in (item.persyaratan || [])" :key="i" class="flex items-center gap-1">
                                    <i class="fas fa-check text-green-500 text-xs"></i> {{ p }}
                                </li>
                            </ul>
                            <div class="flex gap-2">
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
                    <div v-if="jalurList.length === 0" class="col-span-4 text-center py-16 text-gray-400">
                        <i class="fas fa-road text-5xl mb-3"></i>
                        <p>Belum ada jalur pendaftaran. Klik "Tambah Jalur" untuk mulai.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" max-width="lg">
            <div class="p-6 max-h-[85vh] overflow-y-auto">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    {{ isEdit ? 'Edit Jalur Pendaftaran' : 'Tambah Jalur Pendaftaran' }}
                </h2>
                <div class="space-y-4">
                    <div>
                        <InputLabel value="Nama Jalur" />
                        <TextInput v-model="form.nama" class="mt-1 w-full" placeholder="Cth: Kelas Karyawan" />
                        <InputError :message="form.errors.nama" class="mt-1" />
                    </div>
                    <div>
                        <InputLabel value="Slug (path registrasi)" />
                        <TextInput v-model="form.slug" class="mt-1 w-full" placeholder="Cth: karyawan" />
                        <p class="text-xs text-gray-400 mt-1">MOHON UNTUK PATH TIDAK USAH DIOTAK ATIK</p>
                        <InputError :message="form.errors.slug" class="mt-1" />
                    </div>
                    <div>
                        <InputLabel value="Warna Card" />
                        <select v-model="form.warna"
                            class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option v-for="w in warnaOptions" :key="w.value" :value="w.value">{{ w.label }}</option>
                        </select>
                    </div>
                    <div>
                        <InputLabel value="Deskripsi" />
                        <textarea v-model="form.deskripsi" rows="2"
                            class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            placeholder="Deskripsi singkat jalur pendaftaran..."></textarea>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <InputLabel value="Persyaratan" />
                            <button type="button" @click="addPersyaratan"
                                class="text-xs text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-plus mr-1"></i> Tambah
                            </button>
                        </div>
                        <div v-for="(p, i) in form.persyaratan" :key="i" class="flex gap-2 mb-2">
                            <TextInput v-model="form.persyaratan[i]" class="flex-1 text-sm"
                                placeholder="Cth: Tes Akademik" />
                            <button type="button" @click="removePersyaratan(i)" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <p v-if="form.persyaratan.length === 0" class="text-xs text-gray-400">Belum ada persyaratan.</p>
                    </div>
                    <div>
                        <InputLabel value="Urutan Tampil" />
                        <TextInput v-model="form.urutan" type="number" class="mt-1 w-full" />
                    </div>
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
                <h2 class="text-lg font-medium text-gray-900">Hapus Jalur Pendaftaran</h2>
                <p class="mt-2 text-sm text-gray-600">Yakin ingin menghapus jalur ini? Tindakan tidak dapat dibatalkan.</p>
                <div class="flex gap-2 mt-6">
                    <button @click="doDelete"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">Hapus</button>
                    <SecondaryButton @click="showDeleteModal = false">Batal</SecondaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
