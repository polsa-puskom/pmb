<script setup>
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import { Link } from "@inertiajs/vue3";
import { ref, onMounted, onBeforeUnmount, nextTick } from "vue";
import NavLink from "@/Components/NavLink.vue";
import NavLinkBtn from "@/Components/NavLinkBtn.vue";
import Dropdown from "@/Components/Dropdown.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import ResponsiveNavLink from "@/Components/ResponsiveNavLink.vue";
import Loading from "@/Components/Loading.vue";

const loading = ref(false);
const remove = ref(true);

defineProps({
    canLogin: {
        type: Boolean,
    },
});

const scrollY = ref(0);

const handleHeader = () => {
    scrollY.value = window.scrollY || 0;
};

onMounted(() => {
    window.addEventListener("scroll", handleHeader);
    nextTick(() => {
        setTimeout(() => {
            loading.value = false;
        }, 3500);

        setTimeout(() => {
            remove.value = true;
        }, 4200);
    });
});

onBeforeUnmount(() => {
    window.removeEventListener("scroll", handleHeader);
});

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div>
        <!-- <Loading :loading="loading" :remove="remove" /> -->

        <div class="flex flex-col bg-gray-900">
            <nav class="fixed w-full z-20 top-0 start-0 bg-gradient-to-r from-gray-800 to-gray-900 transition-all duration-500"
                :class="{
                    'bg-opacity-95 border-b drop-shadow-md top-0 h-20':
                        scrollY >= 270,
                    'h-24': scrollY <= 270,
                }">
                <div class="mx-auto px-4 sm:px-6 lg:px-8 h-full flex justify-between">
                    <div class="flex flex-row items-center">
                        <!-- Logo dan Text Layout seperti UTY -->
                        <div class="flex items-center gap-4">
                            <Link href="/" class="flex-shrink-0">
                                <ApplicationLogo class="block h-12 w-auto" />
                            </Link>

                            <!-- POLSA Text (seperti UTY) -->
                            <div class="hidden md:flex flex-col justify-center">
                                <div class="text-5xl font-bold text-yellow-400 tracking-wider leading-none"
                                    style="font-family: 'Futura', 'Arial', sans-serif; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); height: 48px; display: flex; align-items: center;">
                                    POLSA
                                </div>
                            </div>

                            <!-- Penerimaan Mahasiswa Baru Text -->
                            <div class="hidden lg:flex flex-col ml-6 justify-center" style="height: 48px;">
                                <div class="text-white text-xs font-semibold leading-tight"
                                    style="font-family: 'Futura', 'Arial', sans-serif;">
                                    Penerimaan
                                </div>
                                <div class="text-white text-xs font-semibold leading-tight"
                                    style="font-family: 'Futura', 'Arial', sans-serif;">
                                    Mahasiswa
                                </div>
                                <div class="text-white text-xs font-semibold leading-tight"
                                    style="font-family: 'Futura', 'Arial', sans-serif;">
                                    Baru
                                </div>
                            </div>

                            <!-- Mobile version -->
                            <div class="md:hidden flex flex-col ml-2">
                                <div class="text-yellow-400 text-lg font-bold">POLSA</div>
                                <div class="text-white text-sm">PMB {{ new Date().getFullYear() }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <div class="flex justify-center gap-3">
                            <!-- <Link v-if="!$page.props.auth.user" :href="route('login')"
                                class="inline-flex items-center text-white hover:text-yellow-400 font-semibold capitalize transition-colors duration-300">
                            <i class="fa-solid fa-sign-in-alt mr-2"></i>
                            Masuk Maba POLSA
                            </Link> -->
                            <!-- <Link v-if="!$page.props.auth.user" :href="route('register')"
                                class="inline-flex items-center px-4 py-2 text-left border-transparent text-sm uppercase text-black font-bold bg-yellow-400 hover:bg-yellow-300 rounded-lg tracking-widest focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition duration-150 ease-in-out shadow-md">
                            <i class="fa-solid fa-user-plus mr-2"></i>
                            Daftar
                            </Link> -->
                            <Link v-if="!$page.props.auth.user" :href="route('login')"
                                class="inline-flex items-center px-4 py-2 text-left border-transparent  text-black font-bold bg-yellow-400 hover:bg-yellow-300 rounded-lg tracking-widest focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition duration-150 ease-in-out shadow-md">
                                <i class="fa-solid fa-sign-in-alt mr-2"></i>
                                Masuk Maba POLSA
                            </Link>
                            <Link v-if="$page.props.auth.user" :href="route('dashboard')"
                                class="inline-flex items-center px-4 py-2 text-left border-transparent text-sm uppercase text-black font-bold bg-yellow-400 hover:bg-yellow-300 rounded-lg tracking-widest focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition duration-150 ease-in-out shadow-md">
                                <i class="fa-solid fa-tachometer-alt mr-2"></i>
                                Dashboard
                            </Link>
                        </div>
                    </div>

                    <!-- Hamburger Start -->
                    <div class="-me-2 flex items-center sm:hidden">
                        <button @click="
                            showingNavigationDropdown =
                            !showingNavigationDropdown
                            "
                            class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-yellow-400 hover:bg-gray-700 focus:outline-none focus:bg-gray-700 focus:text-yellow-400 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{
                                    hidden: showingNavigationDropdown,
                                    'inline-flex':
                                        !showingNavigationDropdown,
                                }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{
                                    hidden: !showingNavigationDropdown,
                                    'inline-flex':
                                        showingNavigationDropdown,
                                }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div :class="{
                    block: showingNavigationDropdown,
                    hidden: !showingNavigationDropdown,
                }" class="sm:hidden bg-gray-800 border-b border-gray-700 shadow-md">
                    <div v-if="$page.props.auth.user" class="pt-2 pb-3 space-y-1 px-4">
                        <ResponsiveNavLink :href="route('dashboard')"
                            class="text-white hover:text-yellow-400 hover:bg-gray-700">
                            <i class="fa-solid fa-tachometer-alt pr-2"></i>
                            Dashboard
                        </ResponsiveNavLink>
                    </div>
                    <div v-else class="pt-2 pb-3 space-y-1 px-4">
                        <ResponsiveNavLink :href="route('login')"
                            class="text-white hover:text-yellow-400 hover:bg-gray-700">
                            <i class="fa-solid fa-sign-in-alt pr-2"></i>
                            Masuk
                        </ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('register.choose-path')"
                            class="text-white hover:text-yellow-400 hover:bg-gray-700">
                            <i class="fa-solid fa-user-plus pr-2"></i>
                            Daftar
                        </ResponsiveNavLink>
                    </div>
                </div>
            </nav>

            <main class="flex-grow w-full bg-white">
                <slot />
            </main>

            <!-- Floating WhatsApp Button -->
            <div class="fixed bottom-6 right-6 z-50">
                <a :href="`https://wa.me/${$page.props.web_settings.contact_whatsapp}?text=Halo,%20saya%20ingin%20bertanya%20tentang%20PMB%20POLSA`"
                    target="_blank"
                    class="group flex items-center justify-center w-14 h-14 bg-green-500 hover:bg-green-600 rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-110 animate-pulse">
                    <i
                        class="fa-brands fa-whatsapp text-white text-2xl group-hover:scale-110 transition-transform duration-300"></i>

                    <!-- Tooltip -->
                    <div
                        class="absolute right-16 top-1/2 transform -translate-y-1/2 bg-gray-800 text-white px-3 py-2 rounded-lg text-sm whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                        Chat dengan kami
                        <div class="absolute top-1/2 -right-1 transform -translate-y-1/2 w-2 h-2 bg-gray-800 rotate-45">
                        </div>
                    </div>
                </a>
            </div>

            <footer data-aos="fade-up" data-aos-duration="2000"
                class="py-6 px-6 md:px-16 lg:px-12 xl:px-16 bg-gray-900 text-gray-300">
                <div class="mx-auto max-w-full">
                    <div class="grid grid-cols-1 md:grid-cols-8 gap-4 text-sm">
                        <div class="flex flex-col gap-3 col-span-1 md:col-span-3">
                            <div class="flex gap-2 items-center">
                                <ApplicationLogo class="block h-9 w-auto" />

                                <h3 class="font-bold text-lg text-white">
                                    {{ $page.props.web_settings.title_home }}
                                </h3>
                            </div>
                            <ul class="list-none list-outside space-y-1">
                                <li>
                                    <i class="fa-solid fa-location-dot pr-2 text-yellow-400"></i>
                                    {{
                                        $page.props.web_settings.contact_address
                                    }}
                                </li>
                                <li>
                                    <i class="fa-solid fa-envelope pr-2 text-yellow-400"></i>
                                    {{ $page.props.web_settings.contact_email }}
                                </li>
                                <li>
                                    <i class="fa-solid fa-phone pr-2 text-yellow-400"></i>{{
                                        $page.props.web_settings.contact_telp }}
                                </li>
                                <li>
                                    <i class="fa-solid fa-print pr-2 text-yellow-400"></i>{{
                                        $page.props.web_settings.contact_fax }}
                                </li>
                            </ul>
                        </div>

                    </div>
                    <hr class="border-t border-gray-700 my-4 mt-4" />
                    <div
                        class="flex flex-col md:flex-row justify-between items-center gap-4 text-gray-500 text-center md:text-left">
                        <p class="text-sm tracking-wide">
                            <span v-html="$page.props.web_settings.footer" />
                        </p>
                        <div class="flex gap-3">
                            <a v-if="$page.props.web_settings.contact_facebook" :href="$page.props.web_settings.contact_facebook
                                " target="_blank" class="text-gray-400 hover:text-blue-400 transition-colors">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                            <a v-if="
                                $page.props.web_settings.contact_instagram
                            " :href="$page.props.web_settings.contact_instagram
                                " target="_blank" class="text-gray-400 hover:text-pink-400 transition-colors">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                            <a v-if="$page.props.web_settings.contact_youtube"
                                :href="$page.props.web_settings.contact_youtube" target="_blank"
                                class="text-gray-400 hover:text-red-400 transition-colors">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                            <a v-if="$page.props.web_settings.contact_twitter"
                                :href="$page.props.web_settings.contact_twitter" target="_blank"
                                class="text-gray-400 hover:text-sky-400 transition-colors">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</template>
