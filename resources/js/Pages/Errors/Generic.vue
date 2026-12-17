<script setup>
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    status: Number,
    message: String,
    title: String,
});

const getErrorIcon = (status) => {
    const icons = {
        401: 'fas fa-lock',
        403: 'fas fa-ban',
        404: 'fas fa-exclamation-triangle',
        500: 'fas fa-server',
        503: 'fas fa-tools'
    };
    return icons[status] || 'fas fa-exclamation-circle';
};

const getErrorColor = (status) => {
    const colors = {
        401: 'text-yellow-500',
        403: 'text-red-500',
        404: 'text-orange-500',
        500: 'text-red-600',
        503: 'text-blue-500'
    };
    return colors[status] || 'text-gray-500';
};
</script>

<template>
    <Head :title="`${status} - ${title}`" />
    
    <div class="min-h-screen bg-gray-100 flex items-center justify-center px-4">
        <div class="max-w-lg mx-auto text-center">
            <!-- Error Icon -->
            <div class="mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                    <i :class="[getErrorIcon(status), getErrorColor(status)]" class="text-4xl"></i>
                </div>
                
                <h1 class="text-6xl font-bold text-gray-800 mb-4">{{ status }}</h1>
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">
                    {{ title }}
                </h2>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    {{ message }}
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
                    
                    <button @click="window.location.reload()" 
                            class="inline-flex items-center justify-center bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded transition duration-300">
                        <i class="fas fa-redo mr-2"></i>
                        Muat Ulang
                    </button>
                </div>
            </div>
            
            <!-- Help Text -->
            <div class="mt-8 p-4 bg-yellow-50 rounded-lg" v-if="status >= 500">
                <p class="text-sm text-yellow-700">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Jika masalah ini terus berlanjut, silakan hubungi administrator sistem.
                </p>
            </div>
            
            <div class="mt-8 p-4 bg-blue-50 rounded-lg" v-else-if="status === 403">
                <p class="text-sm text-blue-700">
                    <i class="fas fa-info-circle mr-2"></i>
                    Jika Anda yakin memiliki akses, silakan login ulang atau hubungi administrator.
                </p>
            </div>
            
            <!-- Additional Links -->
            <div class="mt-6 text-sm text-gray-500" v-if="status !== 500">
                <p class="mb-2">Atau coba kunjungi:</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <Link href="/dashboard" class="text-blue-500 hover:text-blue-700 hover:underline">
                        <i class="fas fa-tachometer-alt mr-1"></i>
                        Dashboard
                    </Link>
                    <Link href="/scholarships" class="text-blue-500 hover:text-blue-700 hover:underline">
                        <i class="fas fa-graduation-cap mr-1"></i>
                        Beasiswa
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Custom animations */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: .5;
    }
}

.fa-server, .fa-tools {
    animation: pulse 2s infinite;
}
</style>