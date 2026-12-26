<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Home, LayoutGrid, ShoppingCart, User } from 'lucide-vue-next';

type ActiveItem = 'home' | 'products';

defineProps<{
    active: ActiveItem;
}>();
</script>

<template>
    <nav
        class="fixed inset-x-0 bottom-0 z-40 border-t border-border bg-white/95 px-2 pt-2 pb-[max(env(safe-area-inset-bottom),0.5rem)] backdrop-blur lg:hidden"
        aria-label="التنقل السفلي"
    >
        <div class="mx-auto grid max-w-md grid-cols-4 gap-1">
            <Link
                href="/"
                class="flex flex-col items-center gap-1 rounded-xl py-2 text-xs font-semibold"
                :class="
                    active === 'home'
                        ? 'bg-primary/10 font-bold text-primary'
                        : 'text-muted-foreground'
                "
                :aria-current="active === 'home' ? 'page' : undefined"
            >
                <Home class="size-5" />
                <span>الرئيسية</span>
            </Link>
            <Link
                href="/products"
                class="flex flex-col items-center gap-1 rounded-xl py-2 text-xs font-semibold"
                :class="
                    active === 'products'
                        ? 'bg-primary/10 font-bold text-primary'
                        : 'text-muted-foreground'
                "
                :aria-current="active === 'products' ? 'page' : undefined"
            >
                <LayoutGrid class="size-5" />
                <span>المنتجات</span>
            </Link>
            <Link
                href="/cart"
                class="flex flex-col items-center gap-1 rounded-xl py-2 text-xs font-semibold text-muted-foreground"
            >
                <ShoppingCart class="size-5" />
                <span>السلة</span>
            </Link>
            <button
                type="button"
                class="flex flex-col items-center gap-1 rounded-xl py-2 text-xs font-semibold text-muted-foreground"
            >
                <User class="size-5" />
                <span>حسابي</span>
            </button>
        </div>
    </nav>
</template>
