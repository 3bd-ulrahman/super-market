<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Check, Leaf } from 'lucide-vue-next';
import StorefrontLayout from '@/components/layout/StorefrontLayout.vue';
import { formatPrice } from '@/lib/format';

defineProps<{
    order: {
        id: number;
        orderNumber: string;
        subtotal: number | string;
        deliveryFee: number | string;
        total: number | string;
        deliveryAddress: string;
        status: string;
        createdAt: string | null;
    };
}>();
</script>

<template>
    <Head title="تم استلام الطلب" />

    <StorefrontLayout>
        <main dir="rtl" class="flex min-h-[calc(100vh-150px)] items-center justify-center bg-[#faf7ff] px-4 py-12 text-ink">
            <section class="w-full max-w-xl rounded-3xl border border-border/70 bg-white p-6 text-center shadow-sm sm:p-10">
                <Link href="/" class="mb-8 inline-flex items-center gap-2 text-lg font-extrabold text-primary">
                    <span class="grid size-10 place-items-center rounded-2xl bg-sun text-ink"><Leaf class="size-5" /></span>
                    سوق فريش
                </Link>

                <div class="mx-auto grid size-16 place-items-center rounded-full bg-primary text-white shadow-lg shadow-primary/20">
                    <Check class="size-8" />
                </div>
                <h1 class="mt-5 text-2xl font-extrabold sm:text-3xl">تم استلام طلبك</h1>
                <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-muted-foreground">شكراً لطلبك من أسواق أبو أيمن. هنجهزه ونوصله لحد البيت.</p>

                <dl class="mt-7 space-y-3 rounded-2xl bg-[#faf7ff] p-4 text-right text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-muted-foreground">رقم الطلب</dt><dd class="font-bold">#{{ order.orderNumber }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted-foreground">عنوان التوصيل</dt><dd class="max-w-[65%] text-left font-semibold">{{ order.deliveryAddress }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted-foreground">طريقة الدفع</dt><dd class="font-semibold">الدفع عند الاستلام</dd></div>
                    <div class="flex justify-between gap-4 border-t border-border pt-3"><dt class="font-bold">المبلغ المطلوب كاش</dt><dd class="font-extrabold text-primary">{{ formatPrice(order.total) }}</dd></div>
                </dl>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row-reverse">
                    <Link :href="`/orders/${order.id}`" class="inline-flex h-11 flex-1 items-center justify-center rounded-xl bg-primary px-5 text-sm font-bold text-white transition hover:bg-primary/90">تتبع الطلب</Link>
                    <Link href="/products" class="inline-flex h-11 flex-1 items-center justify-center rounded-xl border border-border px-5 text-sm font-bold text-primary transition hover:bg-primary/5">كمّل التسوق</Link>
                </div>
            </section>
        </main>
    </StorefrontLayout>
</template>
