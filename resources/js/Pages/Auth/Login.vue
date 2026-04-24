<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import AppShell from '../../Layouts/AppShell.vue';
import { apiClient, setAuthSession } from '../../lib/api';

const form = reactive({
    email: 'admin@example.com',
    password: 'password',
});

const submitting = ref(false);
const error = ref('');

async function submit() {
    submitting.value = true;
    error.value = '';

    try {
        const { data } = await apiClient.post('/api/login', form);
        setAuthSession(data.token, data.user);
        router.get('/admin/products');
    } catch (err) {
        error.value = err.response?.data?.message ?? 'Login failed. Check your credentials.';
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <Head title="Login" />

    <AppShell title="Sign in">
        <section class="mx-auto max-w-md">
            <div class="rounded-3xl bg-[#f5f5f7] p-10">
                <form class="space-y-5" @submit.prevent="submit">
                    <label class="block">
                        <span class="text-sm font-medium text-[#1d1d1f]">Email</span>
                        <input
                            v-model="form.email"
                            type="email"
                            class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
                        >
                    </label>

                    <label class="block">
                        <span class="text-sm font-medium text-[#1d1d1f]">Password</span>
                        <input
                            v-model="form.password"
                            type="password"
                            class="mt-2 w-full rounded-xl border border-[#d2d2d7] bg-white px-4 py-3 text-[#1d1d1f] outline-none transition focus:border-[#0071e3] focus:ring-1 focus:ring-[#0071e3]"
                        >
                    </label>

                    <p v-if="error" class="rounded-xl border border-[#ff3b30]/30 bg-[#ff3b30]/5 px-4 py-3 text-sm text-[#ff3b30]">
                        {{ error }}
                    </p>

<!--                    <div class="rounded-xl bg-[#e8f4fd] px-4 py-4 text-sm text-[#0071e3]">-->
<!--                        Default credentials: <strong>admin@example.com</strong> / <strong>password</strong>-->
<!--                    </div>-->

                    <button
                        type="submit"
                        class="w-full rounded-full bg-[#0071e3] py-3 text-sm font-medium text-white transition hover:bg-[#0077ed] disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="submitting"
                    >
                        {{ submitting ? 'Signing in...' : 'Sign in' }}
                    </button>
                </form>
            </div>
        </section>
    </AppShell>
</template>
