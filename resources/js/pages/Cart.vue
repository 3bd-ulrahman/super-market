<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ChevronRight, Minus, Plus, Trash2 } from 'lucide-vue-next';
import StorefrontLayout from '@/components/layout/StorefrontLayout.vue';
import { formatNumber, formatPrice } from '@/lib/format';

type CartProduct = {
    id: number;
    name: string;
    slug: string;
    price: number | string;
    unit: string | null;
    image: string | null;
};

type CartItem = {
    id: number;
    quantity: number;
    product: CartProduct;
};

const props = defineProps<{
    items: CartItem[];
    itemCount: number;
    subtotal: number;
    deliveryFee: number;
    total: number;
}>();

const couponCode = ref('');
const backgrounds = [
    'var(--color-pastel-peach)',
    'var(--color-pastel-blue)',
    'var(--color-pastel-sand)',
    'var(--color-pastel-cream)',
    'var(--color-pastel-mint)',
];
const emojis: Record<string, string> = {
    tomato: '🍅',
    'full-cream-milk': '🥛',
    rice: '🍚',
    'baladi-bread': '🍞',
    'romy-cheese': '🧀',
    cucumber: '🥒',
    'orange-juice': '🧃',
    eggs: '🥚',
};

const hasItems = computed(() => props.items.length > 0);

function updateQuantity(item: CartItem, quantity: number): void {
    if (quantity < 1) {
        return;
    }

    router.patch(`/cart/items/${item.id}`, { quantity }, { preserveScroll: true });
}

