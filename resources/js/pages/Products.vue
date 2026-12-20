<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ChevronRight,
    Home,
    LayoutGrid,
    ShoppingCart,
    User,
} from 'lucide-vue-next';
import ProductCard from '@/components/home/ProductCard.vue';
import StorefrontLayout from '@/components/layout/StorefrontLayout.vue';
import { Button } from '@/components/ui/button';
import { formatNumber } from '@/lib/format';
import type { Category, Paginated, Product, ProductFilters } from '@/types';

const props = defineProps<{
    products: Paginated<Product>;
    categories: Category[];
    filters: ProductFilters;
}>();

const search = ref(props.filters.q ?? '');
const sortOptions = [
    { value: 'popular', label: 'الأكثر طلباً' },
    { value: 'price_asc', label: 'الأقل سعراً' },
    { value: 'price_desc', label: 'الأعلى سعراً' },
    { value: 'latest', label: 'الأحدث' },
] as const;

const selectedSort = ref(props.filters.sort ?? 'popular');
const items = ref<Product[]>([...props.products.data]);
const nextPageUrl = ref(props.products.links.next);
const loadingMore = ref(false);

watch(
    () => props.products,
    (value) => {
        items.value = [...value.data];
        nextPageUrl.value = value.links.next;
        loadingMore.value = false;
    },
);

watch(
    () => props.filters.q,
    (value) => {
        search.value = value ?? '';
    },
);

const currentCategory = computed(() => props.filters.category || 'all');

