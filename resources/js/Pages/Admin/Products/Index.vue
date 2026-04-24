<script setup>
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppShell from '../../../Layouts/AppShell.vue';
import PaginationBar from '../../../Components/PaginationBar.vue';
import ProductCard from '../../../Components/ProductCard.vue';
import ConfirmModal from '../../../Components/ConfirmModal.vue';
import { apiClient, getAuthToken } from '../../../lib/api';

const props = defineProps({
    initialProducts: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
});

const products = ref(props.initialProducts.data);
const meta = ref(props.initialProducts.meta);
const selectedCategory = ref('');
const search = ref('');
const loading = ref(false);
const error = ref('');
const confirmModal = ref({ show: false, product: null });
let searchTimer = null;

const hasProducts = computed(() => products.value.length > 0);

function ensureAuthenticated() {
    if (! getAuthToken()) {
        router.get('/login');
        return false;
    }

    return true;
}

async function fetchProducts(page = 1) {
    loading.value = true;
    error.value = '';

    try {
        const { data } = await apiClient.get('/api/products', {
            params: {
                page,
                category_id: selectedCategory.value || undefined,
                search: search.value || undefined,
            },
        });

        products.value = data.data;
        meta.value = data.meta;
    } catch {
        error.value = 'Could not load products.';
    } finally {
        loading.value = false;
    }
}

function deleteProduct(product) {
    if (! ensureAuthenticated()) {
        return;
    }

    confirmModal.value = { show: true, product };
}

async function confirmDelete() {
    await apiClient.delete(`/api/products/${confirmModal.value.product.id}`);
    confirmModal.value = { show: false, product: null };
    await fetchProducts(meta.value.current_page);
}

function cancelDelete() {
    confirmModal.value = { show: false, product: null };
}

function handleSearchInput() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchProducts(1), 350);
}

function goToCreate() {
    if (! ensureAuthenticated()) {
        return;
    }

    router.get('/admin/products/create');
}

function goToEdit(product) {
    if (! ensureAuthenticated()) {
        return;
    }

    router.get(`/admin/products/${product.id}/edit`);
}
</script>

<template>
    <Head title="Manage Products" />

    <AppShell title="Manage Products">
        <section class="space-y-6">
            <div class="flex flex-col gap-4 rounded-3xl bg-[#f5f5f7] p-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="flex flex-1 flex-col gap-3 sm:flex-row">
                    <label class="block flex-1">
                        <span class="text-sm font-medium text-[#1d1d1f]">Search</span>
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Product name..."
                            class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
                            @input="handleSearchInput"
                        />
                    </label>
                    <label class="block flex-1">
                        <span class="text-sm font-medium text-[#1d1d1f]">Filter by category</span>
                        <select
                            v-model="selectedCategory"
                            class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
                            @change="fetchProducts(1)"
                        >
                            <option value="">All categories</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">
                                {{ category.name }}
                            </option>
                        </select>
                    </label>
                </div>

                <button
                    type="button"
                    class="rounded-full bg-[#0071e3] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#0077ed]"
                    @click="goToCreate"
                >
                    Add product
                </button>
            </div>

            <p v-if="error" class="rounded-xl border border-[#ff3b30]/30 bg-[#ff3b30]/5 px-4 py-3 text-sm text-[#ff3b30]">
                {{ error }}
            </p>

            <div v-if="loading" class="rounded-3xl bg-[#f5f5f7] px-6 py-12 text-center text-[#6e6e73]">
                Loading products...
            </div>

            <div v-else-if="hasProducts" class="grid gap-4 xl:grid-cols-2">
                <ProductCard
                    v-for="product in products"
                    :key="product.id"
                    :product="product"
                    admin-mode
                    @delete="deleteProduct"
                    @edit="goToEdit"
                />
            </div>

            <div v-else class="rounded-3xl bg-[#f5f5f7] px-6 py-16 text-center">
                <p class="text-xl font-semibold text-[#1d1d1f]">No products available</p>
                <p class="mt-3 text-sm text-[#6e6e73]">Use the button above to create the first product.</p>
            </div>

            <PaginationBar :meta="meta" @change="fetchProducts" />
        </section>
    </AppShell>

    <ConfirmModal
        :show="confirmModal.show"
        :message="`Delete &quot;${confirmModal.product?.name}&quot;?`"
        @confirm="confirmDelete"
        @cancel="cancelDelete"
    />
</template>
