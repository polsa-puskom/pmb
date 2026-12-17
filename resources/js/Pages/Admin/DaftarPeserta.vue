<script setup>
import SearchForm from "@/Components/SearchForm.vue";
import FilterDropdown from "@/Components/FilterDropdown.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router } from "@inertiajs/vue3";
import axios from "axios";
import {
    Chart,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
} from "chart.js";
import { computed, ref, watch } from "vue";
import JSZip from 'jszip';
import { saveAs } from 'file-saver';

// Inisialisasi Chart.js
Chart.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend);

// Definisi props dari Inertia
const props = defineProps({
    peserta: {
        type: Array
    },
    wave: {
        type: Object
    }
});

// State untuk modal detail
const isDetailModalOpen = ref(false);
const selectedPeserta = ref(null);
const isLoadingDetail = ref(false);
const isZipping = ref(false);

// --- FUNGSI-FUNGSI ---

/**
 * Menampilkan modal detail dan mengambil data lengkap peserta dari server.
 * @param {number} pesertaId - ID dari peserta yang akan ditampilkan.
 */
const showDetail = (pesertaId) => {
    isLoadingDetail.value = true;
    isDetailModalOpen.value = true;
    selectedPeserta.value = null;

    axios.get(`/admin/daftar-peserta/${pesertaId}`)
        .then(response => {
            selectedPeserta.value = response.data;
        })
        .catch(error => {
            console.error("Gagal mengambil data detail:", error);
            alert('Gagal memuat data detail peserta.');
            isDetailModalOpen.value = false;
        })
        .finally(() => {
            isLoadingDetail.value = false;
        });
};

/**
 * Menutup modal detail.
 */
const closeDetailModal = () => {
    isDetailModalOpen.value = false;
    selectedPeserta.value = null;
};

const downloadAllFilesAsZip = async () => {
    if (!selectedPeserta.value || !selectedPeserta.value.get_form) return;

    isZipping.value = true;
    const zip = new JSZip();
    const form = selectedPeserta.value.get_form;
    const namaPeserta = selectedPeserta.value.name.replace(/\s+/g, '_'); // Ganti spasi dengan underscore untuk nama file

    // Daftar file yang akan diunduh
    const fileMetas = [
        { url: form.ktp_url, name: 'KTP' },
        { url: form.ijazah_url, name: 'Ijazah' },
        { url: form.kk_url, name: 'Kartu_Keluarga' },
        { url: form.foto_url, name: 'Foto' }
    ];

    const promises = fileMetas
        .filter(file => file.url) // Hanya proses file yang memiliki URL
        .map(fileMeta => {
            // Mengambil setiap file sebagai blob
            return fetch(fileMeta.url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Gagal mengunduh ${fileMeta.name} dari ${fileMeta.url}`);
                    }
                    return response.blob();
                })
                .then(blob => {
                    // Menentukan ekstensi file dari URL
                    const urlParts = fileMeta.url.split('?')[0].split('.');
                    const extension = urlParts[urlParts.length - 1] || 'jpg';
                    // Menambahkan file ke dalam objek zip
                    zip.file(`${fileMeta.name}_${namaPeserta}.${extension}`, blob);
                })
                .catch(error => {
                    console.error(error);
                    // Anda bisa menambahkan notifikasi error kepada pengguna di sini
                });
        });

    try {
        // Menunggu semua proses fetch dan penambahan ke zip selesai
        await Promise.all(promises);

        if (Object.keys(zip.files).length > 0) {
            // Menghasilkan file zip dalam bentuk blob
            const content = await zip.generateAsync({ type: 'blob' });
            // Memicu unduhan menggunakan FileSaver.js
            saveAs(content, `Berkas_${namaPeserta}.zip`);
        } else {
            alert('Tidak ada berkas yang bisa diunduh.');
        }

    } catch (error) {
        console.error("Gagal membuat file zip:", error);
        alert('Terjadi kesalahan saat membuat file zip.');
    } finally {
        isZipping.value = false; // Selesaikan state loading
    }
};


/**
 * Menghapus data peserta berdasarkan ID.
 * @param {number} id - ID dari peserta yang akan dihapus.
 */
const deleteData = (id) => {
    if (confirm("Apakah Anda yakin ingin menghapus data peserta ini?")) {
        router.delete(`/admin/daftar-peserta/${id}`, {
            preserveScroll: true,
            onSuccess: () => {
                // Mungkin bisa ditambahkan notifikasi sukses
            },
            onError: (errors) => {
                alert('Gagal menghapus data. Pastikan tidak ada data terkait lain.');
                console.error('Error:', errors);
            }
        });
    }
};

// --- Logika Filter dan Pencarian ---
const searchFilter = ref('');
const tahunAkademikFilter = ref([]);
const gelombangFilter = ref([]);
const prodiFilter = ref([]);
const kelasFilter = ref([]);
const dataDiriFilter = ref('');


// State untuk export per prodi
const selectedProdiForExport = ref('');
const selectedExportFormat = ref('excel');
const showExportModal = ref(false);

// Computed untuk mendapatkan daftar prodi unik
const availableProdi = computed(() => {
    const prodiSet = new Set();
    props.peserta.forEach(p => {
        let prodiName = '';
        if (p.get_form?.prodi?.nama_prodi) {
            prodiName = p.get_form.prodi.nama_prodi.trim();
        } else if (p.scholarship_applications && p.scholarship_applications[0]?.kip_prodi) {
            prodiName = p.scholarship_applications[0].kip_prodi.trim();
        }

        if (prodiName) {
            prodiSet.add(prodiName);
        }
    });
    return Array.from(prodiSet).sort();
});

// Computed untuk statistik per prodi
const prodiStats = computed(() => {
    const stats = {};
    const normalizedMap = {}; // Map untuk tracking nama yang sudah dinormalisasi

    filterItems.value.forEach(p => {
        let prodiName = p.get_form?.prodi?.nama_prodi ||
            (p.scholarship_applications && p.scholarship_applications[0]?.kip_prodi) ||
            'Tidak Ada Prodi';

        prodiName = prodiName.trim();
        const normalizedKey = prodiName.toUpperCase();

        // Gunakan nama pertama yang ditemukan untuk key yang sama
        if (!normalizedMap[normalizedKey]) {
            normalizedMap[normalizedKey] = prodiName;
        }

        const displayName = normalizedMap[normalizedKey];
        if (!stats[displayName]) {
            stats[displayName] = 0;
        }
        stats[displayName]++;
    });
    return stats;
});

const filterItems = computed(() => {
    let peserta = props.peserta;


    if (tahunAkademikFilter.value.length) {
        peserta = peserta.filter(p => tahunAkademikFilter.value.includes(p.get_form?.wave?.tahun_akademik));
    }
    if (gelombangFilter.value.length) {
        peserta = peserta.filter(p => gelombangFilter.value.includes(p.get_form?.wave?.gelombang));
    }
    if (prodiFilter.value.length) {
        peserta = peserta.filter(p => {
            let prodiName = p.get_form?.prodi?.nama_prodi ||
                (p.scholarship_applications && p.scholarship_applications[0]?.kip_prodi);

            if (prodiName) {
                prodiName = prodiName.trim();
                return prodiFilter.value.some(filterProdi =>
                    filterProdi.trim().toUpperCase() === prodiName.toUpperCase()
                );
            }
            return false;
        });
    }
    if (kelasFilter.value.length) {
        peserta = peserta.filter(p => kelasFilter.value.includes(p.get_form?.kelas?.nama_kelas));
    }
    if (dataDiriFilter.value === 'sudah') {
        peserta = peserta.filter(p => p.get_form?.national_id || p.get_form?.phone_number || p.get_form?.address);
    } else if (dataDiriFilter.value === 'belum') {
        peserta = peserta.filter(p => !p.get_form?.national_id && !p.get_form?.phone_number && !p.get_form?.address);
    }
    if (searchFilter.value !== '') {
        peserta = peserta.filter(p => p.name.toLowerCase().includes(searchFilter.value.toLowerCase()));
    }
    return peserta;
});

const handleSearch = (search) => {
    searchFilter.value = search;
};

const handleCheckbox = (filters) => {
    tahunAkademikFilter.value = filters.tahunAkademik;
    prodiFilter.value = filters.prodi;
    kelasFilter.value = filters.kelas;
    gelombangFilter.value = filters.wave;
    dataDiriFilter.value = filters.dataDiri ?? '';
    currentPage.value = 1;
};

// --- Pagination ---
const currentPage = ref(1);
const perPage = 15;

const totalPages = computed(() => Math.ceil(filterItems.value.length / perPage));

const paginatedItems = computed(() => {
    const start = (currentPage.value - 1) * perPage;
    return filterItems.value.slice(start, start + perPage);
});

const goToPage = (page) => {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
};

// Reset page when filter/search changes
watch(filterItems, () => {
    currentPage.value = 1;
});

/**
 * Mengekspor semua data yang telah difilter ke dalam file Excel.
 */
const exportData = () => {
    performExport(filterItems.value, 'SEMUA_DATA');
};

/**
 * Mengekspor data per prodi ke dalam file Excel atau PDF.
 */
const exportByProdi = () => {
    if (!selectedProdiForExport.value) {
        alert('Silakan pilih prodi terlebih dahulu');
        return;
    }

    const prodiData = filterItems.value.filter(p => {
        const prodiName = p.get_form?.prodi?.nama_prodi ||
            (p.scholarship_applications && p.scholarship_applications[0]?.kip_prodi);
        return prodiName && prodiName.trim().toUpperCase() === selectedProdiForExport.value.trim().toUpperCase();
    });

    if (prodiData.length === 0) {
        alert('Tidak ada data untuk prodi yang dipilih');
        return;
    }

    const prodiName = selectedProdiForExport.value.replace(/\s+/g, '_').toUpperCase();

    if (selectedExportFormat.value === 'pdf') {
        performPdfExport(prodiData, selectedProdiForExport.value);
    } else {
        performExport(prodiData, `PRODI_${prodiName}`);
    }

    showExportModal.value = false;
};

/**
 * Fungsi untuk export PDF (laporan ringkas)
 */
const performPdfExport = (data, prodiName) => {
    if (!data || data.length === 0) {
        alert('Tidak ada data untuk diexport');
        return;
    }



    axios.post('/admin/export-peserta-pdf', {
        filteredData: JSON.parse(JSON.stringify(data)),
        prodiName: prodiName
    }, {
        responseType: 'blob'
    })
        .then(response => {
            if (response.data instanceof Blob) {
                // Check content type
                const contentType = response.headers['content-type'] || '';

                if (contentType.includes('text/html')) {
                    // HTML fallback - open in new window
                    const reader = new FileReader();
                    reader.onload = function () {
                        const newWindow = window.open('', '_blank');
                        newWindow.document.write(reader.result);
                        newWindow.document.close();
                        alert('PDF tidak dapat digenerate, laporan dibuka dalam format HTML. Anda dapat mencetak halaman tersebut sebagai PDF.');
                    };
                    reader.readAsText(response.data);
                } else {
                    // Normal PDF download
                    const url = window.URL.createObjectURL(response.data);
                    const link = document.createElement('a');
                    link.href = url;
                    const sekarang = new Date();
                    const formatted = sekarang.toISOString().slice(0, 19).replace(/[-:T]/g, '_');
                    const prodiFormatted = prodiName.replace(/\s+/g, '_').toUpperCase();
                    link.setAttribute('download', `LAPORAN_${prodiFormatted}_${formatted}.pdf`);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    window.URL.revokeObjectURL(url);
                    alert('Laporan PDF berhasil diunduh!');
                }
            } else {
                throw new Error('Response bukan file yang valid');
            }
        })
        .catch(error => {
            console.error('Error downloading PDF:', error);
            alert('Terjadi kesalahan saat mengunduh PDF: ' + (error.message || 'Unknown error'));
        });
};

/**
 * Fungsi helper untuk melakukan export Excel
 */
const performExport = (data, prefix) => {
    if (!data || data.length === 0) {
        alert('Tidak ada data untuk diexport');
        return;
    }

    axios.post('/admin/export-peserta', {
        filteredData: JSON.parse(JSON.stringify(data))
    }, {
        responseType: 'blob'
    })
        .then(response => {
            // Check if response is actually a blob (successful download)
            if (response.data instanceof Blob) {
                const url = window.URL.createObjectURL(response.data);
                const link = document.createElement('a');
                link.href = url;
                const sekarang = new Date();
                const hari = String(sekarang.getDate()).padStart(2, '0');
                const bulan = String(sekarang.getMonth() + 1).padStart(2, '0');
                const tahun = sekarang.getFullYear();
                const jam = String(sekarang.getHours()).padStart(2, '0');
                const menit = String(sekarang.getMinutes()).padStart(2, '0');
                const detik = String(sekarang.getSeconds()).padStart(2, '0');
                const formatted = `${hari}_${bulan}_${tahun}_${jam}_${menit}_${detik}`;
                link.setAttribute('download', `${prefix}_${formatted}.xlsx`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                // Clean up
                window.URL.revokeObjectURL(url);

                alert('File berhasil diunduh!');
            } else {
                throw new Error('Response bukan file yang valid');
            }
        })
        .catch(error => {
            console.error('Error downloading the file:', error);

            // Try to parse error response
            if (error.response && error.response.data) {
                const reader = new FileReader();
                reader.onload = function () {
                    try {
                        const errorData = JSON.parse(reader.result);
                        alert('Error: ' + (errorData.error || 'Terjadi kesalahan saat mengunduh file'));
                    } catch (e) {
                        alert('Terjadi kesalahan saat mengunduh file');
                    }
                };
                reader.readAsText(error.response.data);
            } else {
                alert('Terjadi kesalahan saat mengunduh file: ' + (error.message || 'Unknown error'));
            }
        });
};

// Fungsi untuk membuka modal export
const openExportModal = () => {
    showExportModal.value = true;
    selectedProdiForExport.value = '';
    selectedExportFormat.value = 'excel';
};

// Fungsi untuk menutup modal export
const closeExportModal = () => {
    showExportModal.value = false;
    selectedProdiForExport.value = '';
    selectedExportFormat.value = 'excel';
};
</script>

<template>

    <Head title="Daftar Peserta" />
    <AuthenticatedLayout>
        <div>
            <div class="max-w-7xl mx-auto">
                <div class="shadow-md sm:shadow-lg p-4 sm:p-8 bg-white">
                    <div
                        class="flex flex-column sm:flex-row flex-wrap space-y-4 sm:space-y-0 items-center justify-between gap-3 pb-4">
                        <header class="flex flex-row items-center">
                            <div>
                                <h2 class="text-lg font-medium text-gray-900">Daftar Peserta</h2>
                                <p class="text-sm text-gray-600">Total: {{ filterItems.length }} mahasiswa</p>
                            </div>
                            <SearchForm @search="handleSearch" />
                        </header>
                        <div class="flex flex-row gap-2 justify-between">
                            <FilterDropdown :items="peserta" @filter="handleCheckbox" />
                            <div class="flex gap-2">
                                <button @click="exportData"
                                    class="flex items-center justify-center py-2 px-4 text-sm font-semibold text-white rounded-md hover:bg-red-700 bg-red-400">
                                    <i class="fas fa-download mr-1"></i>Export Semua
                                </button>
                                <button @click="openExportModal"
                                    class="flex items-center justify-center py-2 px-4 text-sm font-semibold text-white rounded-md hover:bg-green-700 bg-green-500">
                                    <i class="fas fa-filter mr-1"></i>Export Per Prodi
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik Per Prodi -->
                    <div v-if="Object.keys(prodiStats).length > 0" class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-md font-semibold text-gray-800 mb-3">Statistik Per Program Studi</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                            <div v-for="(count, prodi) in prodiStats" :key="prodi"
                                class="bg-white p-3 rounded-md border border-gray-200 hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 truncate" :title="prodi">{{ prodi }}
                                        </p>
                                        <p class="text-lg font-bold text-blue-600">{{ count }} mahasiswa</p>
                                    </div>
                                    <button
                                        @click="selectedProdiForExport = prodi; selectedExportFormat = 'excel'; exportByProdi()"
                                        class="text-green-600 hover:text-green-800 p-1 mr-1"
                                        :title="`Export Excel ${prodi}`">
                                        <i class="fas fa-file-excel text-sm"></i>
                                    </button>
                                    <button
                                        @click="selectedProdiForExport = prodi; selectedExportFormat = 'pdf'; exportByProdi()"
                                        class="text-red-600 hover:text-red-800 p-1" :title="`Export PDF ${prodi}`">
                                        <i class="fas fa-file-pdf text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <!-- Scroll Buttons -->
                        <button @click="$refs.tableWrapper.scrollBy({ left: -300, behavior: 'smooth' })"
                            class="absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-white border border-gray-300 shadow-md rounded-full w-9 h-9 flex items-center justify-center text-gray-600 hover:bg-gray-100 -ml-4">
                            <i class="fas fa-chevron-left text-sm"></i>
                        </button>
                        <div ref="tableWrapper" class="overflow-x-auto scrollbar-thick">
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Nama lengkap</th>
                                        <th scope="col" class="px-6 py-3">Tgl Daftar</th>
                                        <th scope="col" class="px-6 py-3">Tahun Akademik</th>
                                        <th scope="col" class="px-6 py-3">Prodi Pilihan</th>
                                        <th scope="col" class="px-6 py-3">Data Diri</th>
                                        <th scope="col" class="px-6 py-3">Status</th>
                                        <th scope="col" class="px-6 py-3">NIM</th>
                                        <th scope="col" class="px-6 py-3">Email</th>
                                        <th scope="col" class="px-6 py-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="uppercase">
                                    <tr class="bg-white border-b hover:bg-gray-50" v-for="p in paginatedItems"
                                        :key="p.id">
                                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{
                                            p.name }}</th>
                                        <td class="px-6 py-4">
                                            {{ p.created_at ? new Date(p.created_at).toLocaleDateString('id-ID', {
                                                day:
                                                    '2-digit', month: 'short', year: 'numeric'
                                            }) : '-' }}
                                        </td>
                                        <td class="px-6 py-4 capitalize">
                                            {{ p.get_form?.wave?.tahun_akademik ||
                                                (p.scholarship_applications && p.scholarship_applications[0]?.created_at ?
                                                    new Date(p.scholarship_applications[0].created_at).getFullYear() : '') ||
                                                '(Kosong)' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ p.get_form?.prodi?.nama_prodi ||
                                                (p.scholarship_applications && p.scholarship_applications[0]?.kip_prodi) ||
                                                '(Kosong)' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                v-if="p.get_form?.national_id || p.get_form?.phone_number || p.get_form?.address"
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                                <i class="fas fa-check mr-1"></i> Sudah Isi
                                            </span>
                                            <span v-else
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-600">
                                                <i class="fas fa-times mr-1"></i> Belum Isi
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <!-- Status Mahasiswa -->
                                            <span
                                                v-if="p.scholarship_applications && p.scholarship_applications.length > 0 && p.scholarship_applications[0].status === 'approved'"
                                                :class="p.scholarship_applications[0].scholarship.is_kip ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800'"
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                                {{ p.scholarship_applications[0].scholarship.is_kip ? 'Beasiswa KIP' :
                                                    'Beasiswa Reguler' }}
                                            </span>
                                            <span
                                                v-else-if="p.registration_payment && p.registration_payment.status === 'completed'"
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                Mahasiswa Reguler
                                            </span>
                                            <span v-else
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                Belum Lunas
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                v-if="p.nim || (p.scholarship_applications && p.scholarship_applications[0]?.nim)"
                                                class="font-bold text-green-600">
                                                {{ p.nim || (p.scholarship_applications &&
                                                    p.scholarship_applications[0]?.nim) }}
                                            </span>
                                            <span v-else class="text-gray-400 italic">Belum ada</span>
                                        </td>
                                        <td class="px-6 py-4 lowercase">{{ p.email }}</td>
                                        <td class="px-6 py-4 flex gap-3">
                                            <button @click="showDetail(p.id)" class="text-blue-600 hover:text-blue-900"
                                                title="Lihat Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                            <button @click="deleteData(p.id)" class="text-red-600 hover:text-red-900"
                                                title="Hapus Data">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button @click="$refs.tableWrapper.scrollBy({ left: 300, behavior: 'smooth' })"
                            class="absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-white border border-gray-300 shadow-md rounded-full w-9 h-9 flex items-center justify-center text-gray-600 hover:bg-gray-100 -mr-4">
                            <i class="fas fa-chevron-right text-sm"></i>
                        </button>
                    </div>

                    <!-- Pagination -->
                    <div v-if="totalPages > 1" class="flex items-center justify-between mt-4 px-1">
                        <p class="text-sm text-gray-600">
                            Menampilkan {{ (currentPage - 1) * perPage + 1 }}–{{ Math.min(currentPage * perPage,
                                filterItems.length) }} dari {{ filterItems.length }} data
                        </p>
                        <div class="flex items-center gap-1">
                            <button @click="goToPage(currentPage - 1)" :disabled="currentPage === 1"
                                class="px-3 py-2 text-sm rounded border border-gray-300 bg-white hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed">
                                &laquo; Prev
                            </button>
                            <template v-for="page in totalPages" :key="page">
                                <button v-if="page === 1 || page === totalPages || Math.abs(page - currentPage) <= 1"
                                    @click="goToPage(page)"
                                    :class="page === currentPage ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100'"
                                    class="px-3 py-2 text-sm rounded border">
                                    {{ page }}
                                </button>
                                <span v-else-if="Math.abs(page - currentPage) === 2"
                                    class="px-1 text-gray-400">...</span>
                            </template>
                            <button @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages"
                                class="px-3 py-2 text-sm rounded border border-gray-300 bg-white hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed">
                                Next &raquo;
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="isDetailModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60"
            @click.self="closeDetailModal">
            <div class="bg-white p-6 sm:p-8 rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <!-- Header Modal -->
                <div class="flex justify-between items-center pb-4 border-b">
                    <h2 class="text-2xl font-bold text-gray-800">Detail Peserta</h2>
                    <button @click="closeDetailModal"
                        class="text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
                </div>

                <!-- Body Modal -->
                <div class="mt-6">
                    <!-- Loading Spinner -->
                    <div v-if="isLoadingDetail" class="text-center p-10">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mx-auto"></div>
                        <p class="mt-4 text-gray-600">Memuat data...</p>
                    </div>

                    <!-- Detail Content -->
                    <div v-if="selectedPeserta && !isLoadingDetail">
                        <!-- Data Diri -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-3">Data Diri</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                <div><strong class="text-gray-500">Nama Lengkap:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.name }}</p>
                                </div>
                                <div><strong class="text-gray-500">Email:</strong>
                                    <p class="text-gray-800 lowercase">{{ selectedPeserta.email }}</p>
                                </div>
                                <div><strong class="text-gray-500">NIK:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.get_form?.national_id ?? 'Tidak diisi'
                                        }}</p>
                                </div>
                                <div><strong class="text-gray-500">No. WhatsApp:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.get_form?.phone_number ??
                                        selectedPeserta.phone
                                        ?? 'Tidak diisi'
                                        }}</p>
                                </div>
                                <div><strong class="text-gray-500">Nama Ibu:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.get_form?.mother_name ?? 'Tidak diisi'
                                        }}</p>
                                </div>
                                <div class="col-span-2"><strong class="text-gray-500">Alamat:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.get_form?.address ?? 'Tidak diisi' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Data Akademik -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-3">Data Akademik Pilihan
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                <div><strong class="text-gray-500">Tahun Akademik:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.get_form?.wave?.tahun_akademik ?? '-' }}
                                    </p>
                                </div>
                                <div><strong class="text-gray-500">Gelombang:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.get_form?.wave?.gelombang ?? '-' }}</p>
                                </div>
                                <div><strong class="text-gray-500">Program Studi:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.get_form?.prodi?.nama_prodi ?? '-' }}
                                    </p>
                                </div>
                                <div><strong class="text-gray-500">Kelas:</strong>
                                    <p class="text-gray-800">{{ selectedPeserta.get_form?.kelas?.nama_kelas ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Berkas Terlampir -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-3">Berkas Terlampir</h3>
                            <div
                                v-if="selectedPeserta.get_form?.ktp_url || selectedPeserta.get_form?.ijazah_url || selectedPeserta.get_form?.foto_url || selectedPeserta.get_form?.kk_url">

                                <!-- [MODIFIKASI] Tombol Unduh Semua sebagai ZIP -->
                                <button @click="downloadAllFilesAsZip" :disabled="isZipping"
                                    class="flex items-center justify-center gap-3 px-4 py-2 mb-4 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700 transition-colors w-full sm:w-auto disabled:bg-purple-300 disabled:cursor-not-allowed">
                                    <i v-if="!isZipping" class="fa-solid fa-file-zipper"></i>
                                    <div v-else class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                                    <span>{{ isZipping ? 'Sedang memproses...' : 'Unduh Semua Berkas (.zip)' }}</span>
                                </button>
                            </div>
                            <div v-else class="text-sm text-gray-500 italic mt-3">
                                Tidak ada berkas yang dilampirkan oleh peserta.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="flex justify-end pt-6 border-t mt-6">
                    <button @click="closeDetailModal"
                        class="px-6 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Export Per Prodi -->
        <div v-if="showExportModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60"
            @click.self="closeExportModal">
            <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
                <!-- Header Modal -->
                <div class="flex justify-between items-center pb-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800">Export Data Per Prodi</h2>
                    <button @click="closeExportModal"
                        class="text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
                </div>

                <!-- Body Modal -->
                <div class="mt-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Program Studi:
                        </label>
                        <select v-model="selectedProdiForExport"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">-- Pilih Prodi --</option>
                            <option v-for="prodi in availableProdi" :key="prodi" :value="prodi">
                                {{ prodi }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Format Export:
                        </label>
                        <select v-model="selectedExportFormat"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="excel">📊 Excel (.xlsx) - Data Lengkap</option>
                            <option value="pdf">📄 PDF (.pdf) - Laporan Ringkas</option>
                        </select>
                    </div>

                    <div v-if="selectedProdiForExport" class="p-3 bg-blue-50 rounded-md">
                        <p class="text-sm text-blue-700">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>{{filterItems.filter(p => p.get_form?.prodi?.nama_prodi ===
                                selectedProdiForExport).length
                                }}</strong>
                            mahasiswa dari prodi <strong>{{ selectedProdiForExport }}</strong>
                        </p>
                        <p class="text-xs text-blue-600 mt-1">
                            <span v-if="selectedExportFormat === 'excel'">
                                📊 Excel: Data lengkap dengan 54 kolom informasi mahasiswa
                            </span>
                            <span v-else>
                                📄 PDF: Laporan ringkas berisi tabel nama, NIM, dan prodi
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="flex justify-end gap-3 pt-6 border-t mt-6">
                    <button @click="closeExportModal"
                        class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        Batal
                    </button>
                    <button @click="exportByProdi" :disabled="!selectedProdiForExport"
                        class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 disabled:bg-gray-300 disabled:cursor-not-allowed">
                        <i class="fas fa-download mr-1"></i>Export
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.scrollbar-thick::-webkit-scrollbar {
    height: 10px;
}

.scrollbar-thick::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.scrollbar-thick::-webkit-scrollbar-thumb {
    background: #94a3b8;
    border-radius: 10px;
}

.scrollbar-thick::-webkit-scrollbar-thumb:hover {
    background: #64748b;
}
</style>
