<template>
    <section id="features" class="py-24 relative">
        <!-- Background Decoration -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-primary/5 rounded-full blur-[120px] -z-10 pointer-events-none"></div>

        <div class="max-w-[1200px] mx-auto px-6">
            <div class="text-center mb-16 fade-in-up max-w-[700px] mx-auto">
                <div class="inline-block px-3 py-1 rounded-full bg-secondary/10 text-secondary text-sm font-semibold mb-4">
                    Fitur Unggulan
                </div>
                <h2 class="text-[2.5rem] font-bold text-foreground mb-4 font-[Poppins] leading-tight">
                    Semua yang Anda Butuhkan untuk <span class="text-secondary">SPW Sukses</span>
                </h2>
                <p class="text-muted-foreground text-lg">
                    Kami merancang setiap fitur untuk memudahkan pengelolaan Sekolah Pencetak Wirausaha, dari pencatatan hingga pelaporan.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group bg-white p-8 rounded-2xl border border-border transition-all duration-300 hover:border-primary/50 hover:shadow-[0_10px_40px_rgba(0,0,0,0.08)] hover:-translate-y-1 fade-in-up relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-primary/10 rounded-bl-[100px] -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 text-primary-hover group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins] group-hover:text-primary transition-colors">Autentikasi Aman</h3>
                    <p class="text-muted-foreground leading-relaxed">Akses terpisah dan aman untuk peran Admin, Guru, dan Siswa dengan sistem enkripsi terkini.</p>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-white p-8 rounded-2xl border border-border transition-all duration-300 hover:border-secondary/50 hover:shadow-[0_10px_40px_rgba(0,0,0,0.08)] hover:-translate-y-1 fade-in-up delay-100 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-secondary/10 rounded-bl-[100px] -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>

                    <div class="w-14 h-14 bg-secondary/10 rounded-xl flex items-center justify-center mb-6 text-secondary group-hover:bg-secondary group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins] group-hover:text-secondary transition-colors">Input Omset Cepat</h3>
                    <p class="text-muted-foreground leading-relaxed">Form sederhana untuk mencatat transaksi harian maupun rekap bulanan dalam hitungan detik.</p>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-white p-8 rounded-2xl border border-border transition-all duration-300 hover:border-green-500/50 hover:shadow-[0_10px_40px_rgba(0,0,0,0.08)] hover:-translate-y-1 fade-in-up delay-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-green-100 rounded-bl-[100px] -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>

                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-6 text-green-600 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins] group-hover:text-green-600 transition-colors">Monitoring Guru</h3>
                    <p class="text-muted-foreground leading-relaxed">Guru dapat memvalidasi data, memberikan feedback, dan memantau progress siswa secara real-time.</p>
                </div>

                <!-- Feature 4 -->
                <div class="group bg-white p-8 rounded-2xl border border-border transition-all duration-300 hover:border-purple-500/50 hover:shadow-[0_10px_40px_rgba(0,0,0,0.08)] hover:-translate-y-1 fade-in-up">
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-6 text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins] group-hover:text-purple-600 transition-colors">Analisis Data</h3>
                    <p class="text-muted-foreground leading-relaxed">Data tersimpan rapi dan divisualisasikan dalam bentuk grafik yang mudah dipahami untuk analisis.</p>
                </div>

                <!-- Feature 5 -->
                <div class="group bg-white p-8 rounded-2xl border border-border transition-all duration-300 hover:border-orange-500/50 hover:shadow-[0_10px_40px_rgba(0,0,0,0.08)] hover:-translate-y-1 fade-in-up delay-100">
                    <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center mb-6 text-orange-600 group-hover:bg-orange-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins] group-hover:text-orange-600 transition-colors">Dashboard Admin</h3>
                    <p class="text-muted-foreground leading-relaxed">Kontrol penuh atas data sekolah, kelas, dan akun pengguna dalam satu dashboard terpusat.</p>
                </div>

                <!-- Feature 6 -->
                <div class="group bg-white p-8 rounded-2xl border border-border transition-all duration-300 hover:border-blue-500/50 hover:shadow-[0_10px_40px_rgba(0,0,0,0.08)] hover:-translate-y-1 fade-in-up delay-200">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-[Poppins] group-hover:text-blue-600 transition-colors">Manajemen Akun</h3>
                    <p class="text-muted-foreground leading-relaxed">Kemudahan pengaturan profil, reset password mandiri, dan pengelolaan data pribadi.</p>
                </div>
            </div>
        </div>
    </section>
</template>
