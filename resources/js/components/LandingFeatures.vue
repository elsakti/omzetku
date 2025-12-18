<template>
    <section id="features" class="py-20">
        <div class="max-w-[1200px] mx-auto px-6">
            <div class="text-center mb-12 fade-in-up">
                <h2 class="text-[2rem] font-bold text-foreground mb-4 font-[Poppins]">Fitur Utama</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-lg border border-border text-center transition-all duration-250 hover:border-primary hover:shadow-md fade-in-up">
                    <div class="w-16 h-16 bg-background rounded-full flex items-center justify-center mx-auto mb-6 text-foreground">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins]">Autentikasi Aman</h3>
                    <p class="text-muted-foreground">Akses terpisah dan aman untuk peran Admin, Guru, dan Siswa.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-lg border border-border text-center transition-all duration-250 hover:border-primary hover:shadow-md fade-in-up delay-100">
                    <div class="w-16 h-16 bg-background rounded-full flex items-center justify-center mx-auto mb-6 text-foreground">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins]">Input Omset Cepat</h3>
                    <p class="text-muted-foreground">Form sederhana untuk mencatat transaksi harian maupun rekap bulanan.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-lg border border-border text-center transition-all duration-250 hover:border-primary hover:shadow-md fade-in-up delay-200">
                    <div class="w-16 h-16 bg-background rounded-full flex items-center justify-center mx-auto mb-6 text-foreground">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins]">Monitoring Guru</h3>
                    <p class="text-muted-foreground">Guru dapat memvalidasi data dan memberikan feedback langsung.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white p-8 rounded-lg border border-border text-center transition-all duration-250 hover:border-primary hover:shadow-md fade-in-up">
                    <div class="w-16 h-16 bg-background rounded-full flex items-center justify-center mx-auto mb-6 text-foreground">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins]">Analisis Data</h3>
                    <p class="text-muted-foreground">Data tersimpan rapi dan divisualisasikan untuk kemudahan analisis.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white p-8 rounded-lg border border-border text-center transition-all duration-250 hover:border-primary hover:shadow-md fade-in-up delay-100">
                    <div class="w-16 h-16 bg-background rounded-full flex items-center justify-center mx-auto mb-6 text-foreground">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins]">Dashboard Admin</h3>
                    <p class="text-muted-foreground">Kontrol penuh atas data sekolah, kelas, dan akun pengguna.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white p-8 rounded-lg border border-border text-center transition-all duration-250 hover:border-primary hover:shadow-md fade-in-up delay-200">
                    <div class="w-16 h-16 bg-background rounded-full flex items-center justify-center mx-auto mb-6 text-foreground">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins]">Manajemen Akun</h3>
                    <p class="text-muted-foreground">Kemudahan pengaturan profil dan reset password mandiri.</p>
                </div>
            </div>
        </div>
    </section>
</template>
