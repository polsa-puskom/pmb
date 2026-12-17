<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Modal from "@/Components/Modal.vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import { onMounted, ref } from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import InputError from "@/Components/InputError.vue";
import Combobox from "@/Components/Combobox.vue";
import TextareaInput from "@/Components/TextareaInput.vue";
import Grid from "@/Components/Grid.vue";
import Display from "@/Components/Display.vue";

const props = defineProps({
    payment: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    status: "", // approved, pending, rejected
    note: "",
});

const dialogIndex = ref(null); // 0 = create, 1 = edit, 2 = delete
const dialog = ref(false);
const dialogItem = ref(null);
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

const open = (index, item = null) => {
    console.log('Opening dialog:', index, item); // Debug log
    dialogIndex.value = index;
    dialogItem.value = item;
    dialog.value = true;
    if (index == 1) {
        form.status = item.status || '';
        form.note = item.note || '';
    }
    // Reset form errors
    form.clearErrors();
};

const close = () => {
    dialog.value = false;
    dialogIndex.value = null;
    dialogItem.value = null;
    isZoomed.value = false;
    isDoubleZoomed.value = false;
    form.reset();
    form.clearErrors();
};

const save = () => {
    if (dialogIndex.value == 0) {
        // create
        // form.post(route("admin.payment.store"));
    } else if (dialogIndex.value == 1) {
        // edit
        form.patch(route("admin.payment.update", dialogItem.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                close();
                // Force page reload to ensure fresh data
                window.location.reload();
            },
            onError: (errors) => {
                console.error('Payment update error:', errors);
                // Don't close dialog on error so admin can fix issues
            },
            onFinish: () => {
                // Reset form only on success, handled in onSuccess
            }
        });
    } else if (dialogIndex.value == 2) {
        // delete
        form.delete(route("admin.payment.destroy", dialogItem.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                close();
                window.location.reload();
            },
            onError: (errors) => {
                console.error('Payment delete error:', errors);
            }
        });
    }
};

onMounted(() => {
    // Component mounted successfully
});
</script>

