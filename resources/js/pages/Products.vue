<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, InfiniteScroll, Link, router } from '@inertiajs/vue3';
import {
    ChevronLeft,
    ChevronRight,
    Home,
    LayoutGrid,
    LoaderCircle,
    ShoppingCart,
    User,
} from 'lucide-vue-next';
import ProductCard from '@/components/home/ProductCard.vue';
import StorefrontLayout from '@/components/layout/StorefrontLayout.vue';
import { Button } from '@/components/ui/button';
import { formatNumber } from '@/lib/format';
import { index as productsIndex } from '@/routes/products';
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
const productsGrid = ref<HTMLElement | null>(null);
const infiniteScrollKey = ref(0);
const loadError = ref(false);

watch(
    () => props.filters.q,
    (value) => {
        search.value = value ?? '';
    },
);

watch(
    () => props.filters.sort,
    (value) => {
        selectedSort.value = value ?? 'popular';
    },
);

const currentCategory = computed(() => props.filters.category || 'all');

const infiniteScrollParams = {
    onBefore: () => {
        loadError.value = false;
    },
    onError: () => {
        loadError.value = true;
    },
    onHttpException: () => {
        loadError.value = true;
    },
    onNetworkError: () => {
        loadError.value = true;
    },
};

const paginationLinks = computed(() =>
    props.products.meta.links.map((link) => {
        const isPrevious = link.label.includes('Previous');
        const isNext = link.label.includes('Next');
        const isEllipsis = link.label === '...';
        const label = link.label
            .replaceAll('&laquo;', '')
            .replaceAll('&raquo;', '')
            .replace('Previous', 'السابق')
            .replace('Next', 'التالي')
            .trim();

        return {
            ...link,
            label: isEllipsis ? '…' : label,
            isPrevious,
            isNext,
            isEllipsis,
        };
    }),
);

function visitProducts(params: Record<string, string | undefined>): void {
    loadError.value = false;
    infiniteScrollKey.value += 1;

    router.get(
        productsIndex.url({
            query: {
                category: params.category,
                q: params.q,
                sort: params.sort ?? selectedSort.value,
            },
        }),
        {},
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            reset: ['products'],
        },
    );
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

function changeSort(): void {
    visitProducts({
        category:
            currentCategory.value === 'all' ? undefined : currentCategory.value,
        q: search.value || undefined,
        sort: selectedSort.value,
    });
}

function scrollToProductsGrid(): void {
    infiniteScrollKey.value += 1;
    productsGrid.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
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
                                @change="changeSort"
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
                            @change="changeSort"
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
                <section
                    ref="productsGrid"
                    class="mt-5 scroll-mt-48 lg:mt-6 lg:scroll-mt-24"
                    aria-label="قائمة المنتجات"
                >
                    <InfiniteScroll
                        :key="infiniteScrollKey"
                        data="products"
                        manual
                        only-next
                        preserve-url
                        as="div"
                        :params="infiniteScrollParams"
                    >
                        <div
                            v-if="products.data.length > 0"
                            class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4"
                        >
                            <ProductCard
                                v-for="(product, index) in products.data"
                                :key="product.id"
                                :product="product"
                                :index="
                                    (products.meta.current_page - 1) *
                                        products.meta.per_page +
                                    index
                                "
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

                        <template #next="{ loading, fetch, hasMore }">
                            <div
                                v-if="hasMore"
                                class="mt-8 flex flex-col items-center justify-center md:hidden"
                            >
                                <Button
                                    type="button"
                                    variant="outline"
                                    class="h-12 min-w-40 rounded-xl px-8"
                                    :disabled="loading"
                                    @click="fetch"
                                >
                                    <LoaderCircle
                                        v-if="loading"
                                        class="size-4 animate-spin"
                                    />
                                    <span>
                                        {{
                                            loading
                                                ? 'جارٍ التحميل…'
                                                : loadError
                                                  ? 'إعادة المحاولة'
                                                  : 'عرض المزيد'
                                        }}
                                    </span>
                                </Button>
                                <p
                                    v-if="loadError"
                                    class="mt-2 text-sm text-destructive"
                                >
                                    تعذّر تحميل المزيد، حاول مرة أخرى.
                                </p>
                            </div>
                        </template>
                    </InfiniteScroll>

                    <nav
                        v-if="products.meta.last_page > 1"
                        class="mt-10 hidden items-center justify-center gap-2 sm:gap-3 md:flex"
                        aria-label="التنقل بين الصفحات"
                    >
                        <template
                            v-for="(link, index) in paginationLinks"
                            :key="`${link.label}-${index}`"
                        >
                            <span
                                v-if="link.isEllipsis"
                                class="px-1 text-base font-semibold text-muted-foreground sm:px-2"
                                aria-hidden="true"
                            >
                                …
                            </span>

                            <span
                                v-else-if="link.url === null"
                                :class="[
                                    'inline-flex h-11 items-center rounded-xl border border-border/70 px-3 text-sm font-semibold text-muted-foreground/50 sm:px-4',
                                    link.isPrevious || link.isNext
                                        ? 'gap-2'
                                        : 'min-w-11 justify-center px-0',
                                ]"
                                :aria-disabled="true"
                            >
                                <ChevronRight
                                    v-if="link.isPrevious"
                                    class="size-4"
                                />
                                <span>{{ link.label }}</span>
                                <ChevronLeft
                                    v-if="link.isNext"
                                    class="size-4"
                                />
                            </span>

                            <Link
                                v-else
                                :href="link.url"
                                preserve-scroll
                                preserve-state
                                :on-success="scrollToProductsGrid"
                                :aria-current="link.active ? 'page' : undefined"
                                :aria-label="
                                    link.isPrevious
                                        ? 'الصفحة السابقة'
                                        : link.isNext
                                          ? 'الصفحة التالية'
                                          : `الصفحة ${link.label}`
                                "
                                :class="[
                                    'inline-flex h-11 items-center rounded-xl border text-sm font-semibold transition focus-visible:ring-2 focus-visible:ring-ring/40 focus-visible:ring-offset-2 focus-visible:outline-none',
                                    link.active
                                        ? 'border-primary bg-primary text-primary-foreground shadow-sm'
                                        : 'border-border bg-white text-ink hover:border-primary/30 hover:bg-primary/5',
                                    link.isPrevious || link.isNext
                                        ? 'gap-2 px-3 sm:px-4'
                                        : 'min-w-11 justify-center px-0',
                                ]"
                            >
                                <ChevronRight
                                    v-if="link.isPrevious"
                                    class="size-4"
                                />
                                <span>{{ link.label }}</span>
                                <ChevronLeft
                                    v-if="link.isNext"
                                    class="size-4"
                                />
                            </Link>
                        </template>
                    </nav>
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
