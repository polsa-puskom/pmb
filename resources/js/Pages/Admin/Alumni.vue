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
    alumni: { type: Array, default: () => [] },
});

const showModal = ref(false);
const isEdit = ref(false);
const editId = ref(null);
const showDeleteModal = ref(false);
const deleteId = ref(null);

const form = useForm({
    nama: '',
    prodi: '',
    tahun_lulus: '',
    karir: '',
    perusahaan: '',
    testimoni: '',
    is_active: true,
    foto: null,
});

const openCreate = () => {
    form.reset();
    form.is_active = true;
    isEdit.value = false;
    editId.value = null;
    showModal.value = true;
};

const openEdit = (item) => {
    form.nama = item.nama;
    form.prodi = item.prodi || '';
    form.tahun_lulus = item.tahun_lulus || '';
    form.karir = item.karir || '';
    form.perusahaan = item.perusahaan || '';
    form.testimoni = item.testimoni || '';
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
    const routeName = isEdit.value
        ? route('admin.alumni.update', editId.value)
        : route('admin.alumni.store');
    form.post(routeName, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => closeModal(),
    });
};

const confirmDelete = (id) => {
    deleteId.value = id;
    showDeleteModal.value = true;
};

const doDelete = () => {
    form.delete(route('admin.alumni.destroy', deleteId.value), {
        preserveScroll: true,
        onSuccess: () => { showDeleteModal.value = false; deleteId.value = null; },
    });
};
</script>

<template>
    <Head title="Alumni" />
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto">
            <div class="shadow-md sm:shadow-lg p-4 sm:p-8 bg-white">
                <div class="flex items-center justify-between pb-4">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">Data Alumni</h2>
                        <p class="text-sm text-gray-500">Kelola data alumni untuk ditampilkan di halaman depan</p>
                    </div>
                    <PrimaryButton @click="openCreate">
                        <i class="fas fa-plus mr-2"></i> Tambah Alumni
                    </PrimaryButton>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-4 py-3">Foto</th>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Prodi</th>
                                <th class="px-4 py-3">Tahun Lulus</th>
                                <th class="px-4 py-3">Karir / Perusahaan</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in alumni" :key="item.id"
                                class="bg-white border-b hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <img v-if="item.foto_url" :src="item.foto_url"
                                        class="w-12 h-12 rounded-full object-cover border" />
                                    <div v-else
                                        class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ item.nama }}</td>
                                <td class="px-4 py-3">{{ item.prodi || '-' }}</td>
                                <td class="px-4 py-3">{{ item.tahun_lulus || '-' }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium">{{ item.karir || '-' }}</p>
                                    <p class="text-xs text-gray-400">{{ item.perusahaan }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span :class="item.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                                        class="text-xs font-semibold px-2 py-1 rounded-full">
                                        {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 flex gap-2">
                                    <button @click="openEdit(item)" class="text-indigo-600 hover:text-indigo-900">
                                        <i class="fas fa-pencil"></i>
                                    </button>
                                    <button @click="confirmDelete(item.id)" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="alumni.length === 0">
                                <td colspan="7" class="text-center py-12 text-gray-400">
                                    <i class="fas fa-user-tie text-4xl mb-2 block"></i>
                                    Belum ada data alumni.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" max-width="lg">
            <div class="p-6 max-h-[85vh] overflow-y-auto">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    {{ isEdit ? 'Edit Alumni' : 'Tambah Alumni' }}
                </h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <InputLabel value="Nama Lengkap" />
                            <TextInput v-model="form.nama" class="mt-1 w-full" placeholder="Nama alumni" />
                            <InputError :message="form.errors.nama" class="mt-1" />
                        </div>
                        <div>
                            <InputLabel value="Tahun Lulus" />
                            <TextInput v-model="form.tahun_lulus" class="mt-1 w-full" placeholder="Cth: 2023" />
                        </div>
                        <div>
                            <InputLabel value="Program Studi" />
                            <TextInput v-model="form.prodi" class="mt-1 w-full" placeholder="Cth: Teknik Informatika" />
                        </div>
                        <div>
                            <InputLabel value="Karir / Jabatan" />
                            <TextInput v-model="form.karir" class="mt-1 w-full" placeholder="Cth: Software Engineer" />
                        </div>
                        <div class="sm:col-span-2">
                            <InputLabel value="Perusahaan / Instansi" />
                            <TextInput v-model="form.perusahaan" class="mt-1 w-full" placeholder="Cth: PT. Telkom Indonesia" />
                        </div>
                    </div>

                    <div>
                        <InputLabel value="Foto" />
                        <input type="file" accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                            @change="form.foto = $event.target.files[0]" />
                        <InputError :message="form.errors.foto" class="mt-1" />
                    </div>

                    <div>
                        <InputLabel value="Testimoni" />
                        <textarea v-model="form.testimoni" rows="3"
                            class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            placeholder="Cerita singkat dari alumni..."></textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="is_active" v-model="form.is_active"
                            class="rounded border-gray-300 text-indigo-600" />
                        <InputLabel for="is_active" value="Tampilkan di halaman publik" />
                    </div>
                </div>

                <div class="flex gap-2 mt-6">
                    <PrimaryButton @click="submit" :disabled="form.processing">
                        {{ isEdit ? 'Simpan' : 'Tambah' }}
                    </PrimaryButton>
                    <SecondaryButton @click="closeModal">Batal</SecondaryButton>
                </div>
            </div>
        </Modal>

        <!-- Delete Modal -->
        <Modal :show="showDeleteModal" @close="showDeleteModal = false">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Hapus Alumni</h2>
                <p class="mt-2 text-sm text-gray-600">Yakin ingin menghapus data ini?</p>
                <div class="flex gap-2 mt-6">
                    <button @click="doDelete"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">Hapus</button>
                    <SecondaryButton @click="showDeleteModal = false">Batal</SecondaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
