<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import AdminProductForm from '../../../Components/AdminProductForm.vue';
import AppShell from '../../../Layouts/AppShell.vue';
import { apiClient, getAuthToken } from '../../../lib/api';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
});

const form = reactive({
    name: props.product.name,
    description: props.product.description,
    price: props.product.price,
    category_id: props.product.category_id,
});

const error = ref('');
const submitting = ref(false);

async function submit() {
    if (! getAuthToken()) {
        router.get('/login');
        return;
    }

    submitting.value = true;
    error.value = '';

    try {
        await apiClient.patch(`/api/products/${props.product.id}`, form);
        router.get('/admin/products');
    } catch (err) {
        error.value = err.response?.data?.message ?? 'Could not update product.';
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <Head :title="`Edit ${product.name}`" />

    <AppShell
        :title="`Edit ${product.name}`"
        subtitle="Update an existing product while keeping validation and persistence inside the Laravel use-case layer."
    >
        <div class="space-y-6">
            <p v-if="error" class="rounded-xl border border-[#ff3b30]/30 bg-[#ff3b30]/5 px-4 py-3 text-sm text-[#ff3b30]">
                {{ error }}
            </p>

            <AdminProductForm
                v-model="form"
                :categories="categories"
                :submitting="submitting"
                submit-label="Save changes"
                @submit="submit"
            />
        </div>
    </AppShell>
</template>
