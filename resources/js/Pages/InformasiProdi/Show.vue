<script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    prodi: { type: Object, required: true },
});

// Accordion state
const openAccordion = ref(null);
const toggleAccordion = (key) => {
    openAccordion.value = openAccordion.value === key ? null : key;
};
</script>

<template>
    <Head :title="prodi.nama_prodi" />
    <HomeLayout>
        <!-- Breadcrumb -->
        <div class="bg-gray-100 py-3 px-6 mt-24">
            <div class="max-w-5xl mx-auto text-sm text-gray-500 flex items-center gap-2">
                <Link href="/" class="hover:text-indigo-600">Beranda</Link>
                <i class="fas fa-chevron-right text-xs"></i>
                <Link :href="route('informasi-prodi.public.index')" class="hover:text-indigo-600">Program Studi</Link>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-700 font-medium">{{ prodi.nama_prodi }}</span>
            </div>
        </div>

        <section class="pt-4 pb-12">
            <div class="max-w-5xl mx-auto px-6">
                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Foto -->
                    <div class="md:w-80 flex-shrink-0">
                        <div class="rounded-2xl overflow-hidden shadow-lg h-64 md:h-80 bg-gradient-to-br from-blue-500 to-indigo-700">
                            <img v-if="prodi.foto_url" :src="prodi.foto_url" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-white text-6xl opacity-40"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="flex-1">
                        <span v-if="prodi.jenjang"
                            class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                            {{ prodi.jenjang }}
                        </span>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">{{ prodi.nama_prodi }}</h1>

                        <div class="flex flex-wrap gap-3 mb-4">
                            <span v-if="prodi.akreditasi"
                                class="flex items-center gap-1 text-sm font-semibold bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full">
                                <i class="fas fa-star text-yellow-500"></i> {{ prodi.akreditasi }}
                            </span>
                            <span v-if="prodi.fakultas"
                                class="flex items-center gap-1 text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                                <i class="fas fa-building text-gray-400"></i> {{ prodi.fakultas }}
                            </span>
                        </div>

                        <p class="text-gray-600 leading-relaxed">{{ prodi.deskripsi }}</p>
                    </div>
                </div>

                <!-- Accordions -->
                <div class="mt-10 space-y-3">
                    <!-- Prospek Karir -->
                    <div v-if="prodi.prospek_karir && prodi.prospek_karir.length > 0"
                        class="border border-gray-200 rounded-xl overflow-hidden">
                        <button @click="toggleAccordion('prospek')"
                            class="w-full flex items-center justify-between px-6 py-4 bg-indigo-700 text-white font-semibold text-left">
                            <span><i class="fas fa-briefcase mr-2"></i> Prospek Karir</span>
                            <i class="fas transition-transform duration-200"
                                :class="openAccordion === 'prospek' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                        <div v-show="openAccordion === 'prospek'" class="px-6 py-4 bg-white">
                            <ul class="space-y-4">
                                <li v-for="(p, i) in prodi.prospek_karir" :key="i">
                                    <p class="font-semibold text-gray-800">{{ p.judul }}</p>
                                    <p class="text-sm text-gray-600 mt-1">{{ p.deskripsi }}</p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Keunggulan -->
                    <div v-if="prodi.keunggulan && prodi.keunggulan.length > 0"
                        class="border border-gray-200 rounded-xl overflow-hidden">
                        <button @click="toggleAccordion('keunggulan')"
                            class="w-full flex items-center justify-between px-6 py-4 bg-indigo-700 text-white font-semibold text-left">
                            <span><i class="fas fa-trophy mr-2"></i> Keunggulan Program</span>
                            <i class="fas transition-transform duration-200"
                                :class="openAccordion === 'keunggulan' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                        <div v-show="openAccordion === 'keunggulan'" class="px-6 py-4 bg-white">
                            <ul class="space-y-4">
                                <li v-for="(k, i) in prodi.keunggulan" :key="i">
                                    <p class="font-semibold text-gray-800">{{ k.judul }}</p>
                                    <p class="text-sm text-gray-600 mt-1">{{ k.deskripsi }}</p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    <div v-if="prodi.fasilitas && prodi.fasilitas.length > 0"
                        class="border border-gray-200 rounded-xl overflow-hidden">
                        <button @click="toggleAccordion('fasilitas')"
                            class="w-full flex items-center justify-between px-6 py-4 bg-indigo-700 text-white font-semibold text-left">
                            <span><i class="fas fa-building mr-2"></i> Fasilitas</span>
                            <i class="fas transition-transform duration-200"
                                :class="openAccordion === 'fasilitas' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                        <div v-show="openAccordion === 'fasilitas'" class="px-6 py-4 bg-white">
                            <ul class="grid grid-cols-2 gap-2">
                                <li v-for="(f, i) in prodi.fasilitas" :key="i"
                                    class="flex items-center gap-2 text-sm text-gray-700">
                                    <i class="fas fa-check-circle text-green-500"></i> {{ f }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Back button -->
                <div class="mt-10">
                    <Link :href="route('welcome')"
                        class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium">
                        <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
                    </Link>
                </div>
            </div>
        </section>
    </HomeLayout>
</template>
