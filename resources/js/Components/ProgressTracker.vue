<script setup>
import { computed } from 'vue';

const props = defineProps({
    currentStep: {
        type: Number,
        default: 1
    },
    userType: {
        type: String,
        default: 'regular' // 'regular' or 'scholarship'
    },
    formData: {
        type: Object,
        default: () => ({})
    },
    paymentStatus: {
        type: String,
        default: 'pending' // 'pending', 'paid', 'verified'
    },
    examStatus: {
        type: String,
        default: 'not_started' // 'not_started', 'in_progress', 'completed'
    },
    admissionStatus: {
        type: String,
        default: 'pending' // 'pending', 'accepted', 'rejected'
    },
    registrationStatus: {
        type: String,
        default: 'not_started' // 'not_started', 'in_progress', 'completed'
    }
});

// Define steps for regular students
const regularSteps = [
    {
        id: 1,
        title: 'Pilih Gelombang',
        description: 'Pilih gelombang dan program studi',
        icon: 'fa-user-plus',
        key: 'registration'
    },
    {
        id: 2,
        title: 'Isi Data Diri',
        description: 'Lengkapi formulir data pribadi',
        icon: 'fa-id-card',
        key: 'personal_data'
    },
    {
        id: 3,
        title: 'Pembayaran',
        description: 'Bayar biaya pendaftaran',
        icon: 'fa-credit-card',
        key: 'payment'
    },
    {
        id: 4,
        title: 'Ujian/Tes',
        description: 'Ikuti tes seleksi masuk',
        icon: 'fa-clipboard-check',
        key: 'exam'
    },
    {
        id: 5,
        title: 'Pengumuman',
        description: 'Menunggu hasil seleksi',
        icon: 'fa-bullhorn',
        key: 'announcement'
    },
    {
        id: 6,
        title: 'Registrasi Ulang',
        description: 'Daftar ulang jika diterima',
        icon: 'fa-graduation-cap',
        key: 'final_registration'
    }
];

// Define steps for scholarship students
const scholarshipSteps = [
    {
        id: 1,
        title: 'Daftar Beasiswa',
        description: 'Pilih program beasiswa',
        icon: 'fa-award',
        key: 'scholarship_application'
    },
    {
        id: 2,
        title: 'Isi Data KIP',
        description: 'Lengkapi data beasiswa',
        icon: 'fa-id-card',
        key: 'scholarship_data'
    },
    {
        id: 3,
        title: 'Verifikasi Dokumen',
        description: 'Upload dokumen pendukung',
        icon: 'fa-file-upload',
        key: 'document_verification'
    },
    {
        id: 4,
        title: 'Review Admin',
        description: 'Menunggu review admin',
        icon: 'fa-user-check',
        key: 'admin_review'
    },
    {
        id: 5,
        title: 'Isi Data Diri',
        description: 'Lengkapi formulir data pribadi',
        icon: 'fa-id-card-alt',
        key: 'personal_data'
    },
    {
        id: 6,
        title: 'Pengumuman',
        description: 'Hasil seleksi beasiswa',
        icon: 'fa-bullhorn',
        key: 'scholarship_announcement'
    },
    {
        id: 7,
        title: 'Pemberian NIM',
        description: 'Mendapat NIM mahasiswa',
        icon: 'fa-graduation-cap',
        key: 'nim_assignment'
    }
];

const steps = computed(() => {
    return props.userType === 'scholarship' ? scholarshipSteps : regularSteps;
});

const getStepStatus = (step) => {
    const stepId = step.id;
    const currentStep = props.currentStep;

    // Special handling for scholarship steps
    if (props.userType === 'scholarship') {
        // Step 1: Always completed if user has applied
        if (stepId === 1 && currentStep >= 2) {
            return 'completed';
        }

        // Step 2: Completed if data KIP filled
        if (stepId === 2 && currentStep >= 3) {
            return 'completed';
        }

        // Step 3: Completed if documents verified
        if (stepId === 3 && currentStep >= 4) {
            return 'completed';
        }

        // Step 4: Current if in review, completed if decided
        if (stepId === 4) {
            if (currentStep === 4) return 'current';
            if (currentStep > 4) return 'completed';
        }

        // Step 5: Isi Data Diri (setelah beasiswa disetujui)
        if (stepId === 5) {
            if (currentStep === 5) return 'current';
            if (currentStep > 5) return 'completed';
        }

        // Step 6: Pengumuman
        if (stepId === 6) {
            if (currentStep === 6) {
                return props.admissionStatus === 'rejected' ? 'rejected' : 'current';
            }
            if (currentStep > 6) return 'completed';
        }

        // Step 7: Pemberian NIM
        if (stepId === 7) {
            if (currentStep === 7) {
                return props.registrationStatus === 'completed' ? 'completed' : 'current';
            }
        }
    }

    // Default logic for regular students
    // Step 6 (Registrasi Ulang): selesai jika NIM sudah diterbitkan
    if (stepId === 6 && props.registrationStatus === 'completed') {
        return 'completed';
    }

    if (stepId < currentStep) {
        return 'completed';
    } else if (stepId === currentStep) {
        return 'current';
    } else {
        return 'pending';
    }
};

const getStepColor = (step) => {
    const status = getStepStatus(step);

    switch (status) {
        case 'completed':
            return 'bg-green-500 border-green-500 text-white';
        case 'current':
            return 'bg-blue-500 border-blue-500 text-white animate-pulse';
        case 'rejected':
            return 'bg-red-500 border-red-500 text-white';
        case 'pending':
            return 'bg-gray-200 border-gray-300 text-gray-500';
        default:
            return 'bg-gray-200 border-gray-300 text-gray-500';
    }
};

