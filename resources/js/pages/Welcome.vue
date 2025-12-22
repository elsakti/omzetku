<script setup lang="ts">
import LandingAbout from '@/components/LandingAbout.vue';
import LandingAudience from '@/components/LandingAudience.vue';
import LandingCTA from '@/components/LandingCTA.vue';
import LandingFeatures from '@/components/LandingFeatures.vue';
import LandingFooter from '@/components/LandingFooter.vue';
import LandingHero from '@/components/LandingHero.vue';
import LandingLeaderboard from '@/components/LandingLeaderboard.vue';
import LandingNav from '@/components/LandingNav.vue';
import LandingRoadmap from '@/components/LandingRoadmap.vue';
import LandingTeam from '@/components/LandingTeam.vue';
import LandingTrust from '@/components/LandingTrust.vue';
import { onMounted } from 'vue';

onMounted(() => {
    // Fade-in animation observer
    const fadeElements = document.querySelectorAll('.fade-in-up');

    const fadeObserverOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    };

    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                fadeObserver.unobserve(entry.target);
            }
        });
    }, fadeObserverOptions);

    fadeElements.forEach((el) => fadeObserver.observe(el));
});
</script>

<template>
    <div
        class="relative min-h-screen overflow-hidden bg-background font-sans text-foreground"
    >
        <!-- Global Background Pattern -->
        <div
            class="bg-grid-pattern pointer-events-none absolute inset-0 z-0 opacity-[0.4]"
        ></div>
        <div
            class="pointer-events-none absolute top-0 left-0 z-0 h-[500px] w-full bg-gradient-to-b from-white to-transparent"
        ></div>

        <div class="relative z-10">
            <LandingNav />
            <main>
                <LandingHero />
                <LandingTrust />
                <LandingAbout />
                <LandingRoadmap />
                <LandingFeatures />
                <LandingLeaderboard />
                <LandingAudience />
                <LandingCTA />
            </main>
            <LandingTeam />
            <LandingFooter />
        </div>
    </div>
</template>
