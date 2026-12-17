<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    userType: {
        type: String,
        default: 'regular'
    },
    currentStep: {
        type: Number,
        default: 1
    },
    formCompleted: {
        type: Boolean,
        default: false
    },
    paymentStatus: {
        type: String,
        default: 'pending'
    }
});

const getQuickActions = () => {
    const actions = [];
    
    if (props.userType === 'scholarship') {
        // Scholarship specific actions
        actions.push({
            title: 'Daftar Beasiswa',
            description: 'Pilih program beasiswa yang sesuai',
            icon: 'fa-award',
            color: 'bg-green-500 hover:bg-green-600',
            route: 'scholarships.index',
            show: props.currentStep === 1
        });
        
        actions.push({
            title: 'Lihat Surat KIP',
            description: 'Download surat pernyataan KIP',
            icon: 'fa-file-pdf',
            color: 'bg-blue-500 hover:bg-blue-600',
            route: 'scholarships.my-applications',
            show: props.currentStep >= 2
        });
        
        actions.push({
            title: 'Status Aplikasi',
            description: 'Cek status aplikasi beasiswa',
            icon: 'fa-clipboard-check',
            color: 'bg-purple-500 hover:bg-purple-600',
            route: 'scholarships.my-applications',
            show: props.currentStep >= 3
        });
    } else {
        // Regular PMB actions
        // Check if routes exist before adding actions
        try {
            if (route().has('form.submission')) {
                actions.push({
                    title: 'Pilih Gelombang',
                    description: 'Pilih gelombang dan program studi',
                    icon: 'fa-calendar-alt',
                    color: 'bg-purple-500 hover:bg-purple-600',
                    route: 'form.submission',
                    show: props.currentStep === 1
                });
            }
            
            if (route().has('form.edit')) {
                actions.push({
                    title: 'Isi Data Diri',
                    description: 'Lengkapi formulir pendaftaran',
                    icon: 'fa-id-card',
                    color: 'bg-blue-500 hover:bg-blue-600',
                    route: 'form.edit',
                    params: { id: 'personal' },
                    show: props.currentStep <= 3 // Allow until step 3 (payment)
                });
            }
            
            if (route().has('payment.index')) {
                actions.push({
                    title: 'Bayar Pendaftaran',
                    description: 'Lakukan pembayaran biaya pendaftaran',
                    icon: 'fa-credit-card',
                    color: 'bg-green-500 hover:bg-green-600',
                    route: 'payment.index',
                    show: props.currentStep === 3 && props.formCompleted
                });
            }
            
            if (route().has('exam.index')) {
                actions.push({
                    title: 'Ikuti Tes',
                    description: 'Mulai tes seleksi masuk',
                    icon: 'fa-clipboard-check',
                    color: 'bg-orange-500 hover:bg-orange-600',
                    route: 'exam.index',
                    show: props.currentStep === 4 && props.paymentStatus === 'paid'
                });
            }
            
            if (route().has('form.submission')) {
                actions.push({
                    title: 'Cek Pengumuman',
                    description: 'Lihat hasil seleksi',
                    icon: 'fa-bullhorn',
                    color: 'bg-purple-500 hover:bg-purple-600',
                    route: 'form.submission',
                    show: props.currentStep >= 5
                });
            }
        } catch (error) {
            console.warn('Some routes not available:', error);
        }
    }
    
    return actions.filter(action => action.show);
};
</script>

<template>
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
        
        <div class="space-y-3">
            <component
                v-for="action in getQuickActions()" 
                :key="action.title"
                :is="action.route && route().has(action.route) ? Link : 'div'"
                :href="action.route && route().has(action.route) ? (action.params ? route(action.route, action.params) : route(action.route)) : undefined"
                :class="['flex items-center p-4 rounded-lg transition-all duration-200 text-white', action.color, !action.route || !route().has(action.route) ? 'cursor-not-allowed opacity-50' : '']"
            >
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <i :class="['fas', action.icon]"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold">{{ action.title }}</h4>
                        <p class="text-sm opacity-90">{{ action.description }}</p>
                    </div>
                </div>
                <div class="ml-auto">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </component>
        </div>
        
        <!-- Help Section -->
        <div class="mt-6 pt-4 border-t border-gray-200">
            <div class="flex items-center space-x-2 text-gray-600">
                <i class="fas fa-question-circle"></i>
                <span class="text-sm">Butuh bantuan?</span>
            </div>
            <div class="mt-2 space-y-1">
                <a href="tel:0275-321234" class="flex items-center space-x-2 text-sm text-blue-600 hover:text-blue-800">
                    <i class="fas fa-phone text-xs"></i>
                    <span>0275-321234</span>
                </a>
                <a href="mailto:info@polsa.ac.id" class="flex items-center space-x-2 text-sm text-blue-600 hover:text-blue-800">
                    <i class="fas fa-envelope text-xs"></i>
                    <span>info@polsa.ac.id</span>
                </a>
            </div>
        </div>
    </div>
</template>