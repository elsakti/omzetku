<script setup lang="ts">
import { type LandingNavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import { login } from '@/routes';

const isOpen = ref(false);
const isScrolled = ref(false);

const landingMenus: LandingNavItem[] = [
    { title: 'Tentang', href: '#about' },
    { title: 'Fitur', href: '#features' },
    { title: 'Roadmap', href: '#roadmap' },
    { title: 'Solusi', href: '#audience' },
];

onMounted(() => {
    const handleScroll = () => {
        isScrolled.value = window.scrollY > 50;
        ticking = false;
    };

    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(handleScroll);
            ticking = true;
        }
    });
});
</script>

<template>
    <header
        id="navbar"
        class="fixed top-0 left-0 w-full bg-white z-[1000] transition-shadow duration-[250ms]"
        :class="{ 'shadow-sm': isScrolled }"
    >
        <div class="max-w-[1200px] mx-auto px-6 h-[70px] flex items-center justify-between">
            <!-- Logo -->
            <Link href="/" class="flex items-center gap-2 font-[Poppins] font-extrabold text-xl text-foreground">
                <img src="/omzetku-icon.webp" alt="Omzetku" width="200" class="rounded-lg" />
            </Link>

            <!-- Mobile Menu Button -->
            <button
                @click="isOpen = !isOpen"
                class="lg:hidden p-2"
                :class="{ 'mobile-menu-active': isOpen }"
                aria-label="Buka menu navigasi"
            >
                <span class="hamburger block w-6 h-0.5 bg-foreground relative transition-colors duration-[250ms]"
                      :class="{ 'bg-transparent': isOpen }">
                    <span class="absolute w-6 h-0.5 bg-foreground -top-2 transition-all duration-[250ms]"
                          :class="isOpen ? 'rotate-45 !top-0' : ''"></span>
                    <span class="absolute w-6 h-0.5 bg-foreground top-2 transition-all duration-[250ms]"
                          :class="isOpen ? '-rotate-45 !top-0' : ''"></span>
                </span>
            </button>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-8">
                <Link
                    v-for="item in landingMenus"
                    :key="item.title"
                    :href="item.href"
                    class="font-medium text-muted-foreground text-[15px] hover:text-foreground transition-colors"
                >
                    {{ item.title }}
            </Link>

                <Link
                    :href="login.url()"
                    class="inline-flex items-center justify-center px-6 py-3 bg-primary text-primary-foreground font-[Poppins] font-semibold rounded-lg hover:bg-primary-hover transition-all duration-[250ms] hover:shadow-[0_4px_12px_rgba(255,205,67,0.4)] hover:-translate-y-0.5 active:scale-[0.98]"
                >
                    Mulai Sekarang
                </Link>
            </nav>

            <!-- Mobile Navigation -->
            <nav
                class="lg:hidden absolute top-[70px] left-0 w-full bg-white flex-col p-8 shadow-[0_10px_25px_rgba(0,0,0,0.1)] transition-all duration-[250ms]"
                :class="isOpen ? 'flex opacity-100 translate-y-0 visible' : 'hidden opacity-0 -translate-y-5 invisible'"
            >
            <Link
                    v-for="item in landingMenus"
                    :key="item.title"
                    :href="item.href"
                    @click="isOpen = false"
                    class="nav-link font-medium text-muted-foreground text-[15px] hover:text-foreground"
                >
                    {{ item.title }}
            </Link>
            <Link
                href="#cta"
                @click="isOpen = false"
                class="nav-cta w-full text-center inline-flex items-center justify-center px-6 py-3 bg-primary text-primary-foreground font-[Poppins] font-semibold rounded-lg hover:bg-primary-hover transition-all duration-[250ms] mt-4"
            >
                Mulai Sekarang
            </Link>
            </nav>
        </div>
    </header>
</template>