<template>

    <Head title="Pembayaran" />
    <AuthenticatedLayout>
        <div>
            <div class="max-w-7xl mx-auto">
                <div class="shadow-md sm:shadow-lg p-4 sm:p-8 bg-white">
                    <div
                        class="flex flex-column sm:flex-row flex-wrap space-y-4 sm:space-y-0 items-center justify-between pb-4">
                        <header>
                            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                Kelola Pembayaran
                            </h2>
                        </header>

                    </div>

                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Bank</th>

                                    <th scope="col" class="px-6 py-3">
                                        Nama Rekening
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Nomor Rekening
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Kode Pembayaran
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Jumlah
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Tanggal
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Status
                                    </th>
                                    <th scope="col" class="relative px-6 py-3">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600"
                                    v-for="item in payment?.data || []" :key="item.id">
                                    <th scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ item.bank || '-' }}
                                    </th>
                                    <td class="px-6 py-4 truncate">
                                        {{ item.account_name || '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ item.account_number || '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ item.code || '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{
                                            item.amount ? new Intl.NumberFormat("id-ID", {
                                                style: "currency",
                                                currency: "IDR",
                                            }).format(item.amount) : 'Rp 0'
                                        }}
                                    </td>
                                    <td class="px-6 py-4 truncate">
                                        {{ item.date || '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <i class="fas fa-circle" :class="{
                                            'text-green-500':
                                                item.status == 'approved',
                                            'text-yellow-500':
                                                item.status == 'pending',
                                            'text-red-500':
                                                item.status == 'rejected',
                                        }">
                                        </i>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <button 
                                                type="button"
                                                @click.prevent="open(1, item)"
                                                class="text-indigo-600 hover:text-indigo-900 p-1 rounded"
                                                :disabled="form.processing"
                                                title="Edit pembayaran">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <button 
                                                type="button"
                                                @click.prevent="open(2, item)" 
                                                class="text-red-600 hover:text-red-900 p-1 rounded"
                                                :disabled="form.processing"
                                                title="Hapus pembayaran">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="py-1 px-4">
                        <nav class="flex items-center space-x-1">
                            <button
                                class="min-w-[40px] flex justify-center items-center text-gray-800 hover:bg-gray-100 py-2.5 text-sm rounded-full disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10"
                                :class="{
                                    'cursor-not-allowed opacity-50':
                                        link.active || !link.url,
                                }" v-for="link in payment.links" :key="link.label" :href="link.url || ''"
                                :disabled="link.active" @click.prevent="router.visit(link.url)">
                                <span v-html="link.label" class="truncate">
                                </span>
                            </button>
                        </nav>
                    </div>
                </div>
            </div>
            <Modal :show="dialog" @close="close()">
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{
                            dialogIndex == 0
                                ? "Create"
                                : dialogIndex == 1
                                    ? "Kelola Pembayaran"
                                    : "Hapus Pembayaran"
                        }}
                    </h2>

                    <div class="mt-6 grid grid-cols-1 gap-4" v-if="dialogIndex != 2">
                        <div class="col-span-1">
                            <div class="w-full">
                                <div class="relative group cursor-zoom-in overflow-hidden rounded border" v-if="dialogItem?.image" @click="toggleZoom">
                                    <img :src="dialogItem?.image"
                                        :alt="`Bukti pembayaran dari ${dialogItem?.user || 'user'}`"
                                        class="w-full max-h-96 object-contain transition duration-300 group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-25 flex items-center justify-center transition duration-300">
                                        <span class="text-white bg-black bg-opacity-65 px-3 py-1.5 rounded-full text-xs font-medium opacity-0 group-hover:opacity-100 transition duration-300">
                                            <i class="fa-solid fa-magnifying-glass-plus mr-1.5"></i> Klik untuk Perbesar
                                        </span>
                                    </div>
                                </div>
                                <div v-else
                                    class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-500">
                                    Tidak ada bukti pembayaran
                                </div>
                            </div>
                        </div>

                        <Grid col="3" class="mt-4 mb-6">
                            <Display label="Pilihan Prodi" :value="dialogItem?.prodi?.nama_prodi || '-'" />

                            <Display label="Jumlah" :value="dialogItem?.amount ? new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                            }).format(dialogItem.amount) : 'Rp 0'" />

                            <Display label="Kode Pembayaran" :value="dialogItem?.code || '-'" />

                            <Display label="Tipe Pembayaran"
                                :value="dialogItem?.type_payment == 'registration' ? 'Registrasi' : 'Pendaftaran'" />
                        </Grid>

                        <!-- Rincian Biaya berdasarkan tipe pembayaran -->
                        <div class="mt-4 p-4 bg-gray-50 rounded-lg" v-if="dialogItem">
                            <h3 class="font-semibold text-gray-900 mb-2">
                                Rincian Biaya {{ dialogItem.type_payment == 'registration' ? 'Registrasi' :
                                'Pendaftaran' }}
                            </h3>

                            <div v-if="dialogItem.type_payment == 'registration'">
                                <!-- Biaya Registrasi - data dari WhatsApp/peserta -->
                                <div class="text-sm text-gray-600">
                                    <p>Biaya yang dikirim peserta via WhatsApp:</p>
                                    <p class="font-medium">{{ dialogItem.amount ? new Intl.NumberFormat('id-ID', {
                                        style: 'currency',
                                        currency: 'IDR',
                                    }).format(dialogItem.amount) : 'Rp 0' }}</p>
                                </div>
                            </div>

                            <div v-else>
                                <!-- Biaya Pendaftaran - biaya standar -->
                                <div class="text-sm text-gray-600">
                                    <p>Biaya Pendaftaran Standar:</p>
                                    <p class="font-medium">{{ dialogItem.amount ? new Intl.NumberFormat('id-ID', {
                                        style: 'currency',
                                        currency: 'IDR',
                                    }).format(dialogItem.amount) : 'Rp 0' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-1">
                            <InputLabel for="status">Status</InputLabel>
                            <Combobox v-model="form.status" id="status" class="mt-1 block w-full" :option-value="[
                                { value: 'approved', text: 'Approved' },
                                { value: 'pending', text: 'Pending' },
                                { value: 'rejected', text: 'Rejected' },
                            ]" />
                            <InputError :message="form.errors.status"></InputError>
                        </div>

                        <div class="col-span-1">
                            <InputLabel for="note">Catatan</InputLabel>
                            <TextareaInput v-model="form.note" id="note" class="mt-1 block w-full" />
                            <InputError :message="form.errors.note"></InputError>
                        </div>
                    </div>
                    <div v-else>
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Anda yakin ingin menghapus pembayaran ini?
                        </h2>
                    </div>
                    <div class="mt-6">
                        <PrimaryButton 
                            @click="save()" 
                            :disabled="form.processing"
                            :class="{ 'opacity-25': form.processing }">
                            <span v-if="form.processing">Processing...</span>
                            <span v-else>
                                {{
                                    dialogIndex == 0
                                        ? "Create"
                                        : dialogIndex == 1
                                            ? "Edit"
                                            : "Delete"
                                }}
                            </span>
                        </PrimaryButton>
                        <SecondaryButton @click="close" class="ml-2" :disabled="form.processing">
                            Cancel
                        </SecondaryButton>
                    </div>
                </div>
            </Modal>

            <!-- Fullscreen Image Zoom Overlay -->
            <div 
                v-if="isZoomed" 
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
                        :src="dialogItem?.image" 
                        class="transition-all duration-200"
                        :class="isDoubleZoomed ? 'max-w-none max-h-none w-[150%] sm:w-[120%] md:w-[100%] lg:w-[80%] cursor-zoom-out' : 'max-w-[95vw] max-h-[95vh] object-contain cursor-zoom-in'"
                        @click.stop="toggleDoubleZoom"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
