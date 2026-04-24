<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import { apiClient, clearAuthSession, getAuthToken, getAuthUser } from '../lib/api';

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
});

const isAuthenticated = ref(false);
const authUser = ref(null);

const navigation = computed(() => [
    // { href: '/', label: 'Catalog' },
    ...(!isAuthenticated.value ? [{ href: '/login', label: 'Login' }] : []),
]);

async function logout() {
    try {
        await apiClient.post('/api/logout');
    } catch {
        // Ignore API logout failures and clear the local session anyway.
    }

    clearAuthSession();
    isAuthenticated.value = false;
    authUser.value = null;
    router.get('/login');
}

onMounted(() => {
    isAuthenticated.value = Boolean(getAuthToken());
    authUser.value = getAuthUser();
});
</script>

<template>
    <div class="min-h-screen bg-white text-[#1d1d1f]">
        <nav class="sticky top-0 z-50 border-b border-[#d2d2d7]/60 bg-white/80 backdrop-blur-xl">
            <div class="mx-auto flex h-12 max-w-[980px] items-center justify-between px-5">
                <Link href="/" class="text-sm font-medium text-[#1d1d1f] transition hover:text-[#6e6e73]">
                    Product Catalog
                </Link>

                <div class="flex items-center gap-7">
                    <Link
                        v-for="item in navigation"
                        :key="item.href"
                        :href="item.href"
                        class="text-sm text-[#1d1d1f] transition hover:text-[#6e6e73]"
                    >
                        {{ item.label }}
                    </Link>

                    <Link
                        v-if="isAuthenticated"
                        href="/admin/products"
                        class="text-sm text-[#1d1d1f] transition hover:text-[#6e6e73]"
                    >
                      Manage Products
                    </Link>

                    <span
                        v-if="isAuthenticated && authUser"
                        class="text-xs text-[#6e6e73]"
                    >
                        {{ authUser.email }}
                    </span>

                    <button
                        v-if="isAuthenticated"
                        type="button"
                        class="text-sm text-[#0071e3] transition hover:underline"
                        @click="logout"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </nav>

        <header class="mx-auto max-w-[980px] px-5 pb-10 pt-16">
            <h1 class="text-5xl font-semibold tracking-tight text-[#1d1d1f] sm:text-6xl">
                {{ title }}
            </h1>
            <p v-if="subtitle" class="mt-4 max-w-2xl text-xl leading-relaxed text-[#6e6e73]">
                {{ subtitle }}
            </p>
        </header>

        <main class="mx-auto max-w-[980px] px-5 pb-20">
            <slot />
        </main>
    </div>
</template>
