<script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { Head, Link } from "@inertiajs/vue3";

defineProps({
    prodi: { type: Array, default: () => [] },
});

const akreditasiColor = (a) => {
    const map = {
        'Unggul': 'bg-yellow-400 text-yellow-900',
        'Baik Sekali': 'bg-green-400 text-green-900',
        'Baik': 'bg-blue-400 text-blue-900',
        'A': 'bg-yellow-400 text-yellow-900',
        'B': 'bg-green-400 text-green-900',
        'C': 'bg-gray-400 text-gray-900',
    };
    return map[a] || 'bg-gray-300 text-gray-800';
};
</script>

<template>
    <Head title="Program Studi" />
    <HomeLayout>
        <!-- Hero -->
        <section class="bg-gradient-to-br from-blue-900 to-indigo-800 pt-36 pb-20 text-white text-center">
            <div class="max-w-4xl mx-auto px-6">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Program Studi</h1>
                <p class="text-blue-200 text-lg">Temukan program studi yang sesuai dengan passion dan tujuan karirmu</p>
            </div>
        </section>

        <!-- Grid Prodi -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-6">
                <div v-if="prodi.length === 0" class="text-center py-20 text-gray-400">
                    <i class="fas fa-graduation-cap text-6xl mb-4"></i>
                    <p class="text-xl">Informasi program studi belum tersedia.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="item in prodi" :key="item.id"
                        class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                        <!-- Foto -->
                        <div class="relative h-52 bg-gradient-to-br from-blue-500 to-indigo-700 overflow-hidden">
                            <img v-if="item.foto_url" :src="item.foto_url"
                                class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500" />
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-white text-5xl opacity-40"></i>
                            </div>
                            <!-- Overlay nama -->
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                                <p class="text-white text-xs uppercase tracking-wide opacity-80">{{ item.jenjang }}</p>
                                <h3 class="text-white font-bold text-xl leading-tight">{{ item.nama_prodi }}</h3>
                            </div>
                            <!-- Badge akreditasi -->
                            <span v-if="item.akreditasi"
                                :class="akreditasiColor(item.akreditasi)"
                                class="absolute top-3 right-3 text-xs font-bold px-2 py-1 rounded-full">
                                ★ {{ item.akreditasi }}
                            </span>
                        </div>

                        <!-- Content -->
                        <div class="p-5">
                            <div v-if="item.fakultas" class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                                <i class="fas fa-building text-xs"></i>
                                <span class="uppercase text-xs font-semibold tracking-wide">Fakultas</span>
                                <span class="font-medium text-gray-700">{{ item.fakultas }}</span>
                            </div>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ item.deskripsi }}</p>
                            <Link :href="route('informasi-prodi.public.show', item.id)"
                                class="w-full block text-center bg-yellow-400 hover:bg-yellow-500 text-yellow-900 font-semibold py-2.5 px-4 rounded-lg transition-colors duration-200 text-sm">
                                Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </HomeLayout>
</template>
