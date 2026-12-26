<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Eye, EyeOff, Leaf, LockKeyhole, Phone } from 'lucide-vue-next';
import { ref } from 'vue';

const showPassword = ref(false);
</script>

<template>
    <Head title="تسجيل الدخول" />

    <div dir="rtl" class="relative min-h-screen overflow-hidden bg-background text-ink">
        <div class="pointer-events-none absolute -top-36 -left-24 size-80 rounded-full bg-pastel-lilac/70 blur-3xl" />
        <div class="pointer-events-none absolute -right-20 -bottom-40 size-96 rounded-full bg-pastel-cream/70 blur-3xl" />

        <header class="relative mx-auto flex w-full max-w-7xl items-center justify-between px-5 py-5 sm:px-8 lg:px-12">
            <Link href="/" class="flex items-center gap-2.5">
                <span class="grid size-11 place-items-center rounded-2xl bg-sun text-ink shadow-sm">
                    <Leaf class="size-6" />
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="text-lg font-extrabold">أسواق أبو أيمن</span>
                    <span class="text-[11px] text-muted-foreground">بقالتك على باب البيت</span>
                </span>
            </Link>

            <Link href="/" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted-foreground transition hover:text-primary">
                العودة للرئيسية
                <ArrowLeft class="size-4" />
            </Link>
        </header>

        <main class="relative mx-auto grid min-h-[calc(100vh-88px)] w-full max-w-7xl items-center gap-10 px-5 py-8 sm:px-8 lg:grid-cols-[minmax(0,0.9fr)_minmax(420px,0.85fr)] lg:gap-20 lg:px-12 lg:py-12">
            <section class="hidden lg:block">
                <div class="relative overflow-hidden rounded-[2.5rem] bg-primary px-12 py-14 text-white shadow-2xl shadow-primary/20">
                    <div class="absolute -top-20 -left-16 size-56 rounded-full border-[32px] border-white/10" />
                    <div class="absolute -right-20 -bottom-28 size-72 rounded-full border-[48px] border-sun/20" />

                    <div class="relative max-w-md">
                        <span class="mb-7 inline-flex size-16 items-center justify-center rounded-3xl bg-sun text-ink shadow-lg shadow-black/10">
                            <Leaf class="size-9" />
                        </span>
                        <p class="mb-3 text-sm font-semibold text-sun">أهلاً بك من جديد</p>
                        <h1 class="text-4xl leading-[1.25] font-extrabold tracking-tight">
                            كل احتياجات بيتك،<br />
                            <span class="text-sun">في مكان واحد.</span>
                        </h1>
                        <p class="mt-6 max-w-sm text-base leading-8 text-white/75">
                            سجّل دخولك وتابع طلباتك، واحصل على تجربة تسوق أسرع وأسهل من أسواق أبو أيمن.
                        </p>

                        <div class="mt-12 flex items-center gap-3 border-t border-white/15 pt-6 text-sm text-white/80">
                            <span class="grid size-10 place-items-center rounded-full bg-white/10 text-sun">✓</span>
                            توصيل طازج لباب البيت
                        </div>
                    </div>
                </div>
            </section>

            <section class="mx-auto w-full max-w-md">
                <div class="mb-8 text-center lg:text-right">
                    <span class="mb-4 inline-flex size-14 items-center justify-center rounded-2xl bg-pastel-lilac text-primary lg:hidden">
                        <Leaf class="size-7" />
                    </span>
                    <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">تسجيل الدخول</h2>
                    <p class="mt-3 text-sm text-muted-foreground">أدخل بياناتك للوصول إلى حسابك</p>
                </div>

                <Form action="/login" method="post" class="flex flex-col gap-5" #default="{ errors, processing }">
                    <div class="flex flex-col gap-2">
                        <label for="phone" class="text-sm font-bold">رقم الموبايل</label>
                        <div class="relative">
                            <Phone class="pointer-events-none absolute top-1/2 right-4 size-5 -translate-y-1/2 text-muted-foreground" />
                            <span class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-xs font-bold text-muted-foreground" dir="ltr">+20</span>
                            <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="010 0000 0000" class="h-13 w-full rounded-2xl border border-border bg-white pr-12 pl-14 text-left text-sm outline-none transition placeholder:text-muted-foreground focus:border-primary focus:ring-4 focus:ring-primary/10" dir="ltr" />
                        </div>
                        <p v-if="errors.phone" class="text-xs font-semibold text-destructive">{{ errors.phone }}</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="password" class="text-sm font-bold">كلمة المرور</label>
                        <div class="relative">
                            <LockKeyhole class="pointer-events-none absolute top-1/2 right-4 size-5 -translate-y-1/2 text-muted-foreground" />
                            <input id="password" name="password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" placeholder="أدخل كلمة المرور" class="h-13 w-full rounded-2xl border border-border bg-white pr-12 pl-12 text-sm outline-none transition placeholder:text-muted-foreground focus:border-primary focus:ring-4 focus:ring-primary/10" />
                            <button type="button" class="absolute top-1/2 left-4 -translate-y-1/2 text-muted-foreground transition hover:text-primary" :aria-label="showPassword ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'" @click="showPassword = !showPassword">
                                <EyeOff v-if="showPassword" class="size-5" />
                                <Eye v-else class="size-5" />
                            </button>
                        </div>
                        <p v-if="errors.password" class="text-xs font-semibold text-destructive">{{ errors.password }}</p>
                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">
                        <label class="flex cursor-pointer items-center gap-2 text-muted-foreground">
                            <input name="remember" type="checkbox" value="1" class="size-4 rounded border-border text-primary accent-primary focus:ring-primary/20" />
                            تذكرني
                        </label>
                        <button type="button" class="font-bold text-primary transition hover:text-primary/75">نسيت كلمة المرور؟</button>
                    </div>

                    <button type="submit" :disabled="processing" class="mt-2 inline-flex h-13 items-center justify-center rounded-2xl bg-primary px-6 text-base font-bold text-white shadow-lg shadow-primary/20 transition hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60">
                        {{ processing ? 'جارٍ تسجيل الدخول...' : 'تسجيل الدخول' }}
                    </button>
                </Form>

                <p class="mt-8 text-center text-sm text-muted-foreground">
                    ليس لديك حساب؟
                    <button type="button" class="font-extrabold text-primary hover:underline">أنشئ حسابًا جديدًا</button>
                </p>
            </section>
        </main>
    </div>
</template>
