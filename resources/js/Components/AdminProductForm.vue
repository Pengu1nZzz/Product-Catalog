<script setup>
import { computed, reactive } from 'vue';

const props = defineProps({
    modelValue: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
    submitLabel: {
        type: String,
        default: 'Save product',
    },
    submitting: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['submit', 'update:modelValue']);

const errors = reactive({
    name: '',
    category_id: '',
    description: '',
    price: '',
});

const form = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value),
});

function validate() {
    errors.name = form.value.name ? '' : 'Name is required.';
    errors.category_id = form.value.category_id ? '' : 'Category is required.';
    errors.description = form.value.description ? '' : 'Description is required.';
    errors.price = Number(form.value.price) > 0 ? '' : 'Price must be greater than zero.';

    return Object.values(errors).every((value) => !value);
}

function submit() {
    if (! validate()) {
        return;
    }

    emit('submit');
}
</script>

<template>
    <form class="rounded-3xl bg-[#f5f5f7] p-8" @submit.prevent="submit">
        <div class="grid gap-6 lg:grid-cols-2">
            <label class="block">
                <span class="text-sm font-medium text-[#1d1d1f]">Name</span>
                <input
                    v-model="form.name"
                    type="text"
                    class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
                >
                <p v-if="errors.name" class="mt-2 text-sm text-[#ff3b30]">{{ errors.name }}</p>
            </label>

            <label class="block">
                <span class="text-sm font-medium text-[#1d1d1f]">Category</span>
                <select
                    v-model="form.category_id"
                    class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
                >
                    <option disabled value="">Select category</option>
                    <option v-for="category in categories" :key="category.id" :value="category.id">
                        {{ category.name }}
                    </option>
                </select>
                <p v-if="errors.category_id" class="mt-2 text-sm text-[#ff3b30]">{{ errors.category_id }}</p>
            </label>
        </div>

        <label class="mt-6 block">
            <span class="text-sm font-medium text-[#1d1d1f]">Description</span>
            <textarea
                v-model="form.description"
                rows="6"
                class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
            />
            <p v-if="errors.description" class="mt-2 text-sm text-[#ff3b30]">{{ errors.description }}</p>
        </label>

        <label class="mt-6 block max-w-xs">
            <span class="text-sm font-medium text-[#1d1d1f]">Price</span>
            <input
                v-model="form.price"
                type="number"
                min="0.01"
                step="0.01"
                class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
            >
            <p v-if="errors.price" class="mt-2 text-sm text-[#ff3b30]">{{ errors.price }}</p>
        </label>

        <button
            type="submit"
            class="mt-8 rounded-full bg-[#0071e3] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#0077ed] disabled:cursor-not-allowed disabled:opacity-60"
            :disabled="submitting"
        >
            {{ submitting ? 'Saving...' : submitLabel }}
        </button>
    </form>
</template>
