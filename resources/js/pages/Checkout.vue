<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ChevronRight } from 'lucide-vue-next';
import StorefrontLayout from '@/components/layout/StorefrontLayout.vue';
import { formatNumber, formatPrice } from '@/lib/format';

type CartItem = {
    id: number;
    quantity: number;
    product: {
        name: string;
        price: number | string;
        unit: string | null;
    };
};

defineProps<{
    items: CartItem[];
    itemCount: number;
    subtotal: number;
    deliveryFee: number;
    total: number;
}>();
</script>

<template>
    <Head title="إتمام الطلب" />

    <StorefrontLayout>
        <main dir="rtl" class="min-h-screen bg-[#faf7ff] px-4 pt-7 pb-16 text-ink sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <nav class="mb-5 flex items-center gap-1 text-xs font-semibold text-muted-foreground" aria-label="مسار التنقل">
                    <Link href="/cart" class="transition hover:text-primary">السلة</Link>
                    <ChevronRight class="size-3.5" />
                    <span class="text-ink">إتمام الطلب</span>
                </nav>

                <h1 class="mb-7 text-3xl font-extrabold tracking-tight sm:text-4xl">إتمام الطلب</h1>

                <Form action="/orders" method="post" class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-7" #default="{ errors, processing }">
                    <section class="space-y-5">
                        <div class="rounded-3xl border border-border/70 bg-white p-5 shadow-sm sm:p-7">
                            <h2 class="text-lg font-extrabold">عنوان التوصيل</h2>
                            <div class="mt-5 space-y-4">
                                <label class="flex flex-col gap-2 text-sm font-bold">
                                    العنوان
                                    <input name="address" type="text" autocomplete="street-address" placeholder="اكتب العنوان بالتفصيل، اسم الشارع ورقم المنزل" class="h-11 rounded-xl border border-border px-3 font-normal outline-none transition placeholder:text-muted-foreground/70 focus:border-primary focus:ring-2 focus:ring-primary/10" />
                                    <span v-if="errors.address" class="text-xs text-destructive">{{ errors.address }}</span>
                                </label>
                                <label class="flex flex-col gap-2 text-sm font-bold">
                                    ملاحظات للمندوب (اختياري)
                                    <input name="notes" type="text" placeholder="أي تفاصيل تساعد المندوب" class="h-11 rounded-xl border border-border px-3 font-normal outline-none transition placeholder:text-muted-foreground/70 focus:border-primary focus:ring-2 focus:ring-primary/10" />
                                </label>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-border/70 bg-white p-5 shadow-sm sm:p-7">
                            <h2 class="text-lg font-extrabold">طريقة الدفع</h2>
                            <div class="mt-4 rounded-2xl bg-pastel-lilac px-4 py-4">
                                <p class="text-sm font-bold text-primary">الدفع عند الاستلام</p>
                                <p class="mt-1 text-xs text-muted-foreground">هتدفع كاش لما الطلب يوصلك</p>
                            </div>
                        </div>
                    </section>

                    <aside class="rounded-3xl border border-border/70 bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-lg font-extrabold">ملخص الطلب</h2>
                        <p class="mt-1 text-xs text-muted-foreground">{{ formatNumber(itemCount) }} منتجات</p>

                        <div class="mt-5 space-y-3 border-b border-border pb-5 text-sm">
                            <div v-for="item in items" :key="item.id" class="flex items-center justify-between gap-3">
                                <span class="truncate text-muted-foreground">{{ item.product.name }} × {{ formatNumber(item.quantity) }}</span>
                                <span class="shrink-0 font-semibold">{{ formatPrice(Number(item.product.price) * item.quantity) }}</span>
                            </div>
                        </div>

                        <dl class="mt-5 space-y-4 text-sm">
                            <div class="flex items-center justify-between text-muted-foreground"><dt>المجموع الفرعي</dt><dd class="font-semibold text-ink">{{ formatPrice(subtotal) }}</dd></div>
                            <div class="flex items-center justify-between text-muted-foreground"><dt>رسوم التوصيل</dt><dd class="font-semibold text-ink">{{ formatPrice(deliveryFee) }}</dd></div>
                            <div class="flex items-center justify-between border-t border-border pt-4 text-base font-extrabold"><dt>الإجمالي</dt><dd class="text-primary">{{ formatPrice(total) }}</dd></div>
                        </dl>

                        <p v-if="errors.cart" class="mt-4 text-xs font-semibold text-destructive">{{ errors.cart }}</p>
                        <button type="submit" :disabled="processing" class="mt-6 h-12 w-full rounded-2xl bg-primary text-sm font-extrabold text-white shadow-lg shadow-primary/20 transition hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60">
                            {{ processing ? 'جارٍ تأكيد الطلب...' : 'تأكيد الطلب' }}
                        </button>
                    </aside>
                </Form>
            </div>
        </main>
    </StorefrontLayout>
</template>
