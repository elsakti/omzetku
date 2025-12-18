<script setup lang="ts">
// No imports needed for this component
</script>

<template>
    <section id="hero" class="pt-[calc(70px+4rem)] pb-16 overflow-hidden">
        <div class="max-w-[1200px] mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-[1.2fr_1fr] gap-12 items-center">
                <!-- Hero Content -->
                <div class="hero-content fade-in-up">
                    <h1 class="font-[Poppins] text-[2.5rem] md:text-[3.5rem] font-bold leading-[1.2] tracking-[-0.02em] mb-6">
                        Data Omset Rapi,<br>
                        <span class="highlight-text relative text-secondary inline-block z-[1]">
                            Wirausaha Sekolah Tumbuh
                            <span class="absolute bottom-0.5 left-0 w-full h-3 bg-accent -z-10 opacity-70"></span>
                        </span>
                    </h1>
                    <p class="text-lg text-muted-foreground mb-10 max-w-[500px]">
                        Platform digital terintegrasi untuk Sekolah Pencetak Wirausaha (SPW). Pantau perkembangan bisnis siswa, kelola laporan, dan cetak pengusaha muda tanpa ribet administrasi.
                    </p>
                    <div class="hero-actions flex gap-4 flex-wrap">
                        <a
                            href="#cta"
                            class="inline-flex items-center justify-center px-6 py-3 bg-primary text-primary-foreground font-[Poppins] font-semibold rounded-lg transition-all duration-[250ms] hover:bg-primary-hover hover:shadow-[0_4px_12px_rgba(255,205,67,0.4)] hover:-translate-y-0.5 active:scale-[0.98]"
                        >
                            Daftarkan Sekolah
                        </a>
                        <a
                            href="#features"
                            class="inline-flex items-center justify-center px-6 py-3 bg-transparent text-foreground font-[Poppins] font-semibold rounded-lg border border-border transition-all duration-[250ms] hover:border-foreground hover:bg-[rgba(0,0,0,0.02)]"
                        >
                            Pelajari Fitur
                        </a>
                    </div>
                </div>

                <!-- Hero Visual -->
                <div class="hero-visual relative flex justify-center fade-in-up delay-200">
                    <!-- Abstract Shapes -->
                    <div class="abstract-shape shape-1 absolute w-[200px] h-[200px] bg-accent rounded-full -top-10 -right-10 opacity-50 z-[1]"></div>
                    <div class="abstract-shape shape-2 absolute w-[150px] h-[150px] bg-secondary-light rounded-full -bottom-8 -left-8 opacity-60 z-[1]"></div>

                    <!-- Hero Card -->
                    <div class="hero-card relative bg-white rounded-2xl shadow-[0_20px_40px_rgba(0,0,0,0.12)] p-6 w-full max-w-[400px] z-[2] border border-border">
                        <!-- Card Header -->
                        <div class="card-header flex gap-1.5 mb-6">
                            <div class="dot w-2.5 h-2.5 rounded-full bg-[#FF5F56]"></div>
                            <div class="dot w-2.5 h-2.5 rounded-full bg-[#FFBD2E]"></div>
                            <div class="dot w-2.5 h-2.5 rounded-full bg-[#27C93F]"></div>
                        </div>

                        <!-- Card Body Visual -->
                        <div class="card-body-visual flex flex-col gap-6">
                            <!-- Chart Mockup -->
                            <div class="chart-mockup flex items-end gap-3 h-[100px] pb-2.5 border-b-2 border-background">
                                <div class="bar bar-1 w-[20%] bg-secondary-light rounded-t-[4px] h-[40%]"></div>
                                <div class="bar bar-2 w-[20%] bg-secondary-light rounded-t-[4px] h-[60%]"></div>
                                <div class="bar bar-3 w-[20%] bg-secondary-light rounded-t-[4px] h-[50%]"></div>
                                <div class="bar bar-4 w-[20%] bg-secondary rounded-t-[4px] h-[80%]"></div>
                            </div>

                            <!-- Stats Mockup -->
                            <div class="stats-mockup flex flex-col gap-2">
                                <div class="stat-line h-2.5 bg-background rounded w-full"></div>
                                <div class="stat-line w-70 h-2.5 bg-background rounded w-[70%]"></div>
                            </div>
                        </div>

                        <!-- Floating Badge -->
                        <div class="floating-badge absolute bg-white px-5 py-3 rounded-[50px] shadow-[0_10px_25px_rgba(0,0,0,0.1)] flex items-center gap-2 font-bold text-sm bottom-5 -right-5 z-[3] border border-border font-[Poppins]">
                            <span class="icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                    <polyline points="17 6 23 6 23 12"></polyline>
                                </svg>
                            </span>
                            <span>Omset +24%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>