function visitProducts(params: Record<string, string | undefined>): void {
    router.get('/products', params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function selectCategory(slug: string): void {
    visitProducts({
        category: slug === 'all' ? undefined : slug,
        q: search.value || undefined,
    });
}

function submitSearch(): void {
    visitProducts({
        category:
            currentCategory.value === 'all' ? undefined : currentCategory.value,
        q: search.value || undefined,
    });
}

function loadMore(): void {
    if (!nextPageUrl.value || loadingMore.value) {
        return;
    }

    loadingMore.value = true;

    router.visit(nextPageUrl.value, {
        preserveState: true,
        preserveScroll: true,
        only: ['products'],
        onSuccess: (page) => {
            const next = page.props.products as Paginated<Product>;
            items.value = [...items.value, ...next.data];
            nextPageUrl.value = next.links.next;
        },
        onFinish: () => {
            loadingMore.value = false;
        },
    });
}
</script>

<template>
    <Head title="المنتجات" />

    <StorefrontLayout>
        <div class="min-h-full bg-[#FAF7FF] pb-24 text-ink lg:pb-12">
            <!-- Mobile header -->
            <header class="bg-primary px-4 pt-4 pb-4 text-white lg:hidden">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <Link
                            href="/"
                            class="grid size-11 place-items-center rounded-full bg-white/20"
                            aria-label="رجوع"
                        >
                            <ChevronRight class="size-6" />
                        </Link>
                        <h1 class="text-xl font-extrabold">كل المنتجات</h1>
                    </div>
                    <button
                        type="button"
                        class="h-11 rounded-xl bg-sun px-4 text-sm font-bold text-ink"
                    >
                        السلة (٠)
                    </button>
                </div>

                <form class="mt-3" role="search" @submit.prevent="submitSearch">
                    <label class="block">
                        <span class="sr-only">ابحث عن منتج</span>
                        <input
                            v-model="search"
                            type="search"
                            placeholder="ابحث عن منتج…"
                            class="h-12 w-full rounded-xl border-0 bg-white px-4 text-base text-ink placeholder:text-muted-foreground"
                        />
                    </label>
                </form>
            </header>

            <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:pt-8">
                <!-- Desktop breadcrumb & title -->
                <div class="hidden lg:block">
                    <nav class="text-sm text-muted-foreground">
                        <Link href="/" class="underline underline-offset-2"
                            >الرئيسية</Link
                        >
                        <span class="mx-1">›</span>
                        <span>المنتجات</span>
                    </nav>

                    <div
                        class="mt-4 flex flex-wrap items-end justify-between gap-4"
                    >
                        <div>
                            <h1 class="text-4xl font-extrabold text-ink">
                                كل المنتجات
                            </h1>
                            <p class="mt-1 text-sm text-muted-foreground">
                                {{ formatNumber(products.meta.total) }} منتجات
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <label
                                for="sort-desktop"
                                class="text-sm font-medium text-muted-foreground"
                                >ترتيب حسب</label
                            >
                            <select
                                id="sort-desktop"
                                v-model="selectedSort"
                                class="h-11 rounded-xl border border-border bg-white px-4 text-sm font-semibold text-ink"
                                aria-label="ترتيب حسب"
                            >
                                <option
                                    v-for="option in sortOptions"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.label }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <form
                        class="mt-5 flex max-w-xl items-center gap-2"
                        role="search"
                        @submit.prevent="submitSearch"
                    >
                        <label class="relative block w-full">
                            <span class="sr-only">ابحث عن منتج</span>
                            <input
                                v-model="search"
                                type="search"
                                placeholder="ابحث عن منتج…"
                                class="h-11 w-full rounded-xl border border-border bg-white px-4 ps-4 text-sm text-ink placeholder:text-muted-foreground"
                            />
                        </label>
                        <Button type="submit" class="h-11 px-5">بحث</Button>
                    </form>
                </div>

                <!-- Category filters -->
                <div
                    class="mt-4 flex gap-2 overflow-x-auto pb-1 lg:mt-6 lg:flex-wrap lg:overflow-visible"
                >
                    <Button
                        type="button"
                        :variant="
                            currentCategory === 'all' ? 'default' : 'outline'
                        "
                        class="h-11 shrink-0 rounded-xl px-5"
                        @click="selectCategory('all')"
                    >
                        الكل
                    </Button>
                    <Button
                        v-for="category in categories"
                        :key="category.id"
                        type="button"
                        :variant="
                            currentCategory === category.slug
                                ? 'default'
                                : 'outline'
                        "
                        class="h-11 shrink-0 rounded-xl px-5"
                        @click="selectCategory(category.slug)"
                    >
                        {{ category.name }}
                    </Button>
                </div>

                <!-- Mobile count + sort -->
                <div
                    class="mt-4 flex items-center justify-between gap-3 lg:hidden"
                >
                    <p class="text-sm font-semibold text-muted-foreground">
                        {{ formatNumber(products.meta.total) }} منتجات
                    </p>
                    <label class="flex items-center gap-2 text-sm">
                        <span class="text-muted-foreground">ترتيب</span>
                        <select
                            v-model="selectedSort"
                            class="h-10 rounded-xl border border-border bg-white px-3 text-sm font-semibold"
                            aria-label="ترتيب"
                        >
                            <option
                                v-for="option in sortOptions"
                                :key="option.value"
                                :value="option.value"
                            >
                                {{ option.label }}
                            </option>
                        </select>
                    </label>
                </div>

                <!-- Products grid -->
                <section class="mt-5 lg:mt-6">
                    <div
                        v-if="items.length > 0"
                        class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4"
                    >
                        <ProductCard
                            v-for="(product, index) in items"
                            :key="product.id"
                            :product="product"
                            :index="index"
                            :compact="false"
                        />
                    </div>

                    <div
                        v-else
                        class="rounded-3xl border border-dashed border-border bg-white/70 px-6 py-14 text-center"
                    >
                        <p class="text-base font-bold text-ink">
                            لا توجد منتجات مطابقة
                        </p>
                        <p class="mt-1 text-sm text-muted-foreground">
                            جرّب تغيير القسم أو كلمة البحث.
                        </p>
                    </div>

                    <div v-if="nextPageUrl" class="mt-8 flex justify-center">
                        <Button
                            type="button"
                            variant="outline"
                            class="h-12 min-w-40 rounded-xl px-8"
                            :disabled="loadingMore"
                            @click="loadMore"
                        >
                            {{ loadingMore ? 'جارٍ التحميل…' : 'عرض المزيد' }}
                        </Button>
                    </div>
                </section>
            </div>

            <!-- Mobile bottom nav -->
            <nav
                class="fixed inset-x-0 bottom-0 z-40 border-t border-border bg-white/95 px-2 pt-2 pb-[max(env(safe-area-inset-bottom),0.5rem)] backdrop-blur lg:hidden"
                aria-label="التنقل السفلي"
            >
                <div class="mx-auto grid max-w-md grid-cols-4 gap-1">
                    <Link
                        href="/"
                        class="flex flex-col items-center gap-1 rounded-xl py-2 text-xs font-semibold text-muted-foreground"
                    >
                        <Home class="size-5" />
                        <span>الرئيسية</span>
                    </Link>
                    <Link
                        href="/products"
                        class="flex flex-col items-center gap-1 rounded-xl bg-primary/10 py-2 text-xs font-bold text-primary"
                    >
                        <LayoutGrid class="size-5" />
                        <span>الأقسام</span>
                    </Link>
                    <button
                        type="button"
                        class="flex flex-col items-center gap-1 rounded-xl py-2 text-xs font-semibold text-muted-foreground"
                    >
                        <ShoppingCart class="size-5" />
                        <span>السلة</span>
                    </button>
                    <button
                        type="button"
                        class="flex flex-col items-center gap-1 rounded-xl py-2 text-xs font-semibold text-muted-foreground"
                    >
                        <User class="size-5" />
                        <span>حسابي</span>
                    </button>
                </div>
            </nav>
        </div>
    </StorefrontLayout>
</template>
