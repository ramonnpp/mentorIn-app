<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingSection;

class LandingSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'section_id' => 'hero',
                'section_title' => 'Hero Section',
                'content' => [
                    'badge' => 'Marketplace tutor akademik antar mahasiswa',
                    'headline' => 'Belajar lebih cepat bersama mentor yang memahami ritme kampusmu.',
                    'subheadline' => 'MentorIn mempertemukan mahasiswa yang membutuhkan bimbingan akademik dengan rekan mahasiswa berprestasi yang menguasai mata kuliah tertentu. Sesi belajar dapat dilakukan melalui video call, dengan pembayaran fleksibel per menit atau per sesi.'
                ]
            ],
            [
                'section_id' => 'mockup',
                'section_title' => 'Mockup Contoh Mentor',
                'content' => [
                    'title' => 'TEMUKAN REKAN BELAJAR TERBAIKMU',
                    'subtitle' => 'pilih mentor berdasarkan program studi dan keahlian terverifikasi.',

                    // Detail Mentor 1 (Atas)
                    'm1_nama' => 'Ezra Muhammad Arafa',
                    'm1_matkul' => 'Informatika',
                    'm1_sub' => 'Terverifikasi Kampus',
                    'm1_rating' => '5.0',
                    'm1_tag1' => 'Top Mentor',
                    'm1_tag2' => 'Respons cepat',

                    // Detail Mentor 2 (Bawah)
                    'm2_nama' => 'Rizky Fajar',
                    'm2_matkul' => 'Informatika',
                    'm2_sub' => 'Fuzzy Time Series Expert',
                    'm2_rating' => '4.8',
                    'm2_tag1' => 'Deep Learning',
                    'm2_tag2' => 'Machine Learning',
                ]
            ],
            [
                'section_id' => 'masalah',
                'section_title' => 'Masalah Section',
                'content' => [
                    'title' => 'Masalah akademik mahasiswa sering muncul di saat yang tidak terduga.'
                ]
            ],
            [
                'section_id' => 'kategori',
                'section_title' => 'Kategori Belajar',
                'content' => [
                    'kategori_1' => 'Web Development',
                    'kategori_2' => 'Data Science',
                    'kategori_3' => 'Cybersecurity',
                    'kategori_4' => 'Matematika Teknis'
                ]
            ],
            [
                'section_id' => 'fitur',
                'section_title' => 'Fitur Utama',
                'content' => [
                    'fitur_1' => 'Sesi bimbingan tatap muka virtual langsung dilakukan di dalam platform dengan praktis.',
                    'fitur_2' => 'Bisa memilih pembayaran hitungan per menit atau per sesi bimbingan tatap muka secara transparan.',
                    'fitur_3' => 'Sistem pencapaian rating berkala memastikan kredibilitas rekam jejak pengajaran mentor.'
                ]
            ],
            [
                'section_id' => 'cara_kerja',
                'section_title' => 'Cara Kerja',
                'content' => [
                    'langkah_1' => 'Pilih kategori mata kuliah atau keterampilan khusus yang sedang Anda cari.',
                    'langkah_2' => 'Bandingkan portofolio performa mentor mahasiswa terbaik pilihan Anda.',
                    'langkah_3' => 'Langsung terhubung lewat video call interaktif bersama mentormu.'
                ]
            ],
            [
                'section_id' => 'harga',
                'section_title' => 'Pricing Section',
                'content' => [
                    'tarif_menit' => 'Mulai Rp1.000/menit',
                    'tarif_sesi' => 'Mulai Rp35.000/sesi'
                ]
            ],
            [
                'section_id' => 'faq',
                'section_title' => 'Frequently Asked Questions (FAQ)',
                'content' => [
                    'tanya_1' => 'Bagaimana penjaminan mutu kecakapan pengajar?',
                    'jawab_1' => 'Setiap mentor wajib melewati penyelarasan verifikasi nilai transkrip resmi (minimal A) untuk mata kuliah terkait.',
                    'tanya_2' => 'Apakah proses alur transaksi pembayaran aman?',
                    'jawab_2' => 'Sangat aman. Dana ditahan oleh sistem escrow bersama platform dan baru dilepas ke dompet mentor setelah konfirmasi kelas selesai dari sisi siswa.'
                ]
            ]
        ];

        foreach ($sections as $sec) {
            LandingSection::updateOrCreate(
                ['section_id' => $sec['section_id']],
                [
                    'section_title' => $sec['section_title'],
                    'is_published' => true,
                    'content' => $sec['content']
                ]
            );
        }
    }
}
