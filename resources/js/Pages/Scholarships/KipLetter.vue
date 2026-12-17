<script setup>
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    application: Object,
    tanggal: String,
    academic_year: {
        type: String,
        default: '2025/2026',
    },
    letter_content: String,
    manager_name: { type: String, default: 'Ahmad Syarif Mutsanna, S.E., M.B.A' },
    manager_nuptk: { type: String, default: 'NUPTK. 3749765666130342' },
    city: { type: String, default: 'Purworejo' },
});

const printLetter = () => {
    window.print();
};

const processedContent = (content) => {
    if (!content) return '';
    return content
        .replace(/{academic_year}/g, props.academic_year)
        .replace(/{nama}/g, props.application.kip_nama)
        .replace(/\n---\n/g, '<div style="height: 16px;"></div>');
};
</script>

<template>

    <Head :title="`Surat Pernyataan KIP - ${application.kip_nama}`" />

    <div class="min-h-screen bg-white">
        <!-- Print/Download Buttons (hidden when printing) -->
        <div class="no-print fixed top-4 right-4 z-10 space-y-2">
            <button @click="printLetter"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded shadow-lg">
                <i class="fas fa-print mr-2"></i>
                Cetak / Simpan PDF
            </button>
        </div>

        <!-- Letter Content -->
        <div class="max-w-4xl mx-auto p-8 bg-white"
            style="font-family: 'Times New Roman', serif; font-size: 11pt; line-height: 1.4;">
            <!-- Header -->
            <div class="text-center mb-4">
                <h1 class="text-lg font-bold mb-1" style="letter-spacing: 2px;">SURAT PERNYATAAN</h1>
                <h2 class="text-base font-bold mb-1">MAHASISWA BARU PENERIMA PIP PERGURUAN TINGGI</h2>
                <h3 class="text-base font-bold mb-1">POLITEKNIK SAWUNGGALIH AJI TAHUN AKADEMIK</h3>
                <h4 class="text-base font-bold">{{ academic_year }}</h4>
            </div>

            <!-- Identity Section -->
            <div class="mb-4">
                <p class="mb-2">Yang bertanda tangan di bawah ini saya:</p>

                <div class="space-y-1">
                    <div class="flex">
                        <span style="width: 120px;">Nama</span>
                        <span style="width: 40px; text-align: center;">:</span>
                        <span class="font-medium">{{ application.kip_nama }}</span>
                    </div>
                    <div class="flex">
                        <span style="width: 120px;">Jenjang</span>
                        <span style="width: 40px; text-align: center;">:</span>
                        <span class="font-medium">{{ application.kip_jenjang }}</span>
                    </div>
                    <div class="flex">
                        <span style="width: 120px;">Prodi</span>
                        <span style="width: 40px; text-align: center;">:</span>
                        <span class="font-medium">{{ application.kip_prodi }}</span>
                    </div>
                    <div class="flex">
                        <span style="width: 120px;">No. WA Aktif</span>
                        <span style="width: 40px; text-align: center;">:</span>
                        <span class="font-medium">{{ application.kip_whatsapp }}</span>
                    </div>
                </div>
            </div>

            <!-- Statement Content -->
            <div class="mb-4 letter-body" style="text-align: justify; line-height: 1.4; text-indent: 0;">
                <template v-if="letter_content">
                    <div v-html="processedContent(letter_content)"></div>
                </template>
                <template v-else>
                <p style="margin-bottom: 6px; text-indent: 0;">
                    Sehubungan dengan diterimanya Saya menjadi mahasiswa Politeknik Sawunggalih Aji tahun akademik
                    {{ academic_year }} sebagai Penerima Bantuan KIP KULIAH Kemendiktisaintek, maka dengan ini Saya menyatakan :
                </p>

                <div style="text-align: justify; line-height: 1.4; margin-left: 20px;">
                    <p style="margin-bottom: 3px; text-indent: -20px; padding-left: 20px;">1. Menjunjung tinggi negara kesatuan Republik Indonesia yang berdasarkan Pancasila dan UUD 1945.</p>
                    <p style="margin-bottom: 3px; text-indent: -20px; padding-left: 20px;">2. Berperan aktif dan berkontribusi dalam pelaksanaan tri darma pada Perguruan Tinggi.</p>
                    <p style="margin-bottom: 3px; text-indent: -20px; padding-left: 20px;">3. Meningkatkan serta melaporkan prestasi akademik per semester kepada pengelola PIP Perguruan Tinggi.</p>
                    <p style="margin-bottom: 3px; text-indent: -20px; padding-left: 20px;">4. Bersedia diberhentikan sebagai Penerima Bantuan KIP-KULIAH, apabila Saya terbukti memberikan keterangan data diri yang tidak benar/memalsukan data yang tidak sesuai dengan fakta sebagai kelengkapan persyaratan yang diperlukan pada proses verifikasi calon penerimaan Bantuan KIP KULIAH Politeknik Sawunggalih Aji</p>
                    <p style="margin-bottom: 3px; text-indent: -20px; padding-left: 20px;">5. Bersedia diberhentikan sebagai Penerima Bantuan KIP KULIAH, apabila saya mengambil Cuti Akademik, Drop Out, Non Aktif atau tidak mengikuti perkuliahan/KRS pada semester berjalan selama Satu Semester berdasarkan data kehadiran (presensi). Dan bersedia mengembalikan dana biaya hidup yang sudah diterima jika melanggar ketentuan tersebut diatas.</p>
                    <p style="margin-bottom: 3px; text-indent: -20px; padding-left: 20px;">6. Bersedia diberhentikan sebagai Penerima Bantuan KIP KULIAH, apabila saya pindah prodi atau pindah ke Perguruan Tinggi lain.</p>
                    <p style="margin-bottom: 6px; text-indent: -20px; padding-left: 20px;">7. Sanggup dan bersedia membayar biaya pendidikan selanjutnya, apabila saya menempuh studi melebihi dari jangka waktu yang ditetapkan sesuai ketentuan sebagaimana dimaksud pada Pedoman Penyelenggaraan Bantuan KIP KULIAH 2025 untuk mahasiswa Program Sarjana Terapan/Diploma IV selama 8 (delapan) semester dan Program Diploma III selama 6 (enam) semester.</p>
                </div>

                <p style="margin-top: 6px; text-indent: 0;">
                    Demikian pernyataan ini Saya buat dan ditandatangani dengan sebenar-benarnya tanpa paksaan dari pihak manapun dan Saya sanggup menerima sanksi sesuai butir 1-7 dari surat pernyataan yang saya buat ini.
                </p>
                </template>
            </div>

            <!-- Signature Section -->
            <table class="signature-table" style="width: 100%; border-collapse: collapse; margin-top: 20px; font-family: 'Times New Roman', serif; font-size: 11pt; line-height: 1.4;">
                <tr>
                    <td style="width: 50%; text-align: left;"></td>
                    <td style="width: 50%; text-align: right;">
                        <p style="margin: 0;">{{ city }}, {{ tanggal }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="vertical-align: top; text-align: left;">
                        <p style="margin: 0;">Pengelola KIP Politeknik Sawunggalih Aji</p>
                    </td>
                    <td style="vertical-align: top; text-align: right;">
                        <p style="margin: 0;">Yang Menyatakan,</p>
                        <p style="font-size: 10pt; color: red; text-decoration: underline; margin: 6px 0 0 0;">Materai Rp.10.000,-</p>
                    </td>
                </tr>
                <tr class="signature-space" style="height: 70px;">
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td style="vertical-align: bottom; text-align: left;">
                        <p style="margin: 0 0 2px 0; text-decoration: underline;">{{ manager_name }}</p>
                    </td>
                    <td style="vertical-align: bottom; text-align: right;">
                        <p style="margin: 0; text-decoration: underline;">{{ application.kip_nama }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="vertical-align: top; text-align: left;">
                        <p style="margin: 0; font-size: 11pt;">{{ manager_nuptk }}</p>
                    </td>
                    <td></td>
                </tr>
            </table>
        </div>
    </div>
</template>

<style>
@media print {
    .no-print {
        display: none !important;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: 'Times New Roman', serif;
        font-size: 11pt;
    }

    .max-w-4xl {
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        font-size: 11pt !important;
        line-height: 1.4 !important;
    }

    .mb-4 { margin-bottom: 6px !important; }
    .mb-2 { margin-bottom: 4px !important; }
    .space-y-1 > * + * { margin-top: 2px !important; }

    .signature-table { margin-top: 12px !important; }
    .signature-space { height: 60px !important; }
}

@page {
    margin: 1.5cm 2cm;
    size: A4;
}

.letter-body ol {
    list-style-type: decimal !important;
    padding-left: 20px !important;
}
</style>