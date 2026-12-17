<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import ProgressTracker from "@/Components/ProgressTracker.vue";
import QuickActions from "@/Components/QuickActions.vue";
import { computed } from 'vue';

const props = defineProps({
    userProgress: {
        type: Object,
        default: () => ({
            currentStep: 1,
            userType: 'regular',
            paymentStatus: 'pending',
            examStatus: 'not_started',
            admissionStatus: 'pending',
            registrationStatus: 'not_started'
        })
    }
});

// Ensure userProgress has all required properties
const safeUserProgress = computed(() => ({
    currentStep: 1,
    userType: 'regular',
    paymentStatus: 'pending',
    examStatus: 'not_started',
    admissionStatus: 'pending',
    registrationStatus: 'not_started',
    ...props.userProgress
}));

// Determine current step based on user progress
const currentStep = computed(() => {
    // Use userProgress from backend if available, otherwise calculate from form data
    if (props.userProgress && props.userProgress.currentStep) {
        return props.userProgress.currentStep;
    }

    // Fallback calculation
    const user = $page.props.auth?.user;
    const form = $page.props.auth?.form;

    if (!user || !form) {
        return 1;
    }

    // Step 1: Registration (always completed if logged in)
    if (!form.already) {
        return 1; // Still need to create form
    }

    // Step 2: Personal data
    if (!form.completed) {
        return 2; // Still filling personal data
    }

    // Step 3: Payment
    if (props.userProgress?.paymentStatus === 'pending') {
        return 3; // Need to pay
    }

    // Step 4: Exam
    if (props.userProgress?.examStatus === 'not_started') {
        return 4; // Need to take exam
    }

    // Step 5: Announcement
    if (props.userProgress?.admissionStatus === 'pending') {
        return 5; // Waiting for results
    }

    // Step 6: Final registration
    if (props.userProgress?.registrationStatus === 'not_started') {
        return 6; // Need final registration
    }

    return 6; // All completed
});

const goToForm = () => {
    return route("form.edit", { id: "personal" });
};
</script>

