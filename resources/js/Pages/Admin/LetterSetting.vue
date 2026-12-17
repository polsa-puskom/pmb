<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, usePage } from "@inertiajs/vue3";
import { ref } from "vue";

defineProps({ webSettings: { type: Object, default: () => ({}) } });

const ws = usePage().props.webSettings;

const activeTab = ref('acceptance');

// --- Surat Penerimaan ---
const acceptance = useForm({
    acceptance_letter_director_name:  ws.acceptance_letter_director_name  || "Supriono, S.E, M.,Si,.AK,.C,FA.",
    acceptance_letter_director_title: ws.acceptance_letter_director_title || "Direktur",
    acceptance_letter_content:        ws.acceptance_letter_content        || "",
    kip_letter_city:                  ws.kip_letter_city                  || "Purworejo",
});

// Default paragraphs (shown when acceptance_letter_content is empty)
const defaultAcceptanceParagraphs = [
    "Berdasarkan hasil seleksi masuk Politeknik Sawunggalih Aji (POLSA) TA. {academic_year} melalui jalur penelusuran nilai akademik, minat dan bakat, Saudara dinyatakan <strong>DITERIMA</strong> sebagai calon mahasiswa baru POLSA pada Program Studi:",
    "<div style='text-align:center;font-weight:bold;'>Program Diploma {jenjang}<br>Program Studi {prodi}</div>",
    "Oleh karena itu, Saudara/i wajib segera melakukan <strong>Daftar Ulang / Registrasi</strong> sebagai mahasiswa baru POLSA, dengan ketentuan sebagai berikut:",
    "<ol style='padding-left:20px;'><li>Membayar biaya registrasi sebesar <strong>{total_biaya}</strong> ({terbilang}). Biaya ini hanya dibayarkan satu kali di awal. Pembayaran melalui transfer ke: Bank {bank} / {rekening} a.n {atas_nama}</li><li>Mengisi Surat Pernyataan Mahasiswa Baru bermaterai Rp10.000,-. Form: <u>bit.ly/suratpernyataanpolsa</u></li><li>Mengisi Formulir Registrasi online di <u>bit.ly/registrasipolsa</u></li><li>Informasi via WhatsApp: POLSA Official – 0856 0 1000 270</li></ol>",
    "Demikian pengumuman ini kami sampaikan untuk dapat segera ditindaklanjuti dengan melakukan registrasi sebagai mahasiswa baru. Atas perhatiannya diucapkan terima kasih.",
];

// Parse stored content into editable paragraphs
const parseParagraphs = (content, defaults) => {
    if (!content) return defaults.map(d => d);
    // Split by double newline or use as single block
    const parts = content.split('\n---\n');
    return parts.length === defaults.length ? parts : defaults.map(d => d);
};

const acceptanceParagraphs = ref(parseParagraphs(acceptance.acceptance_letter_content, defaultAcceptanceParagraphs));

const saveAcceptance = () => {
    acceptance.acceptance_letter_content = acceptanceParagraphs.value.join('\n---\n');
    acceptance.post(route('admin.letter-setting.update'));
};

// --- Surat KIP ---
const kip = useForm({
    kip_letter_city:          ws.kip_letter_city          || "Purworejo",
    kip_letter_manager_name:  ws.kip_letter_manager_name  || "Ahmad Syarif Mutsanna, S.E., M.B.A",
    kip_letter_manager_nuptk: ws.kip_letter_manager_nuptk || "NUPTK. 3749765666130342",
    kip_letter_content:       ws.kip_letter_content       || "",
});

