<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    status: Number,
});
</script>

<template>
    <Head title="404 - Halaman Tidak Ditemukan" />
    
    <div class="min-h-screen bg-gray-100 flex items-center justify-center px-4">
        <div class="max-w-lg mx-auto text-center">
            <!-- Error Icon -->
            <div class="mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-red-100 rounded-full mb-6">
                    <i class="fas fa-exclamation-triangle text-4xl text-red-500"></i>
                </div>
                
                <h1 class="text-6xl font-bold text-gray-800 mb-4">404</h1>
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">
                    Halaman Tidak Ditemukan
                </h2>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Maaf, halaman yang Anda cari tidak dapat ditemukan. 
                    Mungkin halaman telah dipindahkan, dihapus, atau URL yang Anda masukkan salah.
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div class="space-y-4">
                <Link href="/" 
                      class="inline-flex items-center justify-center bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Beranda
                </Link>
                
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <button @click="$router.go(-1)" 
                            class="inline-flex items-center justify-center bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Halaman Sebelumnya
                    </button>
                    
                    <Link href="/dashboard" 
                          class="inline-flex items-center justify-center bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded transition duration-300">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Dashboard
                    </Link>
                </div>
            </div>
            
            <!-- Help Text -->
            <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-700">
                    <i class="fas fa-info-circle mr-2"></i>
                    Jika Anda yakin ini adalah kesalahan sistem, silakan hubungi administrator atau tim support.
                </p>
            </div>
            
            <!-- Additional Links -->
            <div class="mt-6 text-sm text-gray-500">
                <p class="mb-2">Atau coba kunjungi:</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <Link href="/scholarships" class="text-blue-500 hover:text-blue-700 hover:underline">
                        <i class="fas fa-graduation-cap mr-1"></i>
                        Beasiswa
                    </Link>
                    <Link href="/profile" class="text-blue-500 hover:text-blue-700 hover:underline">
                        <i class="fas fa-user mr-1"></i>
                        Profil
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Custom animations */
@keyframes bounce {
    0%, 20%, 53%, 80%, 100% {
        transform: translate3d(0,0,0);
    }
    40%, 43% {
        transform: translate3d(0, -30px, 0);
    }
    70% {
        transform: translate3d(0, -15px, 0);
    }
    90% {
        transform: translate3d(0, -4px, 0);
    }
}

.fa-exclamation-triangle {
    animation: bounce 2s infinite;
}
</style>