<template>

    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- NIM Card (if user has NIM) -->
                <div v-if="$page.props.auth.user.nim"
                    class="bg-gradient-to-r from-green-500 to-green-600 overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold mb-2">🎉 Selamat! Anda Sudah Menjadi Mahasiswa</h3>
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <span class="text-green-100">Nomor Induk Mahasiswa (NIM):</span>
                                        <div class="text-2xl font-bold">{{ $page.props.auth.user.nim }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-6xl opacity-20">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Link to Status Pembayaran -->
                <div v-if="$page.props.auth.user.registration_path === 'regular'"
                    class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                            <div>
                                <h4 class="font-medium text-blue-900">Cek Status Pembayaran</h4>
                                <p class="text-sm text-blue-700">Lihat detail status pembayaran pendaftaran dan
                                    registrasi Anda
                                </p>
                            </div>
                        </div>
                        <Link :href="route('student.payment-status')"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150 ease-in-out">
                            <i class="fas fa-chart-line mr-2"></i>
                            Status Pembayaran
                        </Link>
                    </div>
                </div>

                <!-- Surat Penerimaan Card (muncul jika end_status === 'approved') -->
                <div v-if="$page.props.auth.form?.end_status === 'approved'"
                    class="bg-gradient-to-r from-emerald-500 to-teal-600 overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="p-6 text-white">
                        <div class="flex items-center justify-between flex-wrap gap-4">
                            <div class="flex items-center gap-4">
                                <div class="text-4xl opacity-80">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold">🎉 Selamat! Anda Diterima</h3>
                                    <p class="text-emerald-100 text-sm mt-1">
                                        Unduh surat pengumuman penerimaan mahasiswa baru Anda
                                    </p>
                                </div>
                            </div>
                            <Link :href="route('student.acceptance-letter')" target="_blank"
                                class="inline-flex items-center px-5 py-2.5 bg-white text-emerald-700 font-semibold text-sm rounded-lg hover:bg-emerald-50 transition duration-150 ease-in-out shadow">
                                <i class="fas fa-download mr-2"></i>
                                Lihat Surat Penerimaan
                            </Link>
                        </div>
                    </div>
                </div>
                <div v-if="$page.props.auth.form?.end_status !== 'approved' && safeUserProgress.registrationStatus !== 'completed' && currentStep < 6"
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-md sm:shadow-lg sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h1 class="font-bold text-2xl mb-4">
                            Selamat Datang di Sistem Pendaftaran Mahasiswa Baru
                            <br />
                            {{ $page.props.auth.user.name }} 👋
                        </h1>
                        <p v-if="!$page.props.auth?.form?.already" class="mb-4">
                            Selamat datang! Anda dapat langsung mulai mengisi data diri untuk pendaftaran mahasiswa
                            baru.
                            Silahkan klik tombol dibawah ini untuk memulai.
                        </p>
                        <p v-else class="mb-4">
                            Silahkan lanjut mengisi atau melengkapi form pendaftaran Anda.
                        </p>
                        <div class="flex justify-start">
                            <PrimaryButton v-if="route().has('form.edit')">
                                <Link :href="route('form.edit', { id: 'personal' })">
                                    {{
                                        $page.props.auth?.form?.already
                                            ? "Lanjut Isi Data"
                                            : "Mulai Isi Data Diri"
                                    }}
                                </Link>
                            </PrimaryButton>
                            <div v-else class="text-gray-500 italic">
                                Form pendaftaran belum tersedia
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Progress Tracker -->
                <ProgressTracker :currentStep="currentStep" :userType="safeUserProgress.userType"
                    :paymentStatus="safeUserProgress.paymentStatus" :examStatus="safeUserProgress.examStatus"
                    :admissionStatus="safeUserProgress.admissionStatus"
                    :registrationStatus="safeUserProgress.registrationStatus" />

                <!-- Quick Actions -->
                <QuickActions :userType="safeUserProgress.userType" :currentStep="currentStep"
                    :formCompleted="$page.props.auth?.form?.completed || false"
                    :paymentStatus="safeUserProgress.paymentStatus" />
            </div>
        </div>
        <div v-if="!$page.props.auth.form?.already" class="py-2">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-md sm:shadow-lg sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h1 class="font-bold text-2xl">Panduan pengisian</h1>
                        <ol class="relative border-s border-gray-200 dark:border-gray-700">
                            <li class="mb-10 ms-4">
                                <div
                                    class="absolute w-3 h-3 bg-gray-200 rounded-full mt-1.5 -start-1.5 border border-white dark:border-gray-900 dark:bg-gray-700">
                                </div>
                                <time
                                    class="mb-1 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">Langkah
                                    pertama</time>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    Ajukan pembelian formulir
                                </h3>
                                <p class="mb-4 text-base font-normal text-gray-500 dark:text-gray-400">
                                    Pilih gelombang pendaftaran dan pilih jursan
                                    yang anda inginkan di menu
                                    <Link :href="route('form.submission')" class="text-blue-600 hover:underline">
                                        pendaftaran
                                    </Link>.
                                </p>
                            </li>
                            <li class="mb-10 ms-4">
                                <div
                                    class="absolute w-3 h-3 bg-gray-200 rounded-full mt-1.5 -start-1.5 border border-white dark:border-gray-900 dark:bg-gray-700">
                                </div>
                                <time
                                    class="mb-1 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">Langkah
                                    kedua</time>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    Isi setiap formulir
                                </h3>
                                <p class="text-base font-normal text-gray-500 dark:text-gray-400">
                                    Isi setiap formulir dengan benar dan sesuai
                                    dengan identitas diri anda di menu
                                    <Link class="text-blue-600 hover:underline" :href="route('form.edit', {
                                        id: 'personal',
                                    })
                                        ">data diri</Link>
                                </p>
                            </li>
                            <li class="mb-10 ms-4">
                                <div
                                    class="absolute w-3 h-3 bg-gray-200 rounded-full mt-1.5 -start-1.5 border border-white dark:border-gray-900 dark:bg-gray-700">
                                </div>
                                <time
                                    class="mb-1 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">Langkah
                                    ketiga</time>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    Jika sudah lengkap, ikuti semua tes yang ada
                                </h3>
                                <p class="text-base font-normal text-gray-500 dark:text-gray-800">
                                    Tes akan dilakukan secara online, pastikan
                                    koneksi internet anda stabil dan tidak ada
                                    gangguan.
                                </p>
                            </li>

                            <li class="ms-4">
                                <div
                                    class="absolute w-3 h-3 bg-gray-200 rounded-full mt-1.5 -start-1.5 border border-white dark:border-gray-900 dark:bg-gray-700">
                                </div>
                                <time
                                    class="mb-1 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">Langkah
                                    keempat</time>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    Tunggu pengumuman
                                </h3>
                                <p class="text-base font-normal text-gray-500 dark:text-gray-800">
                                    Panitia akan mengumumkan hasil seleksi
                                    penerimaan mahasiswa baru di menu
                                    <Link class="text-blue-600 hover:underline" :href="route('form.submission')">
                                        pendaftaran
                                    </Link>.
                                </p>
                            </li>
                        </ol>

                        <footer class="flex justify-end mt-4">
                            <p class="text-gray-300 dark:text-gray-400 text-sm">
                                Semangat! 😉
                            </p>
                        </footer>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