const defaultKipParagraphs = [
    "Sehubungan dengan diterimanya Saya menjadi mahasiswa Politeknik Sawunggalih Aji tahun akademik {academic_year} sebagai Penerima Bantuan KIP KULIAH Kemendiktisaintek, maka dengan ini Saya menyatakan :",
    "<ol style='padding-left:20px;'><li>Menjunjung tinggi negara kesatuan Republik Indonesia yang berdasarkan Pancasila dan UUD 1945.</li><li>Berperan aktif dan berkontribusi dalam pelaksanaan tri darma pada Perguruan Tinggi.</li><li>Meningkatkan serta melaporkan prestasi akademik per semester kepada pengelola PIP Perguruan Tinggi.</li><li>Bersedia diberhentikan sebagai Penerima Bantuan KIP-KULIAH, apabila Saya terbukti memberikan keterangan data diri yang tidak benar/memalsukan data yang tidak sesuai dengan fakta sebagai kelengkapan persyaratan yang diperlukan pada proses verifikasi calon penerimaan Bantuan KIP KULIAH Politeknik Sawunggalih Aji</li><li>Bersedia diberhentikan sebagai Penerima Bantuan KIP KULIAH, apabila saya mengambil Cuti Akademik, Drop Out, Non Aktif atau tidak mengikuti perkuliahan/KRS pada semester berjalan selama Satu Semester berdasarkan data kehadiran (presensi). Dan bersedia mengembalikan dana biaya hidup yang sudah diterima jika melanggar ketentuan tersebut diatas.</li><li>Bersedia diberhentikan sebagai Penerima Bantuan KIP KULIAH, apabila saya pindah prodi atau pindah ke Perguruan Tinggi lain.</li><li>Sanggup dan bersedia membayar biaya pendidikan selanjutnya, apabila saya menempuh studi melebihi dari jangka waktu yang ditetapkan sesuai ketentuan sebagaimana dimaksud pada Pedoman Penyelenggaraan Bantuan KIP KULIAH 2025 untuk mahasiswa Program Sarjana Terapan/Diploma IV selama 8 (delapan) semester dan Program Diploma III selama 6 (enam) semester.</li></ol>",
    "Demikian pernyataan ini Saya buat dan ditandatangani dengan sebenar-benarnya tanpa paksaan dari pihak manapun dan Saya sanggup menerima sanksi sesuai butir 1-7 dari surat pernyataan yang saya buat ini.",
];

const kipParagraphs = ref(parseParagraphs(kip.kip_letter_content, defaultKipParagraphs));

const saveKip = () => {
    kip.kip_letter_content = kipParagraphs.value.join('\n---\n');
    kip.post(route('admin.letter-setting.update'));
};

// Helper: update paragraph on blur
const updateParagraph = (arr, index, event) => {
    arr[index] = event.target.innerHTML;
};
</script>

