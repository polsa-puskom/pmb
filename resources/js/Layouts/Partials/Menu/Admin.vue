<script setup>
import ResponsiveSideBar from "@/Components/ResponsiveSideBar.vue";
</script>

<template>
    <div class="mb-8">
        <header class="px-3 mb-4 text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
            Admin
        </header>
        <ul class="pt-4 mt-4 space-y-2 font-medium border-t border-gray-200 dark:border-gray-700">
            <li>
                <ResponsiveSideBar :href="route('admin.web-setting')" :active="route().current('admin.web-setting')"
                    icon="fa-solid fa-cog">
                    Web Setting
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.letter-setting')" :active="route().current('admin.letter-setting*')"
                    icon="fas fa-file-signature">
                    Pengaturan Surat
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.media')" :active="route().current('admin.media')"
                    icon="fas fa-images">
                    Media PNG
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.file-manager.index')" :active="route().current('admin.file-manager.*')"
                    icon="fas fa-file-pdf">
                    Media PDF 
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.partnerships.index')" :active="route().current('admin.partnerships.*')"
                    icon="fas fa-handshake">
                    Mitra Kerjasama
                </ResponsiveSideBar>
            </li>
            
            <li>
                <ResponsiveSideBar :href="route('admin.user-management.index')" :active="route().current('admin.user-management.*')"
                    icon="fas fa-users">
                    Manajemen User
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.informasi-prodi.index')" :active="route().current('admin.informasi-prodi.*')"
                    icon="fas fa-graduation-cap">
                    Informasi Prodi
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.alumni.index')" :active="route().current('admin.alumni.*')"
                    icon="fas fa-user-tie">
                    Alumni
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.jalur-pendaftaran.index')" :active="route().current('admin.jalur-pendaftaran.*')"
                    icon="fas fa-road">
                    Jalur Pendaftaran
                </ResponsiveSideBar>
            </li>
            <!-- <li>
                <ResponsiveSideBar :href="route('admin.prodi')" :active="route().current('admin.prodi')"
                    icon="fas fa-university">
                    Program Studi
                </ResponsiveSideBar>
            </li> -->
        </ul>
    </div>
    
    <div class="mb-8">
        <header class="px-3 mb-4 text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
            Beasiswa
        </header>
        <ul class="pt-4 mt-4 space-y-2 font-medium border-t border-gray-200 dark:border-gray-700">
            <li>
                <ResponsiveSideBar :href="route('admin.scholarships.index')" :active="route().current('admin.scholarships.*')"
                    icon="fas fa-graduation-cap">
                    Kelola Beasiswa
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.scholarship-applications')" :active="route().current('admin.scholarship-applications')"
                    icon="fas fa-file-alt">
                    Aplikasi Beasiswa
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.kip.index')" :active="route().current('admin.kip.*')"
                    icon="fas fa-id-card">
                    Manajemen KIP
                </ResponsiveSideBar>
            </li>
        </ul>
    </div>

    <div class="mb-8">
        <header class="px-3 mb-4 text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
            Keuangan
        </header>
        <ul class="pt-4 mt-4 space-y-2 font-medium border-t border-gray-200 dark:border-gray-700">
            <li>
                <ResponsiveSideBar :href="route('admin.registration-fees.index')" :active="route().current('admin.registration-fees.*')"
                    icon="fas fa-money-bill-wave">
                    Biaya Registrasi
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.student-installments.index')" :active="route().current('admin.student-installments.*')"
                    icon="fas fa-credit-card">
                    Cicilan Mahasiswa
                </ResponsiveSideBar>
            </li>
            <li>
                <ResponsiveSideBar :href="route('admin.student-nim.index')" :active="route().current('admin.student-nim.*')"
                    icon="fas fa-user-graduate">
                    Manajemen NIM
                </ResponsiveSideBar>
            </li>
        </ul>
    </div>
</template>