function removeItem(item: CartItem): void {
    router.delete(`/cart/items/${item.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="السلة" />

    <StorefrontLayout :cart-count="itemCount">
        <main dir="rtl" class="min-h-screen bg-[#faf7ff] px-4 pt-7 pb-16 text-ink sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <nav class="mb-5 flex items-center gap-1 text-xs font-semibold text-muted-foreground" aria-label="مسار التنقل">
                    <Link href="/" class="transition hover:text-primary">الرئيسية</Link>
                    <ChevronRight class="size-3.5" />
                    <span class="text-ink">السلة</span>
                </nav>

                <div class="mb-7 flex items-end justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">سلة التسوق</h1>
                        <p class="mt-2 text-sm text-muted-foreground">{{ formatNumber(itemCount) }} منتجات</p>
                    </div>
                    <Link href="/products" class="hidden text-sm font-bold text-primary transition hover:text-primary/75 sm:inline-flex">
                        كمّل التسوق
                    </Link>
                </div>

                <div v-if="hasItems" dir="ltr" class="grid items-start gap-5 lg:grid-cols-[320px_minmax(0,1fr)] lg:gap-7">
                    <aside dir="rtl" class="order-2 rounded-3xl border border-border/70 bg-white p-5 shadow-sm lg:order-1">
                        <h2 class="text-lg font-extrabold">ملخص الطلب</h2>

                        <div class="mt-5 flex gap-2">
                            <input
                                v-model="couponCode"
                                type="text"
                                placeholder="كود الخصم"
                                class="h-10 min-w-0 flex-1 rounded-xl border border-border bg-white px-3 text-xs outline-none placeholder:text-muted-foreground focus:border-primary focus:ring-2 focus:ring-primary/10"
                            />
                            <button type="button" class="h-10 rounded-xl bg-muted px-3 text-xs font-bold text-ink transition hover:bg-primary/10">تطبيق</button>
                        </div>

                        <dl class="mt-6 space-y-4 text-sm">
                            <div class="flex items-center justify-between gap-4 text-muted-foreground">
                                <dt>المجموع الفرعي</dt>
                                <dd class="font-semibold text-ink">{{ formatPrice(subtotal) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 text-muted-foreground">
                                <dt>رسوم التوصيل</dt>
                                <dd class="font-semibold text-ink">{{ formatPrice(deliveryFee) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-t border-border pt-4 text-base font-extrabold">
                                <dt>الإجمالي</dt>
                                <dd class="text-primary">{{ formatPrice(total) }}</dd>
                            </div>
                        </dl>

                        <div class="mt-5 rounded-2xl bg-pastel-lilac px-4 py-3">
                            <p class="text-sm font-bold text-primary">الدفع عند الاستلام</p>
                            <p class="mt-1 text-xs text-muted-foreground">هتدفع كاش لما الطلب يوصلك</p>
                        </div>

                        <Link href="/checkout" class="mt-5 flex h-12 w-full items-center justify-center rounded-2xl bg-primary text-sm font-extrabold text-white shadow-lg shadow-primary/20 transition hover:bg-primary/90">إتمام الطلب</Link>
                        <Link href="/products" class="mt-3 flex justify-center text-xs font-bold text-primary hover:underline">كمّل التسوق</Link>
                    </aside>

                    <section dir="rtl" class="order-1 space-y-3 lg:order-2" aria-label="منتجات السلة">
                        <article v-for="(item, index) in items" :key="item.id" class="flex items-center gap-3 rounded-2xl border border-border/70 bg-white p-3 shadow-sm sm:gap-4 sm:p-4">
                            <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl sm:size-24" :style="{ backgroundColor: backgrounds[index % backgrounds.length] }">
                                <img v-if="item.product.image" :src="item.product.image" :alt="item.product.name" class="size-full object-cover" />
                                <span v-else class="text-4xl" aria-hidden="true">{{ emojis[item.product.slug] ?? '🛍️' }}</span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h2 class="truncate text-sm font-extrabold sm:text-base">{{ item.product.name }}</h2>
                                        <p v-if="item.product.unit" class="mt-1 text-xs text-muted-foreground">{{ item.product.unit }}</p>
                                    </div>
                                    <button type="button" class="shrink-0 rounded-lg p-1.5 text-muted-foreground transition hover:bg-destructive/10 hover:text-destructive" :aria-label="`حذف ${item.product.name}`" @click="removeItem(item)">
                                        <Trash2 class="size-4" />
                                    </button>
                                </div>

                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <span class="text-sm font-extrabold text-primary sm:text-base">{{ formatPrice(Number(item.product.price) * item.quantity) }}</span>
                                    <div class="flex h-8 items-center rounded-lg border border-border bg-muted/50">
                                        <button type="button" class="grid size-8 place-items-center text-primary transition hover:bg-primary/10 disabled:opacity-40" :disabled="item.quantity >= 99" aria-label="زيادة الكمية" @click="updateQuantity(item, item.quantity + 1)">
                                            <Plus class="size-3.5" />
                                        </button>
                                        <span class="grid min-w-7 place-items-center text-xs font-bold">{{ formatNumber(item.quantity) }}</span>
                                        <button type="button" class="grid size-8 place-items-center text-primary transition hover:bg-primary/10 disabled:opacity-40" :disabled="item.quantity <= 1" aria-label="تقليل الكمية" @click="updateQuantity(item, item.quantity - 1)">
                                            <Minus class="size-3.5" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </section>
                </div>

                <section v-else class="rounded-3xl border border-dashed border-border bg-white px-6 py-20 text-center shadow-sm">
                    <div class="mx-auto grid size-20 place-items-center rounded-full bg-pastel-lilac text-4xl">🛒</div>
                    <h2 class="mt-5 text-xl font-extrabold">السلة فاضية</h2>
                    <p class="mt-2 text-sm text-muted-foreground">اختار منتجاتك المفضلة وابدأ التسوق.</p>
                    <Link href="/products" class="mt-6 inline-flex h-11 items-center rounded-xl bg-primary px-5 text-sm font-bold text-white transition hover:bg-primary/90">تصفح المنتجات</Link>
                </section>
            </div>
        </main>
    </StorefrontLayout>
</template>