<template>
    <Head title="Pengaturan Surat" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pengaturan Surat</h2>
        </template>

        <div class="py-6 px-4 max-w-5xl mx-auto">
            <!-- Tabs -->
            <div class="flex border-b border-gray-200 mb-6">
                <button @click="activeTab = 'acceptance'"
                    :class="['px-5 py-2.5 text-sm font-medium border-b-2 transition-colors', activeTab === 'acceptance' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700']">
                    <i class="fas fa-envelope-open-text mr-2"></i>Surat Penerimaan
                </button>
                <button @click="activeTab = 'kip'"
                    :class="['px-5 py-2.5 text-sm font-medium border-b-2 transition-colors', activeTab === 'kip' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700']">
                    <i class="fas fa-id-card mr-2"></i>Surat KIP
                </button>
            </div>

            <!-- Info edit -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-6 text-sm text-blue-700 flex items-start gap-2">
                <i class="fas fa-info-circle mt-0.5 flex-shrink-0"></i>
                <span>Klik langsung pada teks di dalam surat untuk mengedit. Setelah selesai klik <strong>Simpan</strong>.</span>
            </div>

            <!-- ===== SURAT PENERIMAAN ===== -->
            <div v-show="activeTab === 'acceptance'">
                <!-- Paper preview -->
                <div class="letter-paper mx-auto bg-white shadow-xl ring-1 ring-gray-200 mb-6">

                    <!-- Header static -->
                    <table style="width:100%;border-collapse:collapse;font-family:'Times New Roman',serif;font-size:12pt;">
                        <tr>
                            <td style="width:60px;">Nomor</td><td style="width:12px;">:</td><td>___/PMB/VI/2026</td>
                        </tr>
                        <tr>
                            <td>Lamp</td><td>:</td><td>1 set berkas</td>
                        </tr>
                    </table>
                    <div style="height:16px"></div>
                    <p style="margin:0;font-family:'Times New Roman',serif;font-size:12pt;">Kepada</p>
                    <p style="margin:0;font-weight:bold;font-family:'Times New Roman',serif;font-size:12pt;">Sdr/i [Nama Mahasiswa]</p>
                    <div style="height:16px"></div>
                    <p style="margin:0;font-family:'Times New Roman',serif;font-size:12pt;">Dengan hormat,</p>
                    <div style="height:16px"></div>
                    <p style="margin:0;font-weight:bold;text-align:center;font-family:'Times New Roman',serif;font-size:12pt;">
                        PENGUMUMAN HASIL SELEKSI MAHASISWA BARU TA. [tahun akademik]
                    </p>
                    <p style="margin:0;font-weight:bold;text-align:center;font-family:'Times New Roman',serif;font-size:12pt;">
                        POLITEKNIK SAWUNGGALIH AJI
                    </p>
                    <div style="height:16px"></div>

                    <!-- Editable paragraphs -->
                    <div v-for="(para, i) in acceptanceParagraphs" :key="i"
                        class="editable-para"
                        contenteditable="true"
                        @blur="updateParagraph(acceptanceParagraphs, i, $event)"
                        v-html="para"
                        style="font-family:'Times New Roman',serif;font-size:12pt;line-height:1.6;text-align:justify;margin-bottom:10px;outline:none;border-radius:4px;padding:4px 6px;"></div>

                    <div style="height:32px"></div>

                    <!-- Tanda Tangan -->
                    <table style="width:100%;font-family:'Times New Roman',serif;font-size:12pt;">
                        <tr>
                            <td style="width:55%"></td>
                            <td>
                                <p style="margin:0;">
                                    <span
                                        contenteditable="true"
                                        @blur="acceptance.kip_letter_city = $event.target.innerText"
                                        style="outline:none;"
                                        class="editable-inline"
                                    >{{ acceptance.kip_letter_city || 'Purworejo' }}</span>, [tanggal]
                                </p>
                                <p style="margin:0;">POLITEKNIK SAWUNGGALIH AJI</p>
                                <div style="height:80px"></div>
                                <p style="margin:0;text-decoration:underline;">
                                    <span
                                        contenteditable="true"
                                        @blur="acceptance.acceptance_letter_director_name = $event.target.innerText"
                                        style="outline:none;"
                                        class="editable-inline"
                                    >{{ acceptance.acceptance_letter_director_name }}</span>
                                </p>
                                <p style="margin:0;">
                                    <span
                                        contenteditable="true"
                                        @blur="acceptance.acceptance_letter_director_title = $event.target.innerText"
                                        style="outline:none;"
                                        class="editable-inline"
                                    >{{ acceptance.acceptance_letter_director_title }}</span>
                                </p>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="flex justify-end">
                    <button @click="saveAcceptance" :disabled="acceptance.processing"
                        class="inline-flex items-center px-6 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-semibold rounded-lg shadow transition">
                        <i class="fas fa-save mr-2"></i>
                        {{ acceptance.processing ? 'Menyimpan...' : 'Simpan Surat Penerimaan' }}
                    </button>
                </div>
            </div>

            <!-- ===== SURAT KIP ===== -->
            <div v-show="activeTab === 'kip'">
                <div class="letter-paper mx-auto bg-white shadow-xl ring-1 ring-gray-200 mb-6"
                    style="font-family:'Times New Roman',serif;font-size:12pt;">

                    <!-- Header static -->
                    <div style="text-align:center;margin-bottom:24px;">
                        <h1 style="font-size:14pt;font-weight:bold;letter-spacing:2px;margin:0;">SURAT PERNYATAAN</h1>
                        <h2 style="font-size:12pt;font-weight:bold;margin:4px 0;">MAHASISWA BARU PENERIMA PIP PERGURUAN TINGGI</h2>
                        <h3 style="font-size:12pt;font-weight:bold;margin:4px 0;">POLITEKNIK SAWUNGGALIH AJI TAHUN AKADEMIK</h3>
                        <h4 style="font-size:12pt;font-weight:bold;margin:4px 0;">[tahun akademik]</h4>
                    </div>

                    <p style="margin:0 0 12px;">Yang bertanda tangan di bawah ini saya:</p>
                    <table style="border-collapse:collapse;font-size:12pt;margin-bottom:16px;">
                        <tr><td style="width:120px;">Nama</td><td style="width:30px;text-align:center;">:</td><td>[Nama KIP]</td></tr>
                        <tr><td>Jenjang</td><td style="text-align:center;">:</td><td>[Jenjang]</td></tr>
                        <tr><td>Prodi</td><td style="text-align:center;">:</td><td>[Prodi]</td></tr>
                        <tr><td>No. WA Aktif</td><td style="text-align:center;">:</td><td>[WhatsApp]</td></tr>
                    </table>

                    <!-- Editable paragraphs KIP -->
                    <div v-for="(para, i) in kipParagraphs" :key="i"
                        class="editable-para"
                        contenteditable="true"
                        @blur="updateParagraph(kipParagraphs, i, $event)"
                        v-html="para"
                        style="font-family:'Times New Roman',serif;font-size:12pt;line-height:1.6;text-align:justify;margin-bottom:10px;outline:none;border-radius:4px;padding:4px 6px;"></div>

                    <!-- Tanda Tangan KIP -->
                    <table style="width:100%; border-collapse:collapse; margin-top:40px; font-family:'Times New Roman',serif; font-size:12pt; line-height:1.5;">
                        <tr>
                            <!-- Left Title (Empty) -->
                            <td style="width:50%; text-align:left;"></td>
                            <!-- Right Title (Date) -->
                            <td style="width:50%; text-align:right;">
                                <p style="margin:0;">
                                    <span contenteditable="true" @blur="kip.kip_letter_city = $event.target.innerText"
                                        style="outline:none;" class="editable-inline">{{ kip.kip_letter_city }}</span>, [tanggal]
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <!-- Left Title (Pengelola KIP) -->
                            <td style="vertical-align:top; text-align:left;">
                                <p style="margin:0;">Pengelola KIP Politeknik Sawunggalih Aji</p>
                            </td>
                            <!-- Right Title (Yang Menyatakan) -->
                            <td style="vertical-align:top; text-align:right;">
                                <p style="margin:0;">Yang Menyatakan,</p>
                                <p style="font-size:10pt;color:red;text-decoration:underline;margin:20px 0 0 0;">Materai Rp.10.000,-</p>
                            </td>
                        </tr>
                        <!-- Spacing Row -->
                        <tr style="height:100px;">
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <!-- Left Name -->
                            <td style="vertical-align:bottom; text-align:left;">
                                <p style="margin:0;text-decoration:underline;">
                                    <span contenteditable="true" @blur="kip.kip_letter_manager_name = $event.target.innerText"
                                        style="outline:none;" class="editable-inline">{{ kip.kip_letter_manager_name }}</span>
                                </p>
                            </td>
                            <!-- Right Name -->
                            <td style="vertical-align:bottom; text-align:right;">
                                <p style="text-decoration:underline; margin:0;">[Nama Mahasiswa]</p>
                            </td>
                        </tr>
                        <tr>
                            <!-- Left NUPTK -->
                            <td style="vertical-align:top; text-align:left;">
                                <p style="margin:0;font-size:11pt;">
                                    <span contenteditable="true" @blur="kip.kip_letter_manager_nuptk = $event.target.innerText"
                                        style="outline:none;" class="editable-inline">{{ kip.kip_letter_manager_nuptk }}</span>
                                </p>
                            </td>
                            <!-- Right Empty -->
                            <td></td>
                        </tr>
                    </table>
                </div>

                <div class="flex justify-end">
                    <button @click="saveKip" :disabled="kip.processing"
                        class="inline-flex items-center px-6 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-semibold rounded-lg shadow transition">
                        <i class="fas fa-save mr-2"></i>
                        {{ kip.processing ? 'Menyimpan...' : 'Simpan Surat KIP' }}
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.letter-paper {
    width: 210mm;
    min-height: 297mm;
    padding: 25mm 25mm 20mm 30mm;
    box-sizing: border-box;
}

.letter-paper ol {
    list-style-type: decimal !important;
    padding-left: 20px !important;
}

.letter-paper ul {
    list-style-type: disc !important;
    padding-left: 20px !important;
}

.editable-para:hover {
    background-color: #fffbeb;
    box-shadow: 0 0 0 2px #fbbf24;
    cursor: text;
}

.editable-para:focus {
    background-color: #fefce8;
    box-shadow: 0 0 0 2px #f59e0b;
}

.editable-inline:hover {
    background-color: #fffbeb;
    box-shadow: 0 0 0 2px #fbbf24;
    cursor: text;
    border-radius: 2px;
}

.editable-inline:focus {
    background-color: #fefce8;
    box-shadow: 0 0 0 2px #f59e0b;
    border-radius: 2px;
}

@media (max-width: 900px) {
    .letter-paper {
        width: 100%;
        padding: 20px;
        min-height: unset;
    }
}
</style>

<style>
.letter-paper ol {
    list-style-type: decimal !important;
    padding-left: 20px !important;
}
.letter-paper ul {
    list-style-type: disc !important;
    padding-left: 20px !important;
}
</style>
