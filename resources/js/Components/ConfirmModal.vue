<script setup>
defineProps({
    show: {
        type: Boolean,
        required: true,
    },
    message: {
        type: String,
        required: true,
    },
});

defineEmits(['confirm', 'cancel']);
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4 backdrop-blur-sm"
                @click.self="$emit('cancel')"
            >
                <Transition
                    enter-active-class="transition duration-200"
                    enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100"
                    leave-active-class="transition duration-150"
                    leave-from-class="opacity-100 scale-100"
                    leave-to-class="opacity-0 scale-95"
                >
                    <div v-if="show" class="w-full max-w-sm rounded-3xl bg-white p-8 shadow-[0_20px_60px_rgba(0,0,0,0.15)]">
                        <p class="text-base font-medium text-[#1d1d1f]">{{ message }}</p>

                        <div class="mt-6 flex gap-3">
                            <button
                                type="button"
                                class="flex-1 rounded-full border border-[#d2d2d7] py-2.5 text-sm font-medium text-[#1d1d1f] transition hover:border-[#0071e3] hover:text-[#0071e3]"
                                @click="$emit('cancel')"
                            >
                                Cancel
                            </button>
                            <button
                                type="button"
                                class="flex-1 rounded-full border border-[#ff3b30] bg-[#ff3b30] py-2.5 text-sm font-medium text-white transition hover:bg-[#e0352b]"
                                @click="$emit('confirm')"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>
