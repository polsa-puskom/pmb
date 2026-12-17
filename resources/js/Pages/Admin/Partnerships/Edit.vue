<template>
    <Head title="Edit Mitra Kerjasama" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Mitra Kerjasama
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit" enctype="multipart/form-data">
                            <div class="space-y-6">
                                <!-- Nama Mitra -->
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">
                                        Nama Mitra <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                        :class="{ 'border-red-500': form.errors.name }"
                                        placeholder="Masukkan nama mitra kerjasama"
                                    />
                                    <div v-if="form.errors.name" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.name }}
                                    </div>
                                </div>

                                <!-- Upload Logo -->
                                <div>
                                    <label for="logo" class="block text-sm font-medium text-gray-700">
                                        Logo Mitra
                                    </label>
                                    
                                    <!-- Current Logo -->
                                    <div v-if="partnership.logo_url && !previewImage" class="mt-2 mb-4">
                                        <p class="text-sm text-gray-600 mb-2">Logo saat ini:</p>
                                        <img :src="partnership.logo_url" :alt="partnership.name" 
                                             class="h-20 w-auto object-contain border border-gray-200 rounded">
                                    </div>

                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md"
                                         :class="{ 'border-red-500': form.errors.logo }">
                                        <div class="space-y-1 text-center">
                                            <div v-if="previewImage">
                                                <img :src="previewImage" alt="Preview" class="mx-auto h-32 w-auto object-contain">
                                                <button type="button" @click="removeImage" 
                                                    class="mt-2 text-sm text-red-600 hover:text-red-800">
                                                    Hapus gambar baru
                                                </button>
                                            </div>
                                            <div v-else>
                                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <div class="flex text-sm text-gray-600">
                                                    <label for="logo" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                        <span>Upload logo baru</span>
                                                        <input id="logo" @change="handleFileUpload" type="file" class="sr-only" accept="image/jpeg,image/png,image/jpg">
                                                    </label>
                                                    <p class="pl-1">atau drag and drop</p>
                                                </div>
                                                <p class="text-xs text-gray-500">PNG, JPG, JPEG hingga 2MB</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="form.errors.logo" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.logo }}
                                    </div>
                                </div>

                                <!-- Status Aktif -->
                                <div>
                                    <label class="flex items-center">
                                        <input
                                            v-model="form.is_active"
                                            type="checkbox"
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                        />
                                        <span class="ml-2 text-sm text-gray-700">Status Aktif</span>
                                    </label>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Centang untuk menampilkan mitra di landing page
                                    </p>
                                </div>

                                <!-- Urutan Tampil -->
                                <div>
                                    <label for="order" class="block text-sm font-medium text-gray-700">
                                        Urutan Tampil
                                    </label>
                                    <input
                                        id="order"
                                        v-model="form.order"
                                        type="number"
                                        min="0"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="0"
                                    />
                                    <p class="mt-1 text-sm text-gray-500">
                                        Angka yang lebih kecil akan ditampilkan lebih dulu (opsional)
                                    </p>
                                    <div v-if="form.errors.order" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.order }}
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-end mt-6 space-x-3">
                                <Link :href="route('admin.partnerships.index')"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Batal
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
                                >
                                    <span v-if="form.processing">Menyimpan...</span>
                                    <span v-else>Simpan Perubahan</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
    partnership: Object
})

const previewImage = ref(null)

const form = useForm({
    name: props.partnership.name,
    logo: null,
    is_active: props.partnership.is_active,
    order: props.partnership.order,
    _method: 'PUT'
})

const handleFileUpload = (event) => {
    const file = event.target.files[0]
    if (file) {
        form.logo = file
        
        // Create preview
        const reader = new FileReader()
        reader.onload = (e) => {
            previewImage.value = e.target.result
        }
        reader.readAsDataURL(file)
    }
}

const removeImage = () => {
    form.logo = null
    previewImage.value = null
    document.getElementById('logo').value = ''
}

const submit = () => {
    form.post(route('admin.partnerships.update', props.partnership.id))
}
</script>