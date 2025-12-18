<script setup lang="ts">
import { onMounted } from 'vue';
import LandingNav from '@/components/LandingNav.vue';
import LandingHero from '@/components/LandingHero.vue';
import LandingTrust from '@/components/LandingTrust.vue';
import LandingAbout from '@/components/LandingAbout.vue';
import LandingRoadmap from '@/components/LandingRoadmap.vue';
import LandingFeatures from '@/components/LandingFeatures.vue';
import LandingAudience from '@/components/LandingAudience.vue';
import LandingCTA from '@/components/LandingCTA.vue';
import LandingFooter from '@/components/LandingFooter.vue';

onMounted(() => {
    // Fade-in animation observer
    const fadeElements = document.querySelectorAll('.fade-in-up');

    const fadeObserverOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                fadeObserver.unobserve(entry.target);
            }
        });
    }, fadeObserverOptions);

    fadeElements.forEach(el => fadeObserver.observe(el));
});
</script>

<template>
    <div class="bg-background min-h-screen font-sans text-foreground">
        <LandingNav />
        <main>
            <LandingHero />
            <LandingTrust />
            <LandingAbout />
            <LandingRoadmap />
            <LandingFeatures />
            <LandingAudience />
            <LandingCTA />
        </main>
        <LandingFooter />
    </div>
</template>
