<script setup>
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
    form: Object,
    prodi: Object,
    registrationPayment: Object,
    webSettings: Object,
    academic_year: String,
    tanggal: String,
    letter_number: String,
    letter_content: String,
    director_name: { type: String, default: 'Supriono, S.E, M.,Si,.AK,.C,FA.' },
    director_title: { type: String, default: 'Direktur' },
    city: { type: String, default: 'Purworejo' },
});

const formatRupiah = (amount) => new Intl.NumberFormat('id-ID').format(amount);

const terbilang = (amount) => {
    const map = {
        3500000: 'Tiga Juta Lima Ratus Ribu Rupiah',
        3000000: 'Tiga Juta Rupiah',
        4000000: 'Empat Juta Rupiah',
        5000000: 'Lima Juta Rupiah',
    };
    return map[Number(amount)] || (amount + ' Rupiah');
};

const jenjangLabel = (jenjang) => {
    if (!jenjang) return '';
    const j = jenjang.toString().toLowerCase();
    if (j.includes('d3') || j.includes('d-3') || j.includes('iii') || j === '3') return 'Tiga (D-III)';
    if (j.includes('d4') || j.includes('d-4') || j.includes('iv') || j === '4') return 'Empat (D-IV)';
    return jenjang;
};

const printLetter = () => window.print();

const processedContent = (content) => {
    if (!content) return '';
    return content
        .replace(/{academic_year}/g, props.academic_year)
        .replace(/{nama}/g, props.user.name)
        .replace(/{prodi}/g, props.prodi?.nama_prodi || '')
        .replace(/{jenjang}/g, jenjangLabel(props.prodi?.jenjang) || '')
        .replace(/{total_biaya}/g, 'Rp' + formatRupiah(props.registrationPayment?.total_amount || 3500000) + ',-')
        .replace(/{terbilang}/g, terbilang(props.registrationPayment?.total_amount || 3500000))
        .replace(/{bank}/g, props.webSettings?.payment_bank || '')
        .replace(/{rekening}/g, props.webSettings?.payment_account || '')
        .replace(/{atas_nama}/g, props.webSettings?.payment_name || '')
        .replace(/\n---\n/g, '<div style="height: 16px;"></div>');
};
</script>