const getConnectorColor = (step) => {
    const status = getStepStatus(step);
    if (status === 'completed') return 'bg-green-500';
    if (status === 'rejected') return 'bg-red-500';
    return 'bg-gray-300';
};

const getStepIcon = (step) => {
    const status = getStepStatus(step);

    if (status === 'completed') {
        return 'fa-check';
    } else if (status === 'current') {
        return step.icon;
    } else {
        return step.icon;
    }
};

const getCurrentStepInfo = computed(() => {
    const current = steps.value.find(step => step.id === props.currentStep);
    return current || steps.value[0];
});
</script>

<template>
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Status Pendaftaran</h3>
            <div class="flex items-center space-x-2">
                <div class="flex-1 bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-500 h-2 rounded-full transition-all duration-500"
                        :style="{ width: `${(currentStep / steps.length) * 100}%` }"></div>
                </div>
                <span class="text-sm font-medium text-gray-600">
                    {{ currentStep }}/{{ steps.length }}
                </span>
            </div>
        </div>

        <!-- Current Step Highlight -->
        <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <div class="flex items-center space-x-3">
                <div
                    :class="['w-10 h-10 rounded-full flex items-center justify-center', getStepColor(getCurrentStepInfo)]">
                    <i :class="['fas', getStepIcon(getCurrentStepInfo)]"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900">{{ getCurrentStepInfo.title }}</h4>
                    <p class="text-sm text-gray-600">{{ getCurrentStepInfo.description }}</p>
                </div>
            </div>
        </div>

        <!-- Steps Timeline -->
        <div class="space-y-4">
            <div v-for="(step, index) in steps" :key="step.id" class="relative flex items-center space-x-4">
                <!-- Step Circle -->
                <div class="relative z-10">
                    <div
                        :class="['w-8 h-8 rounded-full border-2 flex items-center justify-center transition-all duration-300', getStepColor(step)]">
                        <i :class="['fas text-xs', getStepIcon(step)]"></i>
                    </div>
                </div>

                <!-- Connector Line -->
                <div v-if="index < steps.length - 1"
                    :class="['absolute left-4 top-8 w-0.5 h-8 transition-all duration-300', getConnectorColor(step)]">
                </div>

                <!-- Step Content -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4
                                :class="['font-medium', getStepStatus(step) === 'completed' ? 'text-green-700' : getStepStatus(step) === 'current' ? 'text-blue-700' : 'text-gray-500']">
                                {{ step.title }}
                            </h4>
                            <p
                                :class="['text-sm', getStepStatus(step) === 'completed' ? 'text-green-600' : getStepStatus(step) === 'current' ? 'text-blue-600' : 'text-gray-400']">
                                {{ step.description }}
                            </p>
                        </div>

                        <!-- Status Badge -->
                        <div v-if="getStepStatus(step) === 'completed'"
                            class="flex items-center space-x-1 text-green-600">
                            <i class="fas fa-check-circle text-sm"></i>
                            <span class="text-xs font-medium">Selesai</span>
                        </div>
                        <div v-else-if="getStepStatus(step) === 'current'"
                            class="flex items-center space-x-1 text-blue-600">
                            <i class="fas fa-clock text-sm"></i>
                            <span class="text-xs font-medium">Sedang Proses</span>
                        </div>
                        <div v-else-if="getStepStatus(step) === 'rejected'"
                            class="flex items-center space-x-1 text-red-600">
                            <i class="fas fa-times-circle text-sm"></i>
                            <span class="text-xs font-medium">Ditolak</span>
                        </div>
                        <div v-else class="flex items-center space-x-1 text-gray-400">
                            <i class="fas fa-hourglass-start text-sm"></i>
                            <span class="text-xs font-medium">Menunggu</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NIM Info (if user has NIM) -->
        <div v-if="$page.props.auth.user.nim" class="mt-6 p-3 bg-green-50 rounded-lg border border-green-200">
            <div class="flex items-center justify-center space-x-2">
                <i class="fas fa-graduation-cap text-green-600"></i>
                <div class="text-center">
                    <div class="text-xs text-green-600 font-medium">NIM Anda</div>
                    <div class="text-sm font-bold text-green-700">{{ $page.props.auth.user.nim }}</div>
                </div>
            </div>
        </div>

        <!-- Progress Summary -->
        <div class="mt-6 pt-4 border-t border-gray-200">
            <div class="grid grid-cols-4 gap-2 text-center">
                <div>
                    <div class="text-lg font-bold text-green-600">{{steps.filter(s => getStepStatus(s) ===
                        'completed').length}}</div>
                    <div class="text-xs text-gray-500">Selesai</div>
                </div>
                <div>
                    <div class="text-lg font-bold text-blue-600">{{steps.filter(s => getStepStatus(s) ===
                        'current').length}}</div>
                    <div class="text-xs text-gray-500">Proses</div>
                </div>
                <div v-if="steps.filter(s => getStepStatus(s) === 'rejected').length > 0">
                    <div class="text-lg font-bold text-red-600">{{steps.filter(s => getStepStatus(s) ===
                        'rejected').length}}</div>
                    <div class="text-xs text-gray-500">Ditolak</div>
                </div>
                <div v-else>
                    <div class="text-lg font-bold text-gray-400">{{steps.filter(s => getStepStatus(s) ===
                        'pending').length}}</div>
                    <div class="text-xs text-gray-500">Menunggu</div>
                </div>
            </div>
        </div>
    </div>
</template>