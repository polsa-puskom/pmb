<template>
    <Head title="Edit Dokumen Persyaratan" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Dokumen Persyaratan: {{ requirement.name }}
                </h2>
                <Link :href="route('admin.scholarships.requirements.index', scholarship.id)" 
                      class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Kembali
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 gap-6">
                                <!-- Nama Dokumen -->
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">
                                        Nama Dokumen *
                                    </label>
                                    <input
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="Contoh: Transkrip Nilai"
                                        required
                                    />
                                    <div v-if="form.errors.name" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.name }}
                                    </div>
                                </div>

                                <!-- Deskripsi -->
                                <div>
                                    <label for="description" class="block text-sm font-medium text-gray-700">
                                        Deskripsi
                                    </label>
                                    <textarea
                                        id="description"
                                        v-model="form.description"
                                        rows="3"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="Deskripsi dokumen yang diperlukan..."
                                    ></textarea>
                                    <div v-if="form.errors.description" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.description }}
                                    </div>
                                </div>

                                <!-- Status Wajib -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">
                                        Status Dokumen
                                    </label>
                                    <div class="mt-2 space-y-2">
                                        <div class="flex items-center">
                                            <input
                                                id="required"
                                                v-model="form.is_required"
                                                :value="true"
                                                type="radio"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300"
                                            />
                                            <label for="required" class="ml-3 block text-sm font-medium text-gray-700">
                                                Wajib
                                            </label>
                                        </div>
                                        <div class="flex items-center">
                                            <input
                                                id="optional"
                                                v-model="form.is_required"
                                                :value="false"
                                                type="radio"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300"
                                            />
                                            <label for="optional" class="ml-3 block text-sm font-medium text-gray-700">
                                                Opsional
                                            </label>
                                        </div>
                                    </div>
                                    <div v-if="form.errors.is_required" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.is_required }}
                                    </div>
                                </div>

                                <!-- Tipe File -->
                                <div>
                                    <label for="file_types" class="block text-sm font-medium text-gray-700">
                                        Tipe File yang Diizinkan *
                                    </label>
                                    <input
                                        id="file_types"
                                        v-model="form.file_types"
                                        type="text"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="pdf,jpg,jpeg,png"
                                        required
                                    />
                                    <p class="mt-1 text-sm text-gray-500">
                                        Pisahkan dengan koma. Contoh: pdf,jpg,jpeg,png
                                    </p>
                                    <div v-if="form.errors.file_types" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.file_types }}
                                    </div>
                                </div>

                                <!-- Ukuran Maksimal -->
                                <div>
                                    <label for="max_size" class="block text-sm font-medium text-gray-700">
                                        Ukuran Maksimal (KB) *
                                    </label>
                                    <input
                                        id="max_size"
                                        v-model="form.max_size"
                                        type="number"
                                        min="1"
                                        max="10240"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="2048"
                                        required
                                    />
                                    <p class="mt-1 text-sm text-gray-500">
                                        Maksimal 10MB (10240 KB)
                                    </p>
                                    <div v-if="form.errors.max_size" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.max_size }}
                                    </div>
                                </div>

                                <!-- Urutan -->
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
                                        Urutan tampil dokumen dalam form
                                    </p>
                                    <div v-if="form.errors.order" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.order }}
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end space-x-3 mt-6">
                                <Link :href="route('admin.scholarships.requirements.index', scholarship.id)" 
                                      class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Batal
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
                                >
                                    <span v-if="form.processing">Menyimpan...</span>
                                    <span v-else>Update</span>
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
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    scholarship: Object,
    requirement: Object
});

const form = useForm({
    name: props.requirement.name,
    description: props.requirement.description,
    is_required: props.requirement.is_required,
    file_types: props.requirement.file_types,
    max_size: props.requirement.max_size,
    order: props.requirement.order
});

const submit = () => {
    form.patch(route('admin.scholarships.requirements.update', [props.scholarship.id, props.requirement.id]));
};
</script>