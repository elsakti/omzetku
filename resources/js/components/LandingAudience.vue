<template>
    <section id="audience" class="py-20 bg-white">
        <div class="max-w-[1200px] mx-auto px-6">
            <div class="text-center mb-12 fade-in-up">
                <h2 class="text-[2rem] font-bold text-foreground mb-4 font-[Poppins]">Siapa yang Terbantu?</h2>
            </div>

            <div class="flex flex-col md:flex-row justify-between gap-6">
                <!-- Sekolah -->
                <div class="bg-white p-8 rounded-2xl border-l-4 border-primary shadow-sm flex flex-col md:items-start gap-6 flex-1 fade-in-up">
                    <div class="w-[60px] h-[60px] bg-[#FFF3D1] text-[#b48811] rounded-xl flex items-center justify-center shrink-0">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4 8 4v14"/><path d="M17 21v-8"/><path d="M7 21v-8"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 font-[Poppins]">SEKOLAH</h3>
                        <p class="text-muted-foreground">Kelola program kewirausahaan dengan data yang terukur. Hasilkan laporan akurat untuk stakeholder tanpa proses manual yang melelahkan.</p>
                    </div>
                </div>
                
                <!-- Guru -->
                <div class="bg-white p-8 rounded-2xl border-l-4 border-secondary shadow-sm flex flex-col md:items-start gap-6 flex-1 fade-in-up delay-100">
                    <div class="w-[60px] h-[60px] bg-[#E8F4FC] text-secondary rounded-xl flex items-center justify-center shrink-0">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 font-[Poppins]">GURU PEMBIMBING</h3>
                        <p class="text-muted-foreground">Pantau perkembangan wirausaha siswa secara real-time. Fokus pada pembimbingan strategi bisnis, bukan sekadar rekap data.</p>
                    </div>
                </div>

                <!-- Siswa -->
                <div class="bg-white p-8 rounded-2xl border-l-4 border-success shadow-sm flex flex-col md:items-start gap-6 flex-1 fade-in-up delay-200">
                    <div class="w-[60px] h-[60px] bg-[#dcfce7] text-success rounded-xl flex items-center justify-center shrink-0">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2 font-[Poppins]">SISWA WIRAUSAHA</h3>
                        <p class="text-muted-foreground">Catat omset usaha dengan mudah lewat HP. Bangun portofolio bisnis dan habit pencatatan keuangan sejak dini.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
