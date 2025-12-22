<template>
    <section id="leaderboard" class="py-24 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full bg-grid-pattern opacity-[0.3] pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/4 w-[500px] h-[500px] bg-primary/5 rounded-full blur-[100px] -z-10 pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-[400px] h-[400px] bg-secondary/5 rounded-full blur-[100px] -z-10 pointer-events-none"></div>

        <div class="max-w-[1200px] mx-auto px-6 relative z-10">
            <div class="text-center mb-16 fade-in-up">
                <div class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary-hover text-sm font-semibold mb-4">
                    Top Performa
                </div>
                <h2 class="text-[2.5rem] font-bold text-foreground mb-4 font-[Poppins]">
                    Hall of <span class="text-primary">Fame</span>
                </h2>
                <p class="text-muted-foreground text-lg max-w-[600px] mx-auto">
                    Apresiasi tertinggi untuk sekolah dan siswa dengan pencapaian omset wirausaha terbaik bulan ini.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Top Schools -->
                <div class="glass rounded-2xl p-8 fade-in-up">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary-hover">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l8-4 8 4v14M8 21v-2a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2a2 2 0 0 1 2 2h4"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold font-[Poppins]">Top 10 Sekolah</h3>
                            <p class="text-sm text-muted-foreground">Berdasarkan total omset bulan ini</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-border/50 text-left">
                                    <th class="pb-4 pl-4 font-semibold text-muted-foreground text-sm w-16">#</th>
                                    <th class="pb-4 font-semibold text-muted-foreground text-sm">Nama Sekolah</th>
                                    <th class="pb-4 pr-4 font-semibold text-muted-foreground text-sm text-right">Total Omset</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(school, index) in topSchools" :key="index" class="group border-b border-border/30 last:border-0 hover:bg-black/5 transition-colors">
                                    <td class="py-4 pl-4 font-bold text-muted-foreground group-hover:text-primary transition-colors">
                                        <span v-if="index < 3" class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs" :class="getRankColor(index)">{{ index + 1 }}</span>
                                        <span v-else>{{ index + 1 }}</span>
                                    </td>
                                    <td class="py-4 font-medium text-foreground">{{ school.name }}</td>
                                    <td class="py-4 pr-4 text-right font-bold text-secondary">{{ formatCurrency(school.revenue) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Top Students -->
                <div class="glass rounded-2xl p-8 fade-in-up delay-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold font-[Poppins]">Top 10 Siswa</h3>
                            <p class="text-sm text-muted-foreground">Wirausaha muda berprestasi</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-border/50 text-left">
                                    <th class="pb-4 pl-4 font-semibold text-muted-foreground text-sm w-16">#</th>
                                    <th class="pb-4 font-semibold text-muted-foreground text-sm">Nama Siswa</th>
                                    <th class="pb-4 font-semibold text-muted-foreground text-sm hidden sm:table-cell">Sekolah</th>
                                    <th class="pb-4 pr-4 font-semibold text-muted-foreground text-sm text-right">Omset</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(student, index) in topStudents" :key="index" class="group border-b border-border/30 last:border-0 hover:bg-black/5 transition-colors">
                                    <td class="py-4 pl-4 font-bold text-muted-foreground group-hover:text-secondary transition-colors">
                                        <span v-if="index < 3" class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs" :class="getRankColor(index)">{{ index + 1 }}</span>
                                        <span v-else>{{ index + 1 }}</span>
                                    </td>
                                    <td class="py-4 font-medium text-foreground">
                                        {{ student.name }}
                                        <div class="text-xs text-muted-foreground sm:hidden mt-0.5">{{ student.school }}</div>
                                    </td>
                                    <td class="py-4 text-sm text-muted-foreground hidden sm:table-cell">{{ student.school }}</td>
                                    <td class="py-4 pr-4 text-right font-bold text-green-600">{{ formatCurrency(student.revenue) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
const topSchools = [
    { name: 'SMK Negeri 1 Surabaya', revenue: 154200000 },
    { name: 'SMK Telkom Malang', revenue: 132500000 },
    { name: 'SMK Wikrama Bogor', revenue: 115800000 },
    { name: 'SMK Negeri 2 Yogyakarta', revenue: 98400000 },
    { name: 'SMK Raden Umar Said Kudus', revenue: 87200000 },
    { name: 'SMK Negeri 4 Bandung', revenue: 76500000 },
    { name: 'SMK Mitra Industri MM2100', revenue: 65300000 },
    { name: 'SMK Negeri 1 Denpasar', revenue: 54100000 },
    { name: 'SMK Syubbanul Wathon', revenue: 43900000 },
    { name: 'SMK Muhammadiyah 7 Gondanglegi', revenue: 32800000 },
];

const topStudents = [
    { name: 'Budi Santoso', school: 'SMK Negeri 1 Surabaya', revenue: 12500000 },
    { name: 'Siti Aminah', school: 'SMK Telkom Malang', revenue: 10800000 },
    { name: 'Rizky Pratama', school: 'SMK Wikrama Bogor', revenue: 9400000 },
    { name: 'Dewi Lestari', school: 'SMK Negeri 2 Yogyakarta', revenue: 8200000 },
    { name: 'Ahmad Fauzi', school: 'SMK Raden Umar Said Kudus', revenue: 7600000 },
    { name: 'Putri Maharani', school: 'SMK Negeri 4 Bandung', revenue: 6900000 },
    { name: 'Kevin Wijaya', school: 'SMK Mitra Industri MM2100', revenue: 5800000 },
    { name: 'Ni Luh Sari', school: 'SMK Negeri 1 Denpasar', revenue: 4700000 },
    { name: 'Muhammad Ilham', school: 'SMK Syubbanul Wathon', revenue: 3600000 },
    { name: 'Diana Puspita', school: 'SMK Muhammadiyah 7', revenue: 2500000 },
];

const formatCurrency = (value: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);
};

const getRankColor = (index: number) => {
    if (index === 0) return 'bg-yellow-100 text-yellow-700 ring-1 ring-yellow-400';
    if (index === 1) return 'bg-gray-100 text-gray-700 ring-1 ring-gray-400';
    if (index === 2) return 'bg-orange-100 text-orange-700 ring-1 ring-orange-400';
    return '';
};
</script>
