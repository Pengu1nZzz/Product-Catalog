<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import AdminProductForm from '../../../Components/AdminProductForm.vue';
import AppShell from '../../../Layouts/AppShell.vue';
import { apiClient, getAuthToken } from '../../../lib/api';

const props = defineProps({
    categories: {
        type: Array,
        required: true,
    },
});

const form = reactive({
    name: '',
    description: '',
    price: '',
    category_id: '',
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
        await apiClient.post('/api/products', form);
        router.get('/admin/products');
    } catch (err) {
        error.value = err.response?.data?.message ?? 'Could not create product.';
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <Head title="Create product" />

    <AppShell
        title="Create product"
        subtitle="Use the validated admin form to create a product through the protected Sanctum API."
    >
        <div class="space-y-6">
            <p v-if="error" class="rounded-xl border border-[#ff3b30]/30 bg-[#ff3b30]/5 px-4 py-3 text-sm text-[#ff3b30]">
                {{ error }}
            </p>

            <AdminProductForm
                v-model="form"
                :categories="categories"
                :submitting="submitting"
                submit-label="Create product"
                @submit="submit"
            />
        </div>
    </AppShell>
</template>