<template>
    <Head :title="`Surat Penerimaan - ${user.name}`" />

    <div class="min-h-screen bg-gray-100 py-8 no-print-bg">
        <!-- Print Button -->
        <div class="no-print flex justify-center mb-6 gap-3">
            <button @click="printLetter"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded shadow">
                <i class="fas fa-print mr-2"></i>Cetak / Simpan PDF
            </button>
        </div>

        <!-- Letter Paper -->
        <div class="letter-paper mx-auto bg-white shadow-lg">

            <!-- Nomor & Lamp -->
            <table class="header-table">
                <tr>
                    <td style="width:60px;">Nomor</td>
                    <td style="width:10px;">:</td>
                    <td>{{ letter_number }}</td>
                </tr>
                <tr>
                    <td>Lamp</td>
                    <td>:</td>
                    <td>1 set berkas</td>
                </tr>
            </table>

            <div style="height:16px;"></div>

            <!-- Kepada -->
            <p style="margin:0;">Kepada</p>
            <p style="margin:0;font-weight:bold;">Sdr/i {{ user.name }}</p>

            <div style="height:16px;"></div>

            <p style="margin:0;">Dengan hormat,</p>

            <div style="height:16px;"></div>

            <!-- Judul -->
            <p class="text-center font-bold" style="margin:0;">
                PENGUMUMAN HASIL SELEKSI MAHASISWA BARU TA. {{ academic_year }}
            </p>
            <p class="text-center font-bold" style="margin:0;">
                POLITEKNIK SAWUNGGALIH AJI
            </p>

            <div style="height:16px;"></div>

            <!-- Paragraf pembuka -->
            <!-- Konten custom dari admin jika ada, fallback ke konten default -->
            <template v-if="letter_content">
                <div class="justify-text" v-html="processedContent(letter_content)"></div>
            </template>
            <template v-else>
                <p class="justify-text" style="margin:0;">
                    Berdasarkan hasil seleksi masuk Politeknik Sawunggalih Aji (POLSA) TA. {{ academic_year }} melalui
                    jalur penelusuran nilai akademik, minat dan bakat, Saudara dinyatakan
                    <strong>DITERIMA</strong> sebagai calon mahasiswa baru POLSA pada Program Studi:
                </p>

                <div style="height:12px;"></div>

                <p class="text-center font-bold" style="margin:0;">
                    Program Diploma {{ jenjangLabel(prodi?.jenjang) }}
                </p>
                <p class="text-center font-bold" style="margin:0;">
                    Program Studi {{ prodi?.nama_prodi }}
                </p>

                <div style="height:16px;"></div>

                <p class="justify-text" style="margin:0 0 8px 0;">
                    Oleh karena itu, Saudara/i wajib segera melakukan <strong>Daftar Ulang / Registrasi</strong> sebagai
                    mahasiswa baru POLSA, dengan ketentuan sebagai berikut:
                </p>

                <table class="list-table">
                    <tr>
                        <td class="list-num">1.</td>
                        <td class="justify-text">
                            Membayar biaya registrasi sebesar
                            <strong>Rp{{ formatRupiah(registrationPayment?.total_amount || 3500000) }},-</strong>
                            ({{ terbilang(registrationPayment?.total_amount || 3500000) }}).
                            Biaya ini hanya dibayarkan satu kali di awal.<br>
                            Pembayaran dapat dilakukan melalui transfer ke:
                            <table class="bank-table">
                                <tr>
                                    <td style="width:160px;">Bank / No. Rekening</td>
                                    <td style="width:14px; text-align:center;">:</td>
                                    <td>{{ webSettings?.payment_bank }} / {{ webSettings?.payment_account }}</td>
                                </tr>
                                <tr>
                                    <td>Atas nama</td>
                                    <td style="text-align:center;">:</td>
                                    <td>{{ webSettings?.payment_name }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="list-num">2.</td>
                        <td class="justify-text">
                            Mengisi dan melengkapi Surat Pernyataan Mahasiswa Baru dibubuhi tanda tangan Calon Mahasiswa
                            dan orang Tua/Wali dengan bermaterai Rp10.000,-. Form dapat diunduh melalui link:
                            <span class="link-text">bit.ly/suratpernyataanpolsa</span>
                            atau diperoleh di Bagian Pelayanan <em>Customer Service</em> PMB POLSA.
                        </td>
                    </tr>
                    <tr>
                        <td class="list-num">3.</td>
                        <td class="justify-text">
                            Mengisi Formulir Registrasi secara online di
                            <span class="link-text">bit.ly/registrasipolsa</span>
                            dan dilampiri file foto Bukti Pembayaran Registrasi dan Surat Pernyataan Mahasiswa Baru yang
                            telah lengkap, bermaterai dan ditandatangani.
                        </td>
                    </tr>
                    <tr>
                        <td class="list-num">4.</td>
                        <td class="justify-text">
                            Informasi lebih lanjut atau jika ada hal yang perlu ditanyakan, dapat menghubungi via
                            Whatsapp ke:<br>
                            <table style="margin-top:2px;">
                                <tr><td style="width:16px;">a.</td><td><em>POLSA Official Online Service</em> – 0856 0 1000 270 atau</td></tr>
                                <tr><td>b.</td><td>CP. Agus Fitri Yanto – 0811 250 3131.</td></tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <div style="height:16px;"></div>

                <p class="justify-text" style="margin:0;">
                    Demikian pengumuman ini kami sampaikan untuk dapat segera ditindaklanjuti dengan melakukan registrasi
                    sebagai mahasiswa baru. Atas perhatiannya diucapkan terima kasih.
                </p>
            </template>

            <div style="height:32px;"></div>

            <!-- Tanda Tangan -->
            <table style="width:100%;">
                <tr>
                    <td style="width:55%;"></td>
                    <td>
                        <p style="margin:0;">{{ city }}, {{ tanggal }}</p>
                        <p style="margin:0;">POLITEKNIK SAWUNGGALIH AJI</p>
                        <div style="height:80px;"></div>
                        <p style="margin:0; text-decoration:underline;">{{ director_name }}</p>
                        <p style="margin:0;">{{ director_title }}</p>
                    </td>
                </tr>
            </table>

        </div>
    </div>
</template>

<style scoped>
.letter-paper {
    width: 210mm;
    min-height: 297mm;
    padding: 25mm 25mm 20mm 30mm;
    font-family: 'Times New Roman', Times, serif;
    font-size: 12pt;
    line-height: 1.6;
    color: #000;
    box-sizing: border-box;
}

.header-table {
    border-collapse: collapse;
    font-size: 12pt;
}
.header-table td {
    padding: 0;
    vertical-align: top;
    line-height: 1.6;
}

.justify-text {
    text-align: justify;
    hyphens: auto;
}

.list-table {
    width: 100%;
    border-collapse: collapse;
}
.list-table td {
    vertical-align: top;
    padding: 0 0 8px 0;
    font-size: 12pt;
    line-height: 1.6;
}
.list-num {
    width: 24px;
    text-align: left;
    padding-right: 4px !important;
}

.bank-table {
    margin-top: 4px;
    margin-left: 4px;
    border-collapse: collapse;
    font-size: 12pt;
}
.bank-table td {
    padding: 0;
    vertical-align: top;
    line-height: 1.6;
}

.link-text {
    color: #1a56db;
    text-decoration: underline;
}

.font-bold { font-weight: bold; }
.text-center { text-align: center; }
</style>

<style>
@media print {
    .no-print { display: none !important; }
    .no-print-bg { background: none !important; padding: 0 !important; }
    .letter-paper {
        width: 100%;
        margin: 0;
        padding: 15mm 20mm 15mm 25mm;
        box-shadow: none;
    }
    @page { size: A4; margin: 0; }
}

.letter-paper ol {
    list-style-type: decimal !important;
    padding-left: 20px !important;
}

.letter-paper ul {
    list-style-type: disc !important;
    padding-left: 20px !important;
}
</style>
