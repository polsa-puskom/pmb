<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { ref } from "vue";
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { Carousel, Navigation, Pagination, Slide } from "vue3-carousel";
import "vue3-carousel/dist/carousel.css";

const cardFlipped = ref(false);

const props = defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    brosur: String,
    rincian_biaya: String,
    partnerships: Array,
    study_programs: {
        type: Array,
        default: () => [],
    },
    informasiProdi: {
        type: Array,
        default: () => [],
    },
    alumni: {
        type: Array,
        default: () => [],
    },
    jalurPendaftaran: {
        type: Array,
        default: () => [],
    },
});


const download = (type) => {
    console.log('Download function called with type:', type);
    console.log('Props brosur:', props.brosur);
    console.log('Props rincian_biaya:', props.rincian_biaya);

    try {
        let checkUrl;
        if (type === 'brosur') {
            if (!props.brosur) {
                alert('Brosur tidak tersedia. Silakan hubungi admin untuk mengupload file brosur.');
                return;
            }
            checkUrl = `/download/brosur`;
        } else if (type === 'rincian_biaya') {
            if (!props.rincian_biaya) {
                alert('Rincian biaya tidak tersedia. Silakan hubungi admin untuk mengupload file rincian biaya.');
                return;
            }
            checkUrl = `/download/rincian-biaya`;
        }

        console.log('Download URL:', checkUrl);

        // Direct navigation for download
        window.location.href = checkUrl;

    } catch (error) {
        console.error('Download error:', error);
        alert('Gagal mengunduh file. Silakan coba lagi atau hubungi admin.');
    }
};

const primacy = [
    {
        title: "Kampus Nyaman",
        description: "Kampus yang nyaman dan asri",
    },
    {
        title: "Fasilitas Lengkap",
        description: "Fasilitas yang lengkap dan modern",
    },
    {
        title: "Kampus Merdeka",
        description: "Mendukung kemandirian mahasiswa",
    },
    {
        title: "Tenaga Pengajar",
        description: "Tenaga pengajar yang mumpuni",
    },
    {
        title: "Lokasi Strategis",
        description: "Lokasi kampus yang strategis berada di pusat kota",
    },
    {
        title: "Kurikulum Terkini",
        description:
            "Kurikulum yang terkini dan relevan dengan kebutuhan industri",
    },
    {
        title: "Beasiswa",
        description: "Beasiswa yang dapat diakses oleh mahasiswa",
    },
    {
        title: "Kegiatan Mahasiswa",
        description: "Kegiatan mahasiswa yang beragam",
    },
    {
        title: "Kemahasiswaan",
        description: "Kemahasiswaan yang aktif dan berprestasi",
    },
];

const setting_carousel = {
    autoplay: 3000,
    settings: {
        itemsToShow: 1,
        snapAlign: "center",
        loop: true,
    },
    breakpoints: {
        700: {
            itemsToShow: 3.5,
            snapAlign: "center",
        },
        1024: {
            itemsToShow: 5,
            snapAlign: "start",
        },
    },
};
</script>
<template>

    <Head>
        <title>
            Penerimaan Mahasiswa Baru
            {{ $page.props.web_settings.institution_name }}
        </title>
        <meta head-key="description" name="description"
            content="Penerimaan Mahasiswa Baru {{ $page.props.web_settings.institution_name }}" />
        <link rel="icon" type="image/x-icon" href="/assets/img/logo-polsa1.webp" />
    </Head>
    <HomeLayout>
        <!-- Hero Carousel Section -->
        <section class="relative min-h-screen">
            <Carousel :wrap-around="true" :transition="600" :autoplay="0">
                <!-- Slide 1 - Pendaftaran Mahasiswa Baru -->
                <Slide key="slide1"
                    class="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat"
                    style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('/images/Mahasiswa_POLSA.webp');">
                    <div class="container relative z-10 px-6 pt-28 pb-12 md:py-0 mx-auto text-center text-white">
                        <div class="max-w-4xl mx-auto">
                            <h1 class="text-4xl md:text-7xl font-bold mb-6 leading-tight">
                                <span class="text-yellow-400" style="font-family: 'Futura', 'Arial', sans-serif;">{{
                                    $page.props.web_settings.institution_short_name }}</span>
                                <span class="text-yellow-400">, <!--  -->langkah awal suksesmu</span>
                            </h1>

                            <p class="text-xl md:text-2xl mb-8 text-gray-200 max-w-3xl mx-auto">
                                {{ $page.props.web_settings.institution_synopsis }}
                            </p>

                            <div class="flex flex-col sm:flex-row gap-4 items-center justify-center">
                                <Link :href="route('register.choose-path')"
                                    class="inline-flex items-center px-8 py-4 bg-orange-500 hover:bg-orange-600 text-white font-bold text-lg rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                                    <i class="fa-solid fa-user-graduate mr-3" />
                                    Daftar Sekarang
                                </Link>
                                <Link href="#jalur"
                                    class="inline-flex items-center px-8 py-4 border-2 border-white text-white hover:bg-white hover:text-gray-900 font-semibold text-lg rounded-lg transition-all duration-300">
                                    <i class="fa-solid fa-info-circle mr-3" />
                                    Info Selengkapnya
                                </Link>
                            </div>
                        </div>
                    </div>
                </Slide>

                <!-- Slide 2 - Beasiswa & Program Unggulan -->
                <Slide key="slide2"
                    class="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat"
                    style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('/images/depan.webp');">
                    <div class="container relative z-10 px-6 pt-28 pb-12 md:py-0 mx-auto text-center text-white">
                        <div class="max-w-4xl mx-auto">
                            <h1 class="text-4xl md:text-7xl font-bold mb-6 leading-tight">
                                <span class="text-green-400">Beasiswa</span> & Program
                                <span class="text-blue-400">Unggulan</span>
                            </h1>

                            <p class="text-xl md:text-2xl mb-8 text-gray-200 max-w-3xl mx-auto">
                                Raih kesempatan emas dengan berbagai program beasiswa dan fasilitas terbaik untuk masa
                                depan cemerlang
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                                    <i class="fa-solid fa-graduation-cap text-3xl text-green-400 mb-2"></i>
                                    <h3 class="font-bold text-lg mb-1">Beasiswa KIP</h3>
                                    <p class="text-sm text-gray-300">Program beasiswa pemerintah</p>
                                </div>
                                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                                    <i class="fa-solid fa-trophy text-3xl text-yellow-400 mb-2"></i>
                                    <h3 class="font-bold text-lg mb-1">Beasiswa Prestasi</h3>
                                    <p class="text-sm text-gray-300">Untuk siswa berprestasi</p>
                                </div>
                                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                                    <i class="fa-solid fa-handshake text-3xl text-blue-400 mb-2"></i>
                                    <h3 class="font-bold text-lg mb-1">Program Magang</h3>
                                    <p class="text-sm text-gray-300">Kerjasama dengan industri</p>
                                </div>
                            </div>

                            <div class="flex justify-center">
                                <Link :href="route('scholarships.index')"
                                    class="inline-flex items-center px-10 py-4 bg-green-500 hover:bg-green-600 text-white font-bold text-xl rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                                    <i class="fa-solid fa-award mr-3" />
                                    Lihat Beasiswa
                                </Link>
                            </div>
                        </div>
                    </div>
                </Slide>

                <!-- Navigation -->
                <template #addons>
                    <Navigation />
                    <Pagination />
                </template>
            </Carousel>
        </section>
        <!-- Jalur Pendaftaran Section -->
        <section id="jalur" class="py-20 bg-gradient-to-b from-yellow-50 to-orange-50">
            <div class="container mx-auto px-6" data-aos="fade-up" data-aos-duration="2000">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                        Jalur Pendaftaran
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Pilih jalur pendaftaran yang sesuai dengan kebutuhan dan kemampuan Anda
                    </p>
                </div>

                <!-- Dynamic dari database -->
                <div v-if="jalurPendaftaran && jalurPendaftaran.length > 0"
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-7xl mx-auto">
                    <div v-for="jalur in jalurPendaftaran" :key="jalur.id"
                        class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden">
                        <div :class="`h-48 bg-gradient-to-br ${jalur.warna} relative overflow-hidden`">
                            <div class="absolute inset-0 bg-black opacity-20"></div>
                            <div class="relative z-10 p-6 text-white">
                                <h3 class="text-2xl font-bold mb-2">{{ jalur.nama }}</h3>
                                <p class="text-white/80 text-sm">{{ jalur.deskripsi }}</p>
                            </div>
                            <div
                                class="absolute bottom-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full transform translate-x-8 translate-y-8">
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-2 mb-6 text-gray-600">
                                <li v-for="(p, i) in (jalur.persyaratan || [])" :key="i" class="flex items-center">
                                    <i class="fa-solid fa-check text-green-500 mr-2"></i>
                                    {{ p }}
                                </li>
                            </ul>
                            <Link :href="route('register') + '?path=' + jalur.slug"
                                class="w-full text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-300 text-center block"
                                :class="`bg-gradient-to-r ${jalur.warna} hover:opacity-90`">
                                Daftar Sekarang
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Fallback jika belum ada data -->
                <div v-else class="text-center py-12 text-gray-400">
                    <i class="fa-solid fa-road text-6xl mb-4"></i>
                    <p class="text-lg">Belum ada jalur pendaftaran yang tersedia</p>
                </div>
            </div>
        </section>
        <!-- Program Studi Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6" data-aos="fade-up" data-aos-duration="2000">
                <div class="text-center mb-12">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                        Program Studi
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Pilih program studi yang sesuai dengan minat dan bakat Anda
                    </p>
                </div>

                <div v-if="informasiProdi && informasiProdi.length > 0">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div v-for="(prodi, index) in informasiProdi" :key="prodi.id"
                            class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                            <!-- Card Header -->
                            <div class="h-44 relative overflow-hidden bg-gradient-to-br from-blue-500 to-indigo-700">
                                <img v-if="prodi.foto_url" :src="prodi.foto_url"
                                    class="w-full h-full object-cover opacity-90" />
                                <div v-else class="w-full h-full flex items-center justify-center">
                                    <i class="fa-solid fa-graduation-cap text-white text-5xl opacity-40"></i>
                                </div>
                                <!-- Overlay nama -->
                                <div
                                    class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-3">
                                    <span class="text-white text-xs opacity-80">{{ prodi.jenjang }}</span>
                                    <p class="text-white font-bold text-sm leading-tight">{{ prodi.nama_prodi }}</p>
                                </div>
                                <!-- Badge akreditasi -->
                                <span v-if="prodi.akreditasi"
                                    class="absolute top-2 right-2 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-0.5 rounded-full">
                                    ★ {{ prodi.akreditasi }}
                                </span>
                            </div>
                            <!-- Card Body -->
                            <div class="p-5">
                                <p v-if="prodi.fakultas" class="text-xs text-gray-400 uppercase tracking-wide mb-1">{{
                                    prodi.fakultas }}</p>
                                <p class="text-gray-500 text-sm leading-relaxed line-clamp-2 mb-4">{{ prodi.deskripsi }}
                                </p>
                                <Link :href="route('informasi-prodi.public.show', prodi.id)"
                                    class="w-full block text-center bg-yellow-400 hover:bg-yellow-500 text-yellow-900 font-semibold py-2 px-4 rounded-lg transition-colors text-sm">
                                    Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-12 text-gray-400">
                    <i class="fa-solid fa-graduation-cap text-6xl mb-4"></i>
                    <p class="text-lg">Belum ada data program studi</p>
                </div>
            </div>
        </section>
        <!-- Alumni Section -->
        <section v-if="alumni && alumni.length > 0" class="py-20 bg-gradient-to-b from-indigo-50 to-blue-50"
            data-aos="fade-up" data-aos-duration="2000">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Alumni <span
                            class="text-indigo-600">Kami</span></h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">Lulusan kami telah berkarir di berbagai bidang
                        dan
                        perusahaan terkemuka</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="item in alumni" :key="item.id"
                        class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 p-6 flex flex-col items-center text-center">
                        <div
                            class="w-24 h-24 rounded-full overflow-hidden bg-gradient-to-br from-indigo-400 to-blue-600 mb-4 flex-shrink-0">
                            <img v-if="item.foto_url" :src="item.foto_url" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-3xl opacity-60"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg">{{ item.nama }}</h3>
                        <p class="text-indigo-600 font-medium text-sm mt-1">{{ item.karir }}</p>
                        <p v-if="item.perusahaan" class="text-gray-500 text-xs mt-0.5">{{ item.perusahaan }}</p>
                        <div class="flex gap-2 mt-3 flex-wrap justify-center">
                            <span v-if="item.prodi" class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded-full">
                                <i class="fas fa-graduation-cap mr-1"></i>{{ item.prodi }}
                            </span>
                            <span v-if="item.tahun_lulus"
                                class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">
                                <i class="fas fa-calendar mr-1"></i>Lulus {{ item.tahun_lulus }}
                            </span>
                        </div>
                        <p v-if="item.testimoni" class="text-gray-500 text-sm mt-4 italic leading-relaxed line-clamp-3">
                            "{{ item.testimoni }}"
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Lokasi Kampus Section -->
        <section class="py-20 bg-gradient-to-r from-blue-900 to-indigo-900">
            <div class="container mx-auto px-6" data-aos="fade-up" data-aos-duration="2000">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">
                        Lokasi Kampus
                    </h2>
                    <p class="text-xl text-blue-200 max-w-3xl mx-auto">
                        Kampus strategis dengan fasilitas modern dan lingkungan yang kondusif untuk belajar
                    </p>
                </div>

                <!-- Single Campus Card - Centered -->
                <div class="max-w-2xl mx-auto">
                    <div
                        class="bg-white rounded-2xl shadow-2xl overflow-hidden group hover:transform hover:scale-105 transition-all duration-300">
                        <div class="h-64 bg-gradient-to-br from-blue-500 to-blue-700 relative">
                            <img class="w-full h-full object-cover opacity-80" src="/images/gedung.webp"
                                alt="Kampus POLSA" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 text-white">
                                <h3 class="text-2xl font-bold mb-2">Kampus Utama</h3>
                                <p class="text-blue-100">Gedung Rektorat & Fakultas</p>
                            </div>
                        </div>
                        <div class="p-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <div class="flex items-start text-gray-600 mb-4">
                                        <i class="fa-solid fa-map-marker-alt text-blue-600 mr-3 mt-1"></i>
                                        <div>
                                            <p class="font-semibold text-gray-800 mb-1">Alamat</p>
                                            <span class="text-sm">{{ $page.props.web_settings.contact_address }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start text-gray-600 mb-4">
                                        <i class="fa-solid fa-phone text-blue-600 mr-3 mt-1"></i>
                                        <div>
                                            <p class="font-semibold text-gray-800 mb-1">Telepon</p>
                                            <span class="text-sm">{{ $page.props.web_settings.contact_telp }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex items-start text-gray-600 mb-4">
                                        <i class="fa-solid fa-envelope text-blue-600 mr-3 mt-1"></i>
                                        <div>
                                            <p class="font-semibold text-gray-800 mb-1">Email</p>
                                            <span class="text-sm">{{ $page.props.web_settings.contact_email }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start text-gray-600 mb-4">
                                        <i class="fa-solid fa-clock text-blue-600 mr-3 mt-1"></i>
                                        <div>
                                            <p class="font-semibold text-gray-800 mb-1">Jam Operasional</p>
                                            <span class="text-sm">Senin - Jumat: 08:00 - 17:00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-4 mt-6 pt-6 border-t border-gray-200">
                                <a :href="$page.props.web_settings.contact_maps" target="_blank"
                                    class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors duration-300">
                                    <i class="fa-solid fa-directions mr-2"></i>
                                    Lihat Rute
                                </a>
                                <a :href="`https://wa.me/${$page.props.web_settings.contact_whatsapp}`" target="_blank"
                                    class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors duration-300">
                                    <i class="fa-brands fa-whatsapp mr-2"></i>
                                    Hubungi Kami
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Kerjasama Section -->
        <section class="py-20 bg-gradient-to-b from-yellow-50 to-orange-50" data-aos="fade-up" data-aos-duration="2000">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                        Kerjasama <span class="text-orange-600">{{ $page.props.web_settings.institution_short_name
                        }}</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Bermitra dengan berbagai institusi terkemuka untuk memberikan pendidikan berkualitas
                    </p>
                </div>

                <!-- Partner Logos Grid -->
                <div v-if="partnerships && partnerships.length > 0"
                    class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-8 items-center justify-items-center max-w-6xl mx-auto">
                    <!-- Dynamic Partner Logos -->
                    <div v-for="partnership in partnerships" :key="partnership.id"
                        class="bg-white p-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 w-full group hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <!-- Logo Container -->
                            <div class="h-16 w-full flex items-center justify-center mb-3">
                                <img v-if="partnership.logo_url" :src="partnership.logo_url" :alt="partnership.name"
                                    class="max-h-12 max-w-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-300">
                                <div v-else
                                    class="text-gray-400 group-hover:text-gray-600 transition-colors duration-300">
                                    <i class="fa-solid fa-building text-2xl"></i>
                                </div>
                            </div>
                            <!-- Partner Name -->
                            <div
                                class="text-xs font-medium text-gray-600 group-hover:text-gray-800 transition-colors duration-300 leading-tight">
                                {{ partnership.name }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fallback when no partnerships -->
                <div v-else class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <i class="fa-solid fa-handshake text-6xl"></i>
                    </div>
                    <p class="text-gray-500 text-lg">Belum ada data mitra kerjasama</p>
                    <p class="text-gray-400 text-sm mt-2">Admin dapat menambahkan mitra melalui dashboard admin</p>
                </div>

                <!-- Partnership Benefits -->
                <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-users text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Magang Terjamin</h3>
                        <p class="text-gray-600">Kesempatan magang di perusahaan mitra terpercaya</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-briefcase text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Job Placement</h3>
                        <p class="text-gray-600">Program penempatan kerja untuk lulusan terbaik</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-certificate text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Sertifikasi</h3>
                        <p class="text-gray-600">Sertifikasi profesi dari lembaga terakreditasi</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Berita & Informasi Section - DISABLED -->
        <section v-if="false" class="py-20 bg-white">
            <div class="container mx-auto px-6" data-aos="fade-up" data-aos-duration="2000">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                        Kanal Lebih Dekat dengan <span class="text-blue-600">{{
                            $page.props.web_settings.institution_short_name }}</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Dapatkan informasi terbaru seputar kegiatan kampus dan perkembangan pendidikan
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">

                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                        <div class="h-48 bg-gradient-to-br from-blue-500 to-blue-700 relative">
                            <img class="w-full h-full object-cover" src="/images/500x500.png" alt="Berita 1" />
                            <div class="absolute top-4 left-4">
                                <span
                                    class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">Pengumuman</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-gray-500 text-sm mb-2">
                                <i class="fa-solid fa-calendar mr-2"></i>
                                <span>15 Januari 2025</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">
                                Pembukaan Pendaftaran Mahasiswa Baru Gelombang 1
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                Pendaftaran mahasiswa baru untuk tahun akademik 2025/2026 telah dibuka. Dapatkan
                                kesempatan terbaik untuk bergabung dengan kami.
                            </p>
                            <a href="https://polsa.ac.id/"
                                class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold">
                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>


                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                        <div class="h-48 bg-gradient-to-br from-green-500 to-green-700 relative">
                            <img class="w-full h-full object-cover" src="/images/500x500.png" alt="Berita 2" />
                            <div class="absolute top-4 left-4">
                                <span
                                    class="bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">Kegiatan</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-gray-500 text-sm mb-2">
                                <i class="fa-solid fa-calendar mr-2"></i>
                                <span>10 Januari 2025</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">
                                BEM POLSA Sukses Gelar POLSAFEST 2025
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                Bertempat di Kampus Politeknik Sawunggalih Aji (POLSA), Badan Eksekutif Mahasiswa (BEM
                                POLSA) sukses menggelar Polsafest 2025 dengan meriah.
                            </p>
                            <a href="https://polsa.ac.id/"
                                class="inline-flex items-center text-green-600 hover:text-green-800 font-semibold">
                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>


                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                        <div class="h-48 bg-gradient-to-br from-purple-500 to-purple-700 relative">
                            <img class="w-full h-full object-cover" src="/images/500x500.png" alt="Berita 3" />
                            <div class="absolute top-4 left-4">
                                <span
                                    class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">Kegiatan</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-gray-500 text-sm mb-2">
                                <i class="fa-solid fa-calendar mr-2"></i>
                                <span>5 Januari 2025</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">
                                Workshop Teknologi Terbaru untuk Mahasiswa
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                Kegiatan workshop teknologi terbaru diselenggarakan untuk meningkatkan kompetensi
                                mahasiswa di era digital.
                            </p>
                            <a href="https://polsa.ac.id/"
                                class="inline-flex items-center text-purple-600 hover:text-purple-800 font-semibold">
                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>


                <div class="text-center mt-12">
                    <a href="https://polsa.ac.id/"
                        class="inline-flex items-center px-8 py-4 bg-gray-800 hover:bg-gray-900 text-white font-semibold text-lg rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fa-solid fa-newspaper mr-3"></i>
                        Lihat Semua Berita
                    </a>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-r from-blue-900 to-indigo-900 relative overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-20"></div>
            <div class="container mx-auto px-6 relative z-10" data-aos="fade-up" data-aos-duration="2000">
                <div class="max-w-4xl mx-auto text-center text-white">
                    <h2 class="text-4xl md:text-6xl font-bold mb-6">
                        Siap Memulai Perjalanan
                        <span class="text-yellow-400">Pendidikan</span> Anda?
                    </h2>
                    <p class="text-xl md:text-2xl mb-8 text-blue-200">
                        Bergabunglah dengan ribuan mahasiswa yang telah merasakan pengalaman belajar terbaik di {{
                            $page.props.web_settings.institution_short_name }}
                    </p>

                    <div class="flex flex-col sm:flex-row gap-6 items-center justify-center mb-12">
                        <Link :href="route('register.choose-path')"
                            class="inline-flex items-center px-10 py-5 bg-yellow-500 hover:bg-yellow-400 text-black font-bold text-xl rounded-full transition-all duration-300 transform hover:scale-105 shadow-2xl">
                            <i class="fa-solid fa-user-graduate mr-3" />
                            Daftar Sekarang
                        </Link>

                        <a :href="`https://wa.me/${$page.props.web_settings.contact_whatsapp}`" target="_blank"
                            class="inline-flex items-center px-10 py-5 border-2 border-white text-white hover:bg-white hover:text-blue-900 font-semibold text-xl rounded-full transition-all duration-300">
                            <i class="fa-brands fa-whatsapp mr-3" />
                            Konsultasi Gratis
                        </a>
                    </div>

                    <!-- Contact Info -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center mb-3">
                                <i class="fa-solid fa-phone text-black text-lg"></i>
                            </div>
                            <span class="text-blue-200">{{ $page.props.web_settings.contact_telp }}</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center mb-3">
                                <i class="fa-solid fa-envelope text-black text-lg"></i>
                            </div>
                            <span class="text-blue-200">{{ $page.props.web_settings.contact_email }}</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center mb-3">
                                <i class="fa-solid fa-map-marker-alt text-black text-lg"></i>
                            </div>
                            <span class="text-blue-200">Lokasi Strategis</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Brosur Download Section -->
        <section class="py-20 bg-gradient-to-br from-blue-900 via-indigo-900 to-purple-900 relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-10 left-10 w-32 h-32 bg-white rounded-full"></div>
                <div class="absolute bottom-20 right-20 w-24 h-24 bg-yellow-400 rounded-full"></div>
                <div class="absolute top-1/2 left-1/4 w-16 h-16 bg-blue-400 rounded-full"></div>
            </div>

            <div class="container mx-auto px-6 relative z-10" data-aos="fade-up" data-aos-duration="2000">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Left Content -->
                    <div class="text-white">
                        <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                            Ketahui lebih banyak informasi pendaftaran di
                            <span class="text-yellow-400"
                                style="font-family: 'Futura', 'Arial', sans-serif;">POLSA</span>
                        </h2>
                        <p class="text-xl text-blue-200 mb-8 leading-relaxed">
                            Unduh informasi brosur terbaru POLSA untuk mengetahui program studi, fasilitas, dan
                            informasi lengkap tentang pendaftaran mahasiswa baru.
                        </p>

                        <!-- Download Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4">
                            <button v-if="brosur" @click="download('brosur')"
                                class="inline-flex items-center px-8 py-4 bg-orange-500 hover:bg-orange-600 text-white font-bold text-lg rounded-full transition-all duration-300 transform hover:scale-105 shadow-2xl group">
                                <i class="fa-solid fa-download mr-3 group-hover:animate-bounce"></i>
                                Unduh brosur terbaru disini
                            </button>
                            <div v-else
                                class="inline-flex items-center px-8 py-4 bg-gray-400 text-white font-bold text-lg rounded-full cursor-not-allowed">
                                <i class="fa-solid fa-exclamation-triangle mr-3"></i>
                                Brosur belum tersedia
                            </div>

                            <a v-if="brosur" :href="brosur" target="_blank"
                                class="inline-flex items-center px-8 py-4 border-2 border-white text-white hover:bg-white hover:text-blue-900 font-semibold text-lg rounded-full transition-all duration-300">
                                <i class="fa-solid fa-eye mr-3"></i>
                                Lihat Preview
                            </a>
                            <div v-else
                                class="inline-flex items-center px-8 py-4 border-2 border-gray-400 text-gray-400 font-semibold text-lg rounded-full cursor-not-allowed">
                                <i class="fa-solid fa-eye-slash mr-3"></i>
                                Preview tidak tersedia
                            </div>

                            <button v-if="rincian_biaya" @click="download('rincian_biaya')"
                                class="inline-flex items-center px-8 py-4 bg-green-500 hover:bg-green-600 text-white font-bold text-lg rounded-full transition-all duration-300 transform hover:scale-105 shadow-2xl group">
                                <i class="fa-solid fa-file-invoice-dollar mr-3 group-hover:animate-bounce"></i>
                                Unduh rincian biaya
                            </button>
                            <div v-else
                                class="inline-flex items-center px-8 py-4 bg-gray-400 text-white font-bold text-lg rounded-full cursor-not-allowed">
                                <i class="fa-solid fa-exclamation-triangle mr-3"></i>
                                Rincian biaya belum tersedia
                            </div>
                        </div>

                        <!-- Additional Info -->
                        <div class="mt-8 pt-8 border-t border-blue-700">
                            <div class="grid grid-cols-2 gap-6 text-center">
                                <div>
                                    <div class="text-2xl font-bold text-yellow-400 mb-1">PDF</div>
                                    <div class="text-sm text-blue-200">Format File</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-yellow-400 mb-1">{{
                                        $page.props.web_settings.academic_year || '2025/2026' }}</div>
                                    <div class="text-sm text-blue-200">Tahun Akademik</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Content - Flip Card -->
                    <div class="relative">
                        <!-- Flip Toggle Button - di atas kartu -->
                        <div class="flex justify-center mb-4 gap-3">
                            <button @click="cardFlipped = false"
                                :class="!cardFlipped ? 'bg-yellow-400 text-blue-900' : 'bg-white/20 text-white'"
                                class="px-5 py-2 rounded-full font-semibold text-sm transition-all duration-300 flex items-center gap-2">
                                <i class="fa-solid fa-image"></i> Brosur
                            </button>
                            <button @click="cardFlipped = true"
                                :class="cardFlipped ? 'bg-yellow-400 text-blue-900' : 'bg-white/20 text-white'"
                                class="px-5 py-2 rounded-full font-semibold text-sm transition-all duration-300 flex items-center gap-2">
                                <i class="fa-solid fa-file-invoice-dollar"></i> Rincian Biaya
                            </button>
                        </div>

                        <!-- Flip Card Container -->
                        <div class="flip-card relative" :class="{ 'is-flipped': cardFlipped }"
                            style="perspective: 1200px;">
                            <div class="flip-card-inner" style="transform-style: preserve-3d; transition: transform 0.6s ease; position: relative; width: 100%;"
                                :style="cardFlipped ? 'transform: rotateY(180deg)' : 'transform: rotateY(0deg)'">

                                <!-- Front: Brosur/Flayer -->
                                <div class="flip-card-front" style="backface-visibility: hidden; -webkit-backface-visibility: hidden;">
                                    <div class="relative transform rotate-3 hover:rotate-0 transition-transform duration-500">
                                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                                            <img :src="brosur || '/images/flayer1.jpeg'" alt="Brosur POLSA 2026"
                                                class="w-full h-auto object-cover" />
                                        </div>
                                        <div class="absolute -top-4 -right-4 w-20 h-20 bg-yellow-400 rounded-full opacity-80 animate-pulse"></div>
                                        <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-orange-500 rounded-full opacity-60 animate-bounce"></div>
                                    </div>
                                </div>

                                <!-- Back: Rincian Biaya -->
                                <div class="flip-card-back absolute top-0 left-0 w-full"
                                    style="backface-visibility: hidden; -webkit-backface-visibility: hidden; transform: rotateY(180deg);">
                                    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                                        <img v-if="rincian_biaya" :src="rincian_biaya" alt="Rincian Biaya POLSA"
                                            class="w-full h-auto object-cover" />
                                        <div v-else class="flex flex-col items-center justify-center p-16 text-gray-400">
                                            <i class="fa-solid fa-file-invoice-dollar text-6xl mb-4"></i>
                                            <p class="text-lg font-semibold">Rincian biaya belum tersedia</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Small Cards -->
                        <div class="absolute top-8 -left-8 transform -rotate-12 hidden lg:block">
                            <div class="bg-white rounded-lg shadow-lg p-4 w-32">
                                <div class="text-xs text-gray-600 mb-1">Program Studi</div>
                                <div class="text-sm font-bold text-blue-900">5 Prodi</div>
                            </div>
                        </div>
                        <div class="absolute bottom-16 -right-8 transform rotate-12 hidden lg:block">
                            <div class="bg-white rounded-lg shadow-lg p-4 w-32">
                                <div class="text-xs text-gray-600 mb-1">Fasilitas</div>
                                <div class="text-sm font-bold text-blue-900">Modern</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </HomeLayout>
</template>

<style scoped>
/* Carousel Navigation Styling */
:deep(.carousel__prev),
:deep(.carousel__next) {
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(10px);
    border-radius: 50%;
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.8);
    width: 60px;
    height: 60px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 20px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    display: flex !important;
    align-items: center;
    justify-content: center;
}

:deep(.carousel__prev:hover),
:deep(.carousel__next:hover) {
    background: rgba(0, 0, 0, 0.8);
    border-color: rgba(255, 255, 255, 1);
    transform: scale(1.1);
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.4);
}

