<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    product: {
        type: Object,
        required: true,
    },
    adminMode: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['edit', 'delete']);
</script>

<template>
    <article class="group flex h-full flex-col rounded-3xl bg-[#f5f5f7] p-8 transition hover:shadow-[0_8px_30px_rgba(0,0,0,0.12)]">
        <p class="text-xs font-medium uppercase tracking-widest text-[#6e6e73]">
            {{ product.category?.name ?? 'No category' }}
        </p>

        <h2 class="mt-4 text-2xl font-semibold text-[#1d1d1f]">
            {{ product.name }}
        </h2>

        <p class="mt-3 flex-1 text-sm leading-6 text-[#6e6e73]">
            {{ product.short_description }}
        </p>

        <div class="mt-6 flex items-center justify-between">
            <span class="text-xl font-semibold text-[#1d1d1f]">${{ product.price }}</span>

            <Link
                :href="`/product/${product.id}`"
                class="rounded-full bg-[#0071e3] px-4 py-2 text-sm font-medium text-white transition hover:bg-[#0077ed]"
            >
                View details
            </Link>
        </div>

        <template v-if="adminMode">
            <div class="mt-5 flex gap-3 border-t border-[#d2d2d7] pt-5">
                <button
                    type="button"
                    class="rounded-full border border-[#d2d2d7] px-4 py-2 text-sm font-medium text-[#1d1d1f] transition hover:border-[#0071e3] hover:text-[#0071e3]"
                    @click="$emit('edit', product)"
                >
                    Edit
                </button>
                <button
                    type="button"
                    class="rounded-full border border-[#d2d2d7] px-4 py-2 text-sm font-medium text-[#ff3b30] transition hover:border-[#ff3b30] hover:bg-[#ff3b30]/5"
                    @click="$emit('delete', product)"
                >
                    Delete
                </button>
            </div>
        </template>
    </article>
</template>
