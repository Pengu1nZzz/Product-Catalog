<script setup>
defineProps({
    meta: {
        type: Object,
        required: true,
    },
});

defineEmits(['change']);
</script>

<template>
    <div class="flex flex-col gap-4 border-t border-[#d2d2d7] pt-6 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-[#6e6e73]">
            Page {{ meta.current_page }} of {{ meta.last_page }} · {{ meta.total }} items
        </p>

        <div class="flex items-center gap-3">
            <button
                type="button"
                class="rounded-full border border-[#d2d2d7] px-4 py-2 text-sm font-medium text-[#1d1d1f] transition hover:border-[#0071e3] hover:text-[#0071e3] disabled:cursor-not-allowed disabled:opacity-40"
                :disabled="meta.current_page <= 1"
                @click="$emit('change', meta.current_page - 1)"
            >
                Previous
            </button>

            <button
                type="button"
                class="rounded-full bg-[#0071e3] px-4 py-2 text-sm font-medium text-white transition hover:bg-[#0077ed] disabled:cursor-not-allowed disabled:opacity-40"
                :disabled="meta.current_page >= meta.last_page"
                @click="$emit('change', meta.current_page + 1)"
            >
                Next
            </button>
        </div>
    </div>
</template>
