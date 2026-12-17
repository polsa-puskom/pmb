<script setup>
import { usePage } from '@inertiajs/vue3';

const page = usePage();
// Type-cast page.props to any using JSDoc to silence VS Code TS-plugin warnings
const props = /** @type {any} */ (page.props);
const institutionName = props.web_settings?.institution_name || 'Politeknik Sawunggalih Aji';
</script>

<template>
    <img src="/assets/img/logo-polsa1.webp" :alt="`Logo ${institutionName}`" />
</template>
