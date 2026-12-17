<script setup>
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";
import HomeLayout from "@/Layouts/HomeLayout.vue";

const props = defineProps({
    jalurPendaftaran: {
        type: Array,
        default: () => [],
    },
});

const isLoggedIn = !!usePage().props.auth?.user;

const form = useForm({ slug: '' });

const savePath = (slug) => {
    form.slug = slug;
    form.post(route('register.save-path'));
};

const warnaMap = {
    'from-blue-500 to-blue-700': { bg: 'bg-blue-600', hover: 'hover:bg-blue-700', border: 'border-blue-500', text: 'text-blue-600', light: 'bg-blue-50' },
    'from-orange-500 to-red-600': { bg: 'bg-orange-500', hover: 'hover:bg-orange-600', border: 'border-orange-500', text: 'text-orange-600', light: 'bg-orange-50' },
    'from-green-500 to-emerald-700': { bg: 'bg-green-600', hover: 'hover:bg-green-700', border: 'border-green-500', text: 'text-green-600', light: 'bg-green-50' },
    'from-purple-500 to-purple-700': { bg: 'bg-purple-600', hover: 'hover:bg-purple-700', border: 'border-purple-500', text: 'text-purple-600', light: 'bg-purple-50' },
    'from-red-500 to-red-700': { bg: 'bg-red-600', hover: 'hover:bg-red-700', border: 'border-red-500', text: 'text-red-600', light: 'bg-red-50' },
    'from-indigo-500 to-indigo-700': { bg: 'bg-indigo-600', hover: 'hover:bg-indigo-700', border: 'border-indigo-500', text: 'text-indigo-600', light: 'bg-indigo-50' },
};

const getWarna = (warna) => warnaMap[warna] || warnaMap['from-blue-500 to-blue-700'];
</script>

<template>

    <Head title="Pilih Jalur Pendaftaran" />
    <HomeLayout>
        <section class="min-h-screen bg-gradient-to-b from-gray-50 to-white py-16 px-4">
            <div class="max-w-5xl mx-auto">
                <!-- Header -->
                <div class="text-center mb-12">
                    <span
                        class="inline-block bg-yellow-100 text-yellow-800 text-sm font-semibold px-4 py-1 rounded-full mb-4">
                        Langkah 1 dari 2
                    </span>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">
                        Pilih Jalur Pendaftaran
                    </h1>
                    <p class="text-gray-500 text-lg max-w-xl mx-auto">
                        Pastikan kamu memilih jalur yang tepat sebelum mendaftar. Baca keterangan masing-masing jalur
                        dengan teliti.
                    </p>
                </div>

                <!-- Peringatan KIP -->
                <div
                    class="bg-amber-50 border border-amber-300 rounded-xl p-4 mb-10 flex gap-3 items-start max-w-3xl mx-auto">
                    <i class="fas fa-exclamation-triangle text-amber-500 text-xl mt-0.5 flex-shrink-0"></i>
                    <div>
                        <p class="font-semibold text-amber-800">Silahkan pilih jalur Pendaftaran sesuai dengan pilihan anda!</p>
                        <p class="text-amber-700 text-sm mt-1">
                            Jika kamu memiliki KIP atau ingin mendaftar beasiswa, pilih <strong>"Jalur
                                Beasiswa"</strong>.
                        </p>
                    </div>
                </div>

                <!-- Kartu Jalur -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6 max-w-3xl mx-auto"
                    :class="jalurPendaftaran.length >= 3 ? 'lg:grid-cols-3 max-w-5xl' : ''">
                    <div v-for="jalur in jalurPendaftaran" :key="jalur.id"
                        class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border-2 overflow-hidden flex flex-col"
                        :class="getWarna(jalur.warna).border">
                        <!-- Header kartu -->
                        <div :class="`bg-gradient-to-br ${jalur.warna} p-5 text-white`">
                            <h2 class="text-xl font-bold">{{ jalur.nama }}</h2>
                            <p class="text-white/80 text-sm mt-1">{{ jalur.deskripsi }}</p>
                        </div>
                        <!-- Body kartu -->
                        <div class="p-5 flex flex-col flex-1">
                            <ul class="space-y-2 mb-5 flex-1">
                                <li v-for="(p, i) in (jalur.persyaratan || [])" :key="i"
                                    class="flex items-start gap-2 text-sm text-gray-600">
                                    <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                                    {{ p }}
                                </li>
                            </ul>

                            <!-- Tombol khusus beasiswa -->
                            <template v-if="jalur.slug === 'scholarship'">
                                <!-- Sudah login via Google → simpan path lalu ke beasiswa -->
                                <button v-if="isLoggedIn" @click="savePath(jalur.slug)"
                                    :class="`w-full text-white font-semibold py-3 px-4 rounded-xl transition-colors ${getWarna(jalur.warna).bg} ${getWarna(jalur.warna).hover}`">
                                    <i class="fas fa-award mr-2"></i> Pilih Jalur Ini
                                </button>
                                <!-- Belum login → ke halaman beasiswa -->
                                <Link v-else :href="route('scholarships.index')"
                                    :class="`w-full block text-center text-white font-semibold py-3 px-4 rounded-xl transition-colors ${getWarna(jalur.warna).bg} ${getWarna(jalur.warna).hover}`">
                                    <i class="fas fa-award mr-2"></i> Daftar Beasiswa
                                </Link>
                                <p class="text-xs text-center text-gray-400 mt-2">
                                    Kamu akan diarahkan ke halaman beasiswa
                                </p>
                            </template>

                            <!-- Tombol jalur lainnya -->
                            <template v-else>
                                <!-- Sudah login via Google → simpan path langsung -->
                                <button v-if="isLoggedIn" @click="savePath(jalur.slug)"
                                    :class="`w-full text-white font-semibold py-3 px-4 rounded-xl transition-colors ${getWarna(jalur.warna).bg} ${getWarna(jalur.warna).hover}`">
                                    <i class="fas fa-user-plus mr-2"></i> Pilih Jalur Ini
                                </button>
                                <!-- Belum login → ke register dengan path -->
                                <Link v-else :href="route('register') + '?path=' + jalur.slug"
                                    :class="`w-full block text-center text-white font-semibold py-3 px-4 rounded-xl transition-colors ${getWarna(jalur.warna).bg} ${getWarna(jalur.warna).hover}`">
                                    <i class="fas fa-user-plus mr-2"></i> Pilih Jalur Ini
                                </Link>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Footer info -->
                <p class="text-center text-gray-400 text-sm mt-10">
                    Sudah punya akun?
                    <Link :href="route('login')" class="text-blue-600 hover:underline font-medium">Masuk di sini</Link>
                </p>
            </div>
        </section>
    </HomeLayout>
</template>
