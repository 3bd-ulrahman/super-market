<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SiteFooter from '@/components/layout/SiteFooter.vue';
import SiteHeader from '@/components/layout/SiteHeader.vue';

const props = defineProps<{
    cartCount?: number;
}>();
const page = usePage();

const resolvedCartCount = computed(
    () =>
        props.cartCount ??
        Number((page.props as { cartCount?: number }).cartCount ?? 0),
);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-background text-ink">
        <SiteHeader :cart-count="resolvedCartCount" />
        <main class="flex-1">
            <slot />
        </main>
        <SiteFooter />
    </div>
</template>
