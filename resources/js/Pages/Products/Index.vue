<script setup>
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppShell from '../../Layouts/AppShell.vue';
import PaginationBar from '../../Components/PaginationBar.vue';
import ProductCard from '../../Components/ProductCard.vue';
import { apiClient } from '../../lib/api';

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
let searchTimer = null;

const hasProducts = computed(() => products.value.length > 0);

async function fetchProducts(page = 1) {
    loading.value = true;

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
    } finally {
        loading.value = false;
    }
}

function handleFilterChange() {
    fetchProducts(1);
}

function handleSearchInput() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchProducts(1), 350);
}
</script>

<template>
    <Head title="Product Catalog" />

    <AppShell
        title="Product Catalog"
    >
        <section class="grid gap-8 lg:grid-cols-[220px,1fr]">
            <aside>
                <label class="mt-4 block">
                    <span class="text-sm font-medium text-[#1d1d1f]">Search</span>
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Product name..."
                        class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
                        @input="handleSearchInput"
                    />
                </label>
                <label class="mt-4 block">
                    <span class="text-sm font-medium text-[#1d1d1f]">Category</span>
                    <select
                        v-model="selectedCategory"
                        class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
                        @change="handleFilterChange"
                    >
                        <option value="">All categories</option>
                        <option v-for="category in categories" :key="category.id" :value="category.id">
                            {{ category.name }}
                        </option>
                    </select>
                </label>
            </aside>

            <div class="space-y-6">
                <div v-if="loading" class="rounded-3xl bg-[#f5f5f7] px-6 py-12 text-center text-[#6e6e73]">
                    Loading products...
                </div>

                <div v-else-if="hasProducts" class="grid gap-4 xl:grid-cols-2">
                    <ProductCard
                        v-for="product in products"
                        :key="product.id"
                        :product="product"
                    />
                </div>

                <div v-else class="rounded-3xl bg-[#f5f5f7] px-6 py-16 text-center">
                    <p class="text-xl font-semibold text-[#1d1d1f]">No products found</p>
                    <p class="mt-3 text-sm text-[#6e6e73]">Try clearing the category filter or add seed data.</p>
                </div>

                <PaginationBar :meta="meta" @change="fetchProducts" />
            </div>
        </section>
    </AppShell>
</template>