:deep(.carousel__prev:active),
:deep(.carousel__next:active) {
    transform: scale(0.95);
}

/* Carousel Pagination Styling */
:deep(.carousel__pagination) {
    padding: 20px 0;
    position: absolute;
    bottom: 40px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 20;
    display: flex;
    gap: 10px;
}

:deep(.carousel__pagination-button) {
    all: unset !important;
    background: rgba(255, 255, 255, 0.6) !important;
    border: none !important;
    border-radius: 50% !important;
    width: 10px !important;
    height: 10px !important;
    margin: 0 !important;
    padding: 0 !important;
    transition: all 0.3s ease !important;
    cursor: pointer !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2) !important;
    display: block !important;
    position: relative !important;
}

:deep(.carousel__pagination-button::before) {
    display: none !important;
}

:deep(.carousel__pagination-button::after) {
    display: none !important;
}

:deep(.carousel__pagination-button--active) {
    background: white !important;
    transform: scale(1.5) !important;
    box-shadow: 0 4px 12px rgba(255, 255, 255, 0.4) !important;
}

:deep(.carousel__pagination-button:hover) {
    background: rgba(255, 255, 255, 0.9) !important;
    transform: scale(1.2) !important;
}

/* Slide transition effects */
:deep(.carousel__slide) {
    transition: all 0.6s ease-in-out;
}

@media (max-width: 768px) {
    :deep(.carousel__prev),
    :deep(.carousel__next) {
        display: none !important;
    }
}
</style>
