<script setup lang="ts">
// No imports needed
</script>

<template>
    <section id="team" class="relative overflow-hidden py-24">
        <!-- Background Elements -->
        <div
            class="pointer-events-none absolute top-0 left-1/2 h-full w-full max-w-[1400px] -translate-x-1/2"
        >
            <div
                class="absolute top-[20%] left-[10%] h-[500px] w-[500px] rounded-full bg-primary/5 blur-[100px]"
            ></div>
            <div
                class="absolute right-[10%] bottom-[20%] h-[500px] w-[500px] rounded-full bg-secondary/5 blur-[100px]"
            ></div>
        </div>

        <div class="relative z-10 mx-auto max-w-[1000px] px-6">
            <!-- Section Header -->
            <div class="fade-in-up mb-20 text-center">
                <h2
                    class="mb-6 font-[Poppins] text-4xl font-bold tracking-tight text-foreground md:text-5xl"
                >
                    Meet the
                    <span
                        class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent"
                        >Minds</span
                    >
                </h2>
                <p
                    class="mx-auto max-w-[500px] text-lg leading-relaxed text-muted-foreground"
                >
                    Dua peran kunci yang memastikan Omzetku memberikan dampak
                    nyata bagi pendidikan vokasi.
                </p>
            </div>

            <!-- Team Grid -->
            <div class="mb-20 grid grid-cols-1 gap-8 md:grid-cols-3 md:gap-8">
                <!-- Role 1: Pembimbing -->
                <div class="group fade-in-up delay-100">
                    <div
                        class="relative overflow-hidden rounded-[2rem] border border-white/60 bg-white/40 p-8 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:bg-white/60 hover:shadow-[0_20px_40px_rgba(0,0,0,0.05)]"
                    >
                        <!-- Hover Gradient -->
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                        ></div>

                        <div class="relative z-10 flex flex-col items-center">
                            <div class="relative mb-8">
                                <div
                                    class="h-32 w-32 rotate-3 overflow-hidden rounded-2xl border-4 border-white shadow-lg transition-transform duration-500 group-hover:scale-105 group-hover:rotate-0"
                                >
                                    <img
                                        src="https://gaeni.org/public/storage/instructor-images/8CyoxGtMyQ7WZXeluV6gTTDwB16ojJQvUxOL3cU9.jpg"
                                        alt="Dr. Gatot Priowirjanto"
                                        class="h-full w-full object-cover"
                                    />
                                </div>
                            </div>

                            <h3
                                class="mb-2 font-[Poppins] text-xl font-bold text-foreground"
                            >
                                Dr. Gatot Priowirjanto
                            </h3>
                            <div
                                class="mb-6 rounded-full bg-primary/10 px-4 py-1.5 text-sm font-semibold text-primary"
                            >
                                Advisor & Visionary
                            </div>

                            <p
                                class="text-center leading-relaxed text-muted-foreground"
                            >
                                "Membimbing arah strategis untuk mencetak
                                wirausaha muda yang kompeten dan siap kerja."
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Role 2: Fullstack Engineer -->
                <div class="group fade-in-up delay-200">
                    <div
                        class="relative overflow-hidden rounded-[2rem] border border-white/60 bg-white/40 p-8 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:bg-white/60 hover:shadow-[0_20px_40px_rgba(0,0,0,0.05)]"
                    >
                        <!-- Hover Gradient -->
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-secondary/5 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                        ></div>

                        <div class="relative z-10 flex flex-col items-center">
                            <div class="relative mb-8">
                                <div
                                    class="h-32 w-32 -rotate-3 overflow-hidden rounded-2xl border-4 border-white shadow-lg transition-transform duration-500 group-hover:scale-105 group-hover:rotate-0"
                                >
                                    <img
                                        src="https://gaeni.org/public/storage/instructor-images/FIgo4on8exCHsY5rQNKpbbATspLWY38GEYekWZrt.png"
                                        alt="Rakha Bagusakti"
                                        class="h-full w-full object-cover"
                                    />
                                </div>
                            </div>

                            <h3
                                class="mb-2 font-[Poppins] text-xl font-bold text-foreground"
                            >
                                Rakha Bagusakti
                            </h3>
                            <div
                                class="mb-6 rounded-full bg-secondary/10 px-4 py-1.5 text-sm font-semibold text-secondary"
                            >
                                Tech Lead & Builder
                            </div>

                            <p
                                class="text-center leading-relaxed text-muted-foreground"
                            >
                                "Merancang sistem yang seamless dan intuitif
                                untuk pengalaman pengguna yang tak terlupakan."
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Role 3: Administrator -->
                <div class="group fade-in-up delay-300">
                    <div
                        class="relative overflow-hidden rounded-[2rem] border border-white/60 bg-white/40 p-8 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:bg-white/60 hover:shadow-[0_20px_40px_rgba(0,0,0,0.05)]"
                    >
                        <!-- Hover Gradient -->
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-green-500/5 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                        ></div>

                        <div class="relative z-10 flex flex-col items-center">
                            <div class="relative mb-8">
                                <div
                                    class="h-32 w-32 rotate-2 overflow-hidden rounded-2xl border-4 border-white shadow-lg transition-transform duration-500 group-hover:scale-105 group-hover:rotate-0"
                                >
                                    <img
                                        src="https://gaeni.org/public/storage/instructor-images/gzXbWuTDO0nIqOZwLBImXfhvA302vyrDHCGwjrfy.png"
                                        alt="Taqiyya Adha"
                                        class="h-full w-full object-cover"
                                    />
                                </div>
                            </div>

                            <h3
                                class="mb-2 font-[Poppins] text-xl font-bold text-foreground"
                            >
                                Taqiyya Adha
                            </h3>
                            <div
                                class="mb-6 rounded-full bg-green-500/10 px-4 py-1.5 text-sm font-semibold text-green-600"
                            >
                                Support & Administrator
                            </div>

                            <p
                                class="text-center leading-relaxed text-muted-foreground"
                            >
                                "Memberikan dukungan terbaik bagi pengguna &
                                menjaga sistem berjalan dengan lancar."
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Minimal Contact -->
            <div
                class="fade-in-up flex flex-wrap justify-center gap-4 delay-300"
            >
                <!-- WhatsApp Button -->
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
                        WhatsApp Kami
                    </span>
                </a>
                <!-- Email Button -->
                <a
                    href="mailto:sekretariatgema@gmail.com"
                    class="group flex items-center gap-3 rounded-full border border-border bg-white px-6 py-3 shadow-sm transition-all duration-300 hover:scale-105 hover:border-primary/30 hover:shadow-md"
                >
                    <div
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-50 transition-colors group-hover:bg-primary/10"
                    >
                        <svg
                            class="h-4 w-4 text-muted-foreground transition-colors group-hover:text-primary"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                            />
                        </svg>
                    </div>
                    <span
                        class="text-sm font-medium text-muted-foreground transition-colors group-hover:text-foreground"
                    >
                        sekretariatgema@gmail.com
                    </span>
                </a>
            </div>
        </div>
    </section>
</template>
