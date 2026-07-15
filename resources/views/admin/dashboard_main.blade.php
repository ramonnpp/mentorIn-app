<div x-show="currentMenu === 'dashboard'" x-transition>
    <!-- Header Ringkasan Kontrol CMS Website -->
    <div
        class="mb-6 border-b border-slate-200 pb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-black tracking-tight text-dark">Kontrol Panel Konten Website</h2>
            <p class="text-slate-500 text-sm">Monitor status publikasi, visibilitas komponen beranda, dan riwayat
                pembaruan teks Landing Page MentorIn.</p>
        </div>
        <div
            class="text-xs font-bold text-primary bg-purple-50 border border-purple-200 px-3 py-2 rounded-xl flex items-center gap-1.5 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
            Landing Page Mode: Live
        </div>
    </div>

    <!-- 📊 1. CARD INDIKATOR KONTEN & STATISTIK KUNJUNGAN (CLEAN LOOK) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <!-- Card 1: Total Kunjungan Riil -->
        <div class="bg-white border border-slate-200 p-5 rounded-2xl shadow-sm hover:border-primary transition-all">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">Total Kunjungan
                Halaman</span>
            <h3 class="text-2xl font-black text-dark mt-1">{{ number_format($totalKunjungan) }} Hits</h3>
            <span
                class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-100 inline-block mt-2">Akumulasi
                hit riil database</span>
        </div>

        <!-- Card 2: Rata-rata Kunjungan Per Hari -->
        <div class="bg-white border border-slate-200 p-5 rounded-2xl shadow-sm hover:border-primary transition-all">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">Rata-Rata
                Kunjungan</span>
            <h3 class="text-2xl font-black text-dark mt-1">{{ number_format($rataRataKunjungan) }} / Hari</h3>
            <span
                class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200 inline-block mt-2">Rasio
                performa harian aktif</span>
        </div>

        <!-- Card 3: Section Aktif / Total -->
        <div class="bg-white border border-slate-200 p-5 rounded-2xl shadow-sm hover:border-primary transition-all">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">Status Komponen
                Live</span>
            <h3 class="text-2xl font-black text-emerald-600 mt-1">
                {{ $sections->where('is_published', true)->count() }} <span
                    class="text-slate-400 text-sm font-normal">dari {{ $sections->count() }} Section</span>
            </h3>
            <span
                class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-100 inline-block mt-2">Aktif
                di halaman utama</span>
        </div>
    </div>

    <!-- 📈 2. AREA GRAFIK BATANG DATA RIIL DENGAN FILTER PERIODE -->
    <div class="bg-white border border-slate-200 p-5 rounded-2xl shadow-sm mb-6" x-data="{ currentFilter: 'minggu' }">
        <div class="mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h3 class="font-black text-sm text-dark uppercase tracking-wide">Tren Analisis Pengunjung Riil</h3>
                <p class="text-xs text-slate-400 mt-0.5">Murni menampilkan riwayat grafik kunjungan dari database log
                    sistem tanpa rekayasa data.</p>
            </div>
            <!-- Tombol Filter Multi Waktu -->
            <div class="flex border border-slate-200 rounded-xl overflow-hidden p-0.5 bg-slate-50 shrink-0">
                <button @click="currentFilter = 'minggu'; updateChart('minggu')"
                    :class="currentFilter === 'minggu' ? 'bg-white text-primary shadow-xs font-bold' :
                        'text-slate-500 font-medium'"
                    class="px-3 py-1 text-xs rounded-lg transition-all focus:outline-none">Per Minggu</button>
                <button @click="currentFilter = 'bulan'; updateChart('bulan')"
                    :class="currentFilter === 'bulan' ? 'bg-white text-primary shadow-xs font-bold' :
                        'text-slate-500 font-medium'"
                    class="px-3 py-1 text-xs rounded-lg transition-all focus:outline-none">Per Bulan</button>
                <button @click="currentFilter = 'tahun'; updateChart('tahun')"
                    :class="currentFilter === 'tahun' ? 'bg-white text-primary shadow-xs font-bold' :
                        'text-slate-500 font-medium'"
                    class="px-3 py-1 text-xs rounded-lg transition-all focus:outline-none">Per Tahun</button>
            </div>
        </div>
        <div class="w-full h-[260px] relative">
            <canvas id="visitorChart"></canvas>
        </div>
    </div>

    <!-- 🧱 3. TABEL STATUS SINKRONISASI ELEMEN WEB -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
        <div class="p-5 border-b border-slate-200 bg-slate-50/50 flex justify-between items-center">
            <div>
                <h3 class="font-black text-sm text-dark uppercase tracking-wide">Status Sinkronisasi Elemen Web</h3>
                <p class="text-xs text-slate-400 mt-0.5">Daftar pemetaan modul halaman depan yang terhubung ke database
                    `landing_sections`.</p>
            </div>
            <button @click="currentMenu = 'section-manager'; activeSectionEdit = 'hero'"
                class="px-4 py-2 bg-primary text-white font-bold text-xs rounded-xl hover:bg-primary-dark transition-colors shadow-sm">
                Buka Section Manager
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                    <tr>
                        <th class="p-4 w-[250px]">Nama Komponen Section</th>
                        <th class="p-4 w-[150px]">ID Modul DB</th>
                        <th class="p-4 w-[150px]">Status Tampil</th>
                        <th class="p-4">Jumlah Konten Terisi</th>
                        <th class="p-4 text-center w-[120px]">Navigasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @php
                        $sectionsList = [
                            'hero' => 'Hero Utama Halaman',
                            'mockup' => 'Mockup Kartu Contoh Mentor',
                            'masalah' => 'Section Narasi Masalah',
                            'kategori' => 'Grid 4 Kategori Bidang Studi',
                            'fitur' => '3 Poin Keunggulan Layanan',
                            'cara_kerja' => '4 Alur Langkah Kerja Sistem',
                            'harga' => 'Skema Tarif & Harga Konsultasi',
                            'faq' => 'Modul Pertanyaan Umum (FAQ)',
                        ];
                    @endphp

                    @foreach ($sectionsList as $id => $title)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="p-4 font-bold text-slate-800">{{ $title }}</td>
                            <td class="p-4 font-mono text-slate-500 text-[11px]">{{ $id }}</td>
                            <td class="p-4">
                                @if (isset($sections[$id]) && $sections[$id]->is_published)
                                    <span
                                        class="bg-emerald-100 text-emerald-700 font-black text-[9px] px-2 py-0.5 rounded uppercase border border-emerald-200">Live
                                        / Publish</span>
                                @else
                                    <span
                                        class="bg-slate-100 text-slate-600 font-black text-[9px] px-2 py-0.5 rounded uppercase border border-slate-200">Hidden
                                        / Draft</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-500">
                                @if (isset($sections[$id]) && is_array($sections[$id]->content))
                                    <span class="font-semibold text-dark">{{ count($sections[$id]->content) }}</span>
                                    variabel teks terkonfigurasi
                                @else
                                    <span class="text-red-500">Kosong (Butuh Seeder)</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <button
                                    @click="currentMenu = 'section-manager'; activeSectionEdit = '{{ $id }}'"
                                    class="text-primary hover:text-primary-dark font-black hover:underline transition-colors text-xs">
                                    Kelola
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- 📂 4. TABEL RIWAYAT LOG AUDIT -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 bg-slate-50/50">
            <h3 class="font-black text-sm text-dark uppercase tracking-wide">Log Audit Editor Konten</h3>
            <p class="text-xs text-slate-400 mt-0.5">Riwayat aktivitas akun administrator yang melakukan modifikasi data
                pada komponen CMS.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                    <tr>
                        <th class="p-4">Operator Admin</th>
                        <th class="p-4">Komponen Diubah</th>
                        <th class="p-4">Waktu Eksekusi</th>
                        <th class="p-4">Status Simpan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @if (isset($sections) && $sections->count() > 0)
                        @foreach ($sections->sortByDesc('updated_at') as $sec)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="p-4 flex items-center gap-2">
                                    <div
                                        class="w-6 h-6 rounded-lg bg-purple-100 text-primary font-bold flex items-center justify-center text-[10px]">
                                        ADM
                                    </div>
                                    <!-- FIX: Membaca nama permanen dari database hasil simpan log -->
                                    <span
                                        class="font-bold text-slate-800">{{ $sec->updated_by ?? 'System Seeder' }}</span>
                                </td>
                                <td class="p-4">
                                    Melakukan update parameter data JSON beranda pada modul <span
                                        class="font-mono text-primary font-bold bg-purple-50 px-1.5 py-0.5 rounded text-[11px]">{{ $sec->section_id }}</span>
                                </td>
                                <td class="p-4 text-slate-500 font-medium">
                                    {{ $sec->updated_at ? $sec->updated_at->diffForHumans() : 'Belum pernah diubah' }}
                                </td>
                                <td class="p-4">
                                    <span
                                        class="text-emerald-600 bg-emerald-50 font-bold text-[10px] px-2 py-0.5 rounded border border-emerald-100">Success</span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="p-4 text-center text-slate-400 italic">Belum ada log riwayat
                                perubahan terdeteksi.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- INJEKSI STRUKTUR GRAPH BERBASIS DATA RIIL DARI SQL DATABASE -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let myChart = null;

    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('visitorChart').getContext('2d');

        // Menangkap data array murni passing dari controller laravel
        const finalLabelsMinggu = {!! json_encode($labelsMinggu) !!};
        const finalDataMinggu = {!! json_encode($dataMinggu) !!};

        const finalLabelsBulan = {!! json_encode($labelsBulan) !!};
        const finalDataBulan = {!! json_encode($dataBulan) !!};

        const finalLabelsTahun = {!! json_encode($labelsTahun) !!};
        const finalDataTahun = {!! json_encode($dataTahun) !!};

        // Kunci dataset ke objek global (jika data kosong di database, diisi 0 agar chart tidak pecah)
        window.chartDatasets = {
            minggu: {
                labels: finalLabelsMinggu.length > 0 ? finalLabelsMinggu : ['Belum Ada Kunjungan'],
                data: finalDataMinggu.length > 0 ? finalDataMinggu : [0],
                labelName: 'Kunjungan Harian Minggu Ini'
            },
            bulan: {
                labels: finalLabelsBulan.length > 0 ? finalLabelsBulan : ['Bulan Ini'],
                data: finalDataBulan.length > 0 ? finalDataBulan : [0],
                labelName: 'Kunjungan Akumulasi Mingguan'
            },
            tahun: {
                labels: finalLabelsTahun.length > 0 ? finalLabelsTahun : ['Tahun Ini'],
                data: finalDataTahun.length > 0 ? finalDataTahun : [0],
                labelName: 'Kunjungan Akumulasi Bulanan'
            }
        };

        // Render Grafik Batang Awal (Default: Minggu)
        myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: window.chartDatasets.minggu.labels,
                datasets: [{
                    label: window.chartDatasets.minggu.labelName,
                    data: window.chartDatasets.minggu.data,
                    backgroundColor: '#A855F7',
                    hoverBackgroundColor: '#7E22CE',
                    borderRadius: 6,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 11,
                                weight: 'bold'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        grid: {
                            borderDash: [4, 4],
                            color: '#E2E8F0'
                        },
                        ticks: {
                            font: {
                                size: 10
                            },
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    });

    function updateChart(filterType) {
        if (!myChart || !window.chartDatasets[filterType]) return;

        const targetDataset = window.chartDatasets[filterType];

        myChart.data.labels = targetDataset.labels;
        myChart.data.datasets[0].data = targetDataset.data;
        myChart.data.datasets[0].label = targetDataset.labelName;

        myChart.update();
    }
</script>
