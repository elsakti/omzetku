<script setup lang="ts">
import { onMounted, ref } from 'vue';

const props = defineProps<{
    isVisible?: boolean;
}>();

// Counter animation logic
const counters = [
    { id: 1, target: 220, label: 'Sekolah Mitra', value: ref(0) },
    { id: 2, target: 5000, label: 'Siswa Wirausaha', value: ref(0) },
];

const animateCounter = (counter: any) => {
    const duration = 2000; // 2 seconds
    const increment = counter.target / (duration / 16); // 60fps approx
    let current = 0;

    const updateCount = () => {
        current += increment;
        if (current < counter.target) {
            counter.value.value = Math.floor(current);
            requestAnimationFrame(updateCount);
        } else {
            counter.value.value = counter.target;
        }
    };

    updateCount();
};

onMounted(() => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                counters.forEach(c => animateCounter(c));
                observer.disconnect();
            }
        });
    }, { threshold: 0.5 });

    const section = document.getElementById('counter-section');
    if (section) observer.observe(section);
});
</script>

<template>
    <section class="py-16 bg-white border-b border-border">
        <div class="max-w-[1200px] mx-auto px-6">
            <h2 class="sr-only">Statistik Pencapaian</h2>
            <div id="counter-section" class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div v-for="(counter, index) in counters" :key="counter.id" 
                     class="text-center fade-in-up"
                     :class="`delay-${index * 100}`">
                    <div class="text-[2.5rem] text-secondary font-bold font-[Poppins] leading-[1.2] inline-block">
                        {{ counter.value.value.toLocaleString('id-ID') }}
                    </div>
                    <span class="text-[2.5rem] text-secondary font-bold">+</span>
                    <p class="text-lg font-medium text-text-secondary">{{ counter.label }}</p>
                </div>
                
                <div class="text-center fade-in-up delay-200">
                    <h2 class="text-[2.5rem] text-secondary font-bold font-[Poppins] leading-[1.2] inline-block m-0">
                        Nasional
                    </h2>
                    <p class="text-lg font-medium text-text-secondary">Jangkauan Program</p>
                </div>
            </div>
            <p class="text-center max-w-[700px] mx-auto italic text-muted-foreground fade-in-up delay-300">
                "Dipercaya institusi pendidikan di berbagai provinsi untuk digitalisasi laporan SPW."
            </p>
        </div>
    </section>
</template>
