<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppShell from '../../Layouts/AppShell.vue';

defineProps({
    product: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head :title="product.name" />

    <AppShell :title="product.name">
        <section class="grid gap-6 lg:grid-cols-[1.3fr,0.7fr]">
            <article class="rounded-3xl bg-[#f5f5f7] p-10">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#6e6e73]">
                    {{ product.category?.name }}
                </p>
                <p class="mt-8 text-base leading-8 text-[#1d1d1f]">
                    {{ product.description }}
                </p>
            </article>

            <aside class="flex flex-col gap-4">
                <div class="rounded-3xl bg-[#f5f5f7] p-8">
                    <p class="text-sm text-[#6e6e73]">Price</p>
                    <p class="mt-2 text-4xl font-semibold text-[#1d1d1f]">${{ product.price }}</p>
                </div>

                <div class="rounded-3xl bg-[#f5f5f7] p-8">
                    <p class="text-sm text-[#6e6e73]">Category</p>
                    <p class="mt-2 text-lg font-medium text-[#1d1d1f]">{{ product.category?.name }}</p>
                </div>

                <Link
                    href="/"
                    class="inline-flex rounded-full bg-[#0071e3] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#0077ed]"
                >
                    Back to catalog
                </Link>
            </aside>
        </section>
    </AppShell>
</template>
