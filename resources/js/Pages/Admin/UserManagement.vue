<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Modal from "@/Components/Modal.vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import { ref, watch } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import InputLabel from "@/Components/InputLabel.vue";
import InputError from "@/Components/InputError.vue";

const props = defineProps({
    users: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const searchForm = useForm({
    search: props.filters.search || "",
    role: props.filters.role || "",
});

const passwordForm = useForm({
    password: "",
    password_confirmation: "",
});

const dialogResetPassword = ref(false);
const selectedUser = ref(null);

const search = () => {
    router.get(
        route("admin.user-management.index"),
        {
            search: searchForm.search,
            role: searchForm.role,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

watch(
    () => searchForm.search,
    () => {
        if (searchForm.search === "") {
            search();
        }
    }
);

watch(
    () => searchForm.role,
    () => {
        search();
    }
);

const openResetPasswordDialog = (user) => {
    selectedUser.value = user;
    dialogResetPassword.value = true;
    passwordForm.reset();
};

const resetPassword = () => {
    passwordForm.post(
        route("admin.user-management.reset-password", selectedUser.value.id),
        {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
            },
        }
    );
};

const closeModal = () => {
    dialogResetPassword.value = false;
    selectedUser.value = null;
    passwordForm.reset();
};

const dialogDeleteUser = ref(false);
const userToDelete = ref(null);

const dialogChangePath = ref(false);
const userToChangePath = ref(null);
const changePathForm = useForm({ registration_path: 'regular' });

const openChangePathDialog = (user) => {
    userToChangePath.value = user;
    changePathForm.registration_path = user.registration_path ?? 'regular';
    dialogChangePath.value = true;
};

const closeChangePathModal = () => {
    dialogChangePath.value = false;
    userToChangePath.value = null;
    changePathForm.reset();
};

const savePath = () => {
    changePathForm.patch(route('admin.user-management.update-path', userToChangePath.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            userToChangePath.value.registration_path = changePathForm.registration_path;
            closeChangePathModal();
        },
    });
};

const openDeleteDialog = (user) => {
    userToDelete.value = user;
    dialogDeleteUser.value = true;
};

const closeDeleteModal = () => {
    dialogDeleteUser.value = false;
    userToDelete.value = null;
};

const deleteUser = () => {
    router.delete(route("admin.user-management.destroy", userToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => closeDeleteModal(),
    });
};

const getRoleBadgeClass = (role) => {
    const classes = {
        admin: "bg-red-100 text-red-800",
        panitia: "bg-blue-100 text-blue-800",
        keuangan: "bg-green-100 text-green-800",
        user: "bg-gray-100 text-gray-800",
    };
    return classes[role] || "bg-gray-100 text-gray-800";
};

const getUserRoles = (user) => {
    if (!user.roles) return ['user'];
    if (Array.isArray(user.roles)) return user.roles;
    if (typeof user.roles === 'string') {
        try {
            return JSON.parse(user.roles);
        } catch {
            return ['user'];
        }
    }
    return ['user'];
};
</script>

<template>

    <Head title="Manajemen User" />
    <AuthenticatedLayout>
        <div>
            <div class="max-w-7xl mx-auto">
                <div class="shadow-md sm:shadow-lg p-4 sm:p-8 bg-white">
                    <div class="pb-4">
                        <header class="mb-4">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                Manajemen User
                            </h2>
                            <p class="text-sm text-gray-600 mt-1">
                                Pantau dan kelola password user
                            </p>
                        </header>

                        <!-- Search and Filter -->
                        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                            <div class="flex-1 w-full">
                                <TextInput v-model="searchForm.search" type="text" class="w-full"
                                    placeholder="Cari nama atau email..." @keyup.enter="search" />
                            </div>
                            <div class="w-full sm:w-48">
                                <select v-model="searchForm.role"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Semua Role</option>
                                    <option value="admin">Admin</option>
                                    <option value="panitia">Panitia</option>
                                    <option value="keuangan">Keuangan</option>
                                    <option value="user">User</option>
                                </select>
                            </div>
                            <PrimaryButton @click="search">
                                <i class="fas fa-search mr-2"></i>
                                Cari
                            </PrimaryButton>
                        </div>
                    </div>

                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Nama</th>
                                    <th scope="col" class="px-6 py-3">Email</th>
                                    <th scope="col" class="px-6 py-3">Role</th>
                                    <th scope="col" class="px-6 py-3">Jalur</th>
                                    <th scope="col" class="px-6 py-3">Terdaftar</th>
                                    <th scope="col" class="px-6 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="user in users.data" :key="user.id"
                                    class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <th scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ user.name }}
                                    </th>
                                    <td class="px-6 py-4">
                                        {{ user.email }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span v-for="(role, index) in getUserRoles(user)" :key="index"
                                            :class="getRoleBadgeClass(role)"
                                            class="px-2 py-1 text-xs font-semibold rounded-full mr-1">
                                            {{ role }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700 capitalize">
                                            {{ user.registration_path ?? 'regular' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ new Date(user.created_at).toLocaleDateString("id-ID") }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <button @click="openResetPasswordDialog(user)"
                                                class="text-indigo-600 hover:text-indigo-900" title="Reset Password">
                                                <i class="fa-solid fa-key"></i>
                                                Reset Password
                                            </button>
                                            <button @click="openChangePathDialog(user)"
                                                class="text-yellow-600 hover:text-yellow-900" title="Ubah Jalur">
                                                <i class="fa-solid fa-route"></i>
                                                Ubah Jalur
                                            </button>
                                            <button @click="openDeleteDialog(user)"
                                                class="text-red-600 hover:text-red-900" title="Hapus User">
                                                <i class="fa-solid fa-trash"></i>
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="users.links.length > 3" class="flex justify-center mt-4 space-x-1">
                        <component :is="link.url ? 'a' : 'span'" v-for="(link, index) in users.links" :key="index"
                            :href="link.url" @click.prevent="link.url && router.visit(link.url)" :class="[
                                'px-3 py-2 text-sm rounded',
                                link.active
                                    ? 'bg-indigo-600 text-white'
                                    : 'bg-white text-gray-700 hover:bg-gray-100',
                                !link.url && 'opacity-50 cursor-not-allowed',
                            ]" v-html="link.label" />
                    </div>
                </div>
            </div>

            <!-- Reset Password Modal -->
            <Modal :show="dialogResetPassword" @close="closeModal">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        Reset Password
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Reset password untuk:
                        <strong>{{ selectedUser?.name }}</strong>
                    </p>

                    <div class="mt-6 space-y-4">
                        <div>
                            <InputLabel for="password" value="Password Baru" />
                            <TextInput id="password" v-model="passwordForm.password" type="password"
                                class="mt-1 block w-full" placeholder="Minimal 8 karakter" />
                            <InputError :message="passwordForm.errors.password" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="password_confirmation" value="Konfirmasi Password" />
                            <TextInput id="password_confirmation" v-model="passwordForm.password_confirmation"
                                type="password" class="mt-1 block w-full" placeholder="Ulangi password" />
                            <InputError :message="passwordForm.errors.password_confirmation" class="mt-2" />
                        </div>

                        <div class="flex gap-2 mt-6">
                            <PrimaryButton @click="resetPassword" :disabled="passwordForm.processing">
                                Reset Password
                            </PrimaryButton>
                            <SecondaryButton @click="closeModal">
                                Batal
                            </SecondaryButton>
                        </div>
                    </div>
                </div>
            </Modal>
            <!-- Delete User Modal -->
            <Modal :show="dialogDeleteUser" @close="closeDeleteModal">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900">
                        Hapus User
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Yakin ingin menghapus user <strong>{{ userToDelete?.name }}</strong>? Tindakan ini tidak dapat
                        dibatalkan.
                    </p>
                    <div class="flex gap-2 mt-6">
                        <button @click="deleteUser"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">
                            Hapus
                        </button>
                        <SecondaryButton @click="closeDeleteModal">
                            Batal
                        </SecondaryButton>
                    </div>
                </div>
            </Modal>

            <!-- Ubah Jalur Modal -->
            <Modal :show="dialogChangePath" @close="closeChangePathModal">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900">Ubah Jalur Pendaftaran</h2>
                    <p class="mt-1 text-sm text-gray-600">User: <strong>{{ userToChangePath?.name }}</strong></p>
                    <div class="mt-4">
                        <InputLabel value="Pilih Jalur" />
                        <select v-model="changePathForm.registration_path"
                            class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="regular">Reguler</option>
                            <option value="prestasi">Prestasi</option>
                            <option value="scholarship">Beasiswa</option>
                            <option value="karyawan">Kelas Karyawan</option>
                        </select>
                        <InputError :message="changePathForm.errors.registration_path" class="mt-1" />
                    </div>
                    <div class="flex gap-2 mt-6">
                        <PrimaryButton @click="savePath" :disabled="changePathForm.processing">Simpan</PrimaryButton>
                        <SecondaryButton @click="closeChangePathModal">Batal</SecondaryButton>
                    </div>
                </div>
            </Modal>
        </div>
    </AuthenticatedLayout>
</template>
