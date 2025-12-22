<script setup lang="ts">
// No imports needed for this component
</script>

<template>
    <section
        id="hero"
        class="relative overflow-visible pt-[calc(70px+4rem)] pb-20"
    >
        <!-- Background Elements -->
        <div
            class="pointer-events-none absolute top-20 right-0 -z-10 h-[600px] w-[600px] rounded-full bg-primary/10 blur-[100px]"
        ></div>
        <div
            class="pointer-events-none absolute bottom-0 left-0 -z-10 h-[400px] w-[400px] rounded-full bg-secondary/10 blur-[80px]"
        ></div>

        <div class="mx-auto max-w-[1200px] px-6">
            <div
                class="grid grid-cols-1 items-center gap-12 md:grid-cols-[1.2fr_1fr]"
            >
                <!-- Hero Content -->
                <div class="hero-content fade-in-up">
                    <div
                        class="text-primary-hover mb-6 inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-3 py-1 text-sm font-semibold"
                    >
                        <span class="relative flex h-2 w-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary opacity-75"
                            ></span>
                            <span
                                class="relative inline-flex h-2 w-2 rounded-full bg-primary"
                            ></span>
                        </span>
                        Platform SPW #1 di Indonesia
                    </div>

                    <h1
                        class="mb-6 font-[Poppins] text-[2.75rem] leading-[1.1] font-bold tracking-[-0.02em] text-foreground md:text-[4rem]"
                    >
                        Data Omset Rapi,<br />
                        <span
                            class="relative z-[1] inline-block bg-gradient-to-r from-secondary to-blue-600 bg-clip-text text-transparent"
                        >
                            Wirausaha Sekolah Tumbuh
                        </span>
                    </h1>
                    <p
                        class="mb-10 max-w-[540px] text-lg leading-relaxed text-muted-foreground md:text-xl"
                    >
                        Platform digital terintegrasi untuk Sekolah Pencetak
                        Wirausaha (SPW). Pantau perkembangan bisnis siswa,
                        kelola laporan, dan cetak pengusaha muda tanpa ribet
                        administrasi.
                    </p>
                    <div class="hero-actions flex flex-wrap gap-4">
                        <a
                            href="#cta"
                            class="hover:bg-primary-hover inline-flex items-center justify-center rounded-xl bg-primary px-8 py-4 font-[Poppins] font-bold text-primary-foreground transition-all duration-[250ms] hover:-translate-y-1 hover:shadow-[0_4px_20px_rgba(255,205,67,0.5)] active:scale-[0.98]"
                        >
                            Daftarkan Sekolah
                        </a>
                        <a
                            href="https://wa.me/6281234567890"
                            target="_blank"
                            class="group flex items-center gap-3 rounded-full border border-border bg-white px-6 py-3 shadow-sm transition-all duration-300 hover:scale-105 hover:border-green-500/30 hover:shadow-md"
                        >
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-50 transition-colors group-hover:bg-green-500/10"
                            >
                                <svg
                                    class="h-4 w-4 text-muted-foreground transition-colors group-hover:text-green-600"
                                    fill="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"
                                    />
                                </svg>
                            </div>
                            <span
                                class="text-sm font-medium text-muted-foreground transition-colors group-hover:text-foreground"
                            >
                                Hubungi Kami di WhatsApp
                            </span>
                        </a>
                    </div>

                    <div
                        class="mt-12 flex items-center gap-4 text-sm text-muted-foreground"
                    >
                        <div class="flex -space-x-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-gray-200"
                            >
                                <img
                                    src="https://ui-avatars.com/api/?name=A+B&background=random"
                                    alt="User"
                                />
                            </div>
                            <div
                                class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-gray-200"
                            >
                                <img
                                    src="https://ui-avatars.com/api/?name=C+D&background=random"
                                    alt="User"
                                />
                            </div>
                            <div
                                class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-gray-200"
                            >
                                <img
                                    src="https://ui-avatars.com/api/?name=E+F&background=random"
                                    alt="User"
                                />
                            </div>
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-gray-100 text-xs font-bold text-gray-600"
                            >
                                +2k
                            </div>
                        </div>
                        <p>Bergabung dengan 2,000+ siswa wirausaha</p>
                    </div>
                </div>

                <!-- Hero Visual -->
                <div
                    class="hero-visual fade-in-up relative flex justify-center delay-200 perspective-[1000px]"
                >
                    <!-- Abstract Shapes -->
                    <div
                        class="animate-pulse-slow absolute -top-10 -right-10 h-[300px] w-[300px] rounded-full bg-gradient-to-tr from-primary/30 to-transparent blur-[60px]"
                    ></div>
                    <div
                        class="animate-pulse-slow absolute -bottom-8 -left-8 h-[250px] w-[250px] rounded-full bg-gradient-to-bl from-secondary/30 to-transparent blur-[60px] delay-700"
                    ></div>

                    <!-- Hero Card -->
                    <div
                        class="hero-card glass animate-float relative z-[2] w-full max-w-[420px] rounded-2xl p-8 shadow-[0_20px_60px_rgba(0,0,0,0.15)]"
                    >
                        <!-- Card Header -->
                        <div
                            class="card-header mb-8 flex items-center justify-between"
                        >
                            <div class="flex gap-2">
                                <div
                                    class="h-3 w-3 rounded-full bg-[#FF5F56]"
                                ></div>
                                <div
                                    class="h-3 w-3 rounded-full bg-[#FFBD2E]"
                                ></div>
                                <div
                                    class="h-3 w-3 rounded-full bg-[#27C93F]"
                                ></div>
                            </div>
                            <div
                                class="rounded bg-black/5 px-2 py-1 font-mono text-xs text-muted-foreground"
                            >
                                omzetku-dashboard.exe
                            </div>
                        </div>

                        <!-- Card Body Visual -->
                        <div class="card-body-visual flex flex-col gap-8">
                            <!-- Stats Row -->
                            <div class="flex gap-4">
                                <div
                                    class="flex-1 rounded-xl border border-white/60 bg-white/50 p-4"
                                >
                                    <div
                                        class="mb-1 text-xs text-muted-foreground"
                                    >
                                        Total Omset
                                    </div>
                                    <div
                                        class="text-lg font-bold text-secondary"
                                    >
                                        Rp 45.2Jt
                                    </div>
                                    <div
                                        class="flex items-center gap-1 text-[10px] font-bold text-green-600"
                                    >
                                        <svg
                                            width="10"
                                            height="10"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="3"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <polyline
                                                points="23 6 13.5 15.5 8.5 10.5 1 18"
                                            ></polyline>
                                            <polyline
                                                points="17 6 23 6 23 12"
                                            ></polyline>
                                        </svg>
                                        +12.5%
                                    </div>
                                </div>
                                <div
                                    class="flex-1 rounded-xl border border-white/60 bg-white/50 p-4"
                                >
                                    <div
                                        class="mb-1 text-xs text-muted-foreground"
                                    >
                                        Transaksi
                                    </div>
                                    <div
                                        class="text-lg font-bold text-foreground"
                                    >
                                        1,240
                                    </div>
                                    <div
                                        class="flex items-center gap-1 text-[10px] font-bold text-green-600"
                                    >
                                        <svg
                                            width="10"
                                            height="10"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="3"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <polyline
                                                points="23 6 13.5 15.5 8.5 10.5 1 18"
                                            ></polyline>
                                            <polyline
                                                points="17 6 23 6 23 12"
                                            ></polyline>
                                        </svg>
                                        +8.2%
                                    </div>
                                </div>
                            </div>

                            <!-- Chart Mockup -->
                            <div
                                class="chart-mockup flex h-[120px] items-end gap-3 border-b border-dashed border-gray-300 pb-0"
                            >
                                <div
                                    class="group relative h-[40%] w-full rounded-t-md bg-secondary/10"
                                >
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 rounded bg-black px-2 py-1 text-[10px] text-white opacity-0 transition-opacity group-hover:opacity-100"
                                    >
                                        Rp 2.1jt
                                    </div>
                                </div>
                                <div
                                    class="group relative h-[60%] w-full rounded-t-md bg-secondary/20"
                                >
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 rounded bg-black px-2 py-1 text-[10px] text-white opacity-0 transition-opacity group-hover:opacity-100"
                                    >
                                        Rp 3.5jt
                                    </div>
                                </div>
                                <div
                                    class="group relative h-[50%] w-full rounded-t-md bg-secondary/30"
                                >
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 rounded bg-black px-2 py-1 text-[10px] text-white opacity-0 transition-opacity group-hover:opacity-100"
                                    >
                                        Rp 2.8jt
                                    </div>
                                </div>
                                <div
                                    class="group relative h-[80%] w-full rounded-t-md bg-secondary shadow-[0_0_15px_rgba(29,101,166,0.3)]"
                                >
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 rounded bg-black px-2 py-1 text-[10px] text-white opacity-100 transition-opacity"
                                    >
                                        Rp 4.5jt
                                    </div>
                                </div>
                                <div
                                    class="group relative h-[65%] w-full rounded-t-md bg-secondary/20"
                                >
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 rounded bg-black px-2 py-1 text-[10px] text-white opacity-0 transition-opacity group-hover:opacity-100"
                                    >
                                        Rp 3.8jt
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Badge -->
                        <div
                            class="animate-float-delayed absolute -right-8 bottom-8 z-[3] flex items-center gap-3 rounded-xl border border-white/50 bg-white px-4 py-3 text-sm font-bold shadow-[0_10px_25px_rgba(0,0,0,0.1)]"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-green-600"
                            >
                                <svg
                                    width="20"
                                    height="20"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <polyline
                                        points="20 6 9 17 4 12"
                                    ></polyline>
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <span
                                    class="text-[10px] font-normal text-muted-foreground"
                                    >Status Laporan</span
                                >
                                <span class="text-foreground"
                                    >Terverifikasi</span
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
