<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $newsCategories = [
            'Partnership'  => ['slug' => 'news-partnership',  'description' => 'Berita kolaborasi strategis dan kemitraan Diggity.'],
            'Products'     => ['slug' => 'news-products',     'description' => 'Pembaruan rilis produk SaaS dan platform digital Diggity.'],
            'Academy'      => ['slug' => 'news-academy',      'description' => 'Informasi bootcamp, pelatihan, dan program Diggity Academy.'],
            'Achievement'  => ['slug' => 'news-achievement',  'description' => 'Pencapaian, penghargaan, dan sertifikasi perusahaan.'],
            'Solutions'    => ['slug' => 'news-solutions',    'description' => 'Inovasi layanan solusi IT dan ekspansi kapabilitas enterprise.'],
            'Events'       => ['slug' => 'news-events',       'description' => 'Agenda seminar, tech summit, dan kegiatan resmi Diggity.'],
            'Company'      => ['slug' => 'news-company',      'description' => 'Kabar korporasi, budaya kerja, dan inisiatif CSR Diggity.'],
            'Announcement' => ['slug' => 'news-announcement', 'description' => 'Pengumuman resmi, pemeliharaan sistem, dan pemberitahuan penting.'],
        ];

        $categoryIds = [];

        foreach ($newsCategories as $name => $meta) {
            $category = Category::where('type', 'blog')
                ->where('name', $name)
                ->first();

            if (! $category) {
                $category = Category::updateOrCreate(
                    ['slug' => $meta['slug']],
                    [
                        'name'        => $name,
                        'type'        => 'blog',
                        'description' => $meta['description'],
                    ]
                );
            }

            $categoryIds[$name] = $category->id;
        }

        $articles = [
            [
                'slug'              => 'partnership-global-ai-leader',
                'category'          => 'Partnership',
                'title'             => 'Diggity Gandeng Mitra AI Global untuk Akselerasi Transformasi Industri',
                'excerpt'           => 'Diggity memperluas ekosistem kolaborasi strategis dengan penyedia platform kecerdasan buatan global guna menghadirkan solusi otomatisasi tingkat lanjut bagi klien korporasi di Indonesia.',
                'author'            => 'Diggity Editorial Team',
                'published_date'    => '2026-09-28 09:00:00',
                'image'             => 'https://images.unsplash.com/photo-1556761175-4b46a572b786?q=80&w=1200&auto=format&fit=crop',
                'is_featured'       => true,
                'featured_priority' => 1,
                'tags'              => ['Partnership', 'AI Innovation', 'Enterprise'],
                'content'           => '<p>Diggity secara resmi menandatangani nota kesepahaman (MoU) kemitraan strategis dengan penyedia infrastruktur kecerdasan buatan terkemuka skala global. Kerja sama ini bertujuan mempercepat adopsi teknologi otomatisasi cerdas bagi pelaku bisnis di kawasan Asia Tenggara, khususnya Indonesia.</p>'
                    . '<h2>Latar Belakang &amp; Urgensi Kemitraan</h2>'
                    . '<p>Tingginya permintaan pasar enterprise terhadap solusi <em>enterprise search</em>, ekstraksi data cerdas, dan interaksi pelanggan berbasis AI mendorong Diggity untuk memperkuat kapabilitas rekayasa teknologinya.</p>'
                    . '<ul>'
                    . '<li>Kebutuhan integrasi model bahasa besar (LLM) yang aman dan tersertifikasi ISO.</li>'
                    . '<li>Penyederhanaan alur kerja operasional dari hitungan hari menjadi hitungan menit.</li>'
                    . '<li>Penyediaan infrastruktur cloud komputasi berlatensi rendah untuk klien domestik.</li>'
                    . '</ul>'
                    . '<h2>Program Bersama &amp; Dampak Bisnis</h2>'
                    . '<p>Melalui kolaborasi ini, Diggity menggabungkan modul Business Software miliknya dengan mesin analitik AI pihak mitra. Klien Diggity akan mendapatkan akses awal (<em>early access</em>) ke fitur otomasi prediktif dan laporan analitik mendalam.</p>'
                    . '<blockquote><p>&ldquo;Kemitraan ini menegaskan posisi Diggity bukan sekadar software house konvensional, melainkan katalis transformasi digital yang memampukan bisnis beroperasi lebih cepat dan presisi.&rdquo;</p><cite>— M. Iqbal Hadiwibowo, Managing Director Diggity</cite></blockquote>',
            ],
            [
                'slug'              => 'peluncuran-diggity-hris-2',
                'category'          => 'Products',
                'title'             => 'Peluncuran Diggity HRIS 2.0 dengan Dukungan Otomasi AI Terpadu',
                'excerpt'           => 'Generasi terbaru platform Diggity HRIS resmi diluncurkan dengan penambahan fitur AI smart attendance, payroll otomatis, dan analitik produktivitas karyawan.',
                'author'            => 'Product Engineering',
                'published_date'    => '2026-09-25 10:00:00',
                'image'             => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=1200&auto=format&fit=crop',
                'is_featured'       => false,
                'featured_priority' => null,
                'tags'              => ['Products', 'SaaS', 'HR Tech'],
                'content'           => '<p>Setelah melalui serangkaian pengujian beta bersama 15 perusahaan percontohan, tim riset dan pengembangan software Diggity resmi meluncurkan <strong>Diggity HRIS versi 2.0</strong>. Pembaruan ini menitikberatkan pada efisiensi departemen Human Capital dan penghitungan payroll tanpa friksi.</p>'
                    . '<h2>Inovasi Fitur Generasi 2.0</h2>'
                    . '<p>Diggity HRIS 2.0 menyematkan algoritma pendeteksi anomali absensi otomatis yang mencegah <em>fraud</em> lokasi dan waktu kehadiran, terintegrasi langsung dengan modul PPh 21 dan BPJS Ketenagakerjaan.</p>'
                    . '<ul>'
                    . '<li>Kalkulasi payroll sekali klik dengan slip gaji terenkripsi otomatis dikirim ke email karyawan.</li>'
                    . '<li>Dashboard interaktif untuk memonitor beban kerja dan retensi talenta secara real-time.</li>'
                    . '<li>Self-service portal berbasis Progressive Web App (PWA) yang ringan diakses lewat smartphone.</li>'
                    . '</ul>',
            ],
            [
                'slug'              => 'academy-batch-baru-bootcamp',
                'category'          => 'Academy',
                'title'             => 'Diggity Academy Buka Pendaftaran Batch Baru Full-Stack & AI Bootcamp',
                'excerpt'           => 'Kurikulum intensif 16 minggu dirancang bersama para Tech Lead praktisi industri untuk mempersiapkan talenta digital Indonesia siap kerja.',
                'author'            => 'Diggity Academy',
                'published_date'    => '2026-09-20 09:00:00',
                'image'             => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1200&auto=format&fit=crop',
                'is_featured'       => false,
                'featured_priority' => null,
                'tags'              => ['Academy', 'Bootcamp', 'Talent'],
                'content'           => '<p>Diggity Academy resmi membuka gelombang registrasi untuk program Bootcamp Unggulan periode Q4 2026. Program ini dirancang khusus bagi mahasiswa tingkat akhir, <em>fresh graduate</em>, maupun profesional yang ingin beralih karier ke dunia rekayasa perangkat lunak modern.</p>'
                    . '<h2>Kurikulum Berbasis Kasus Industri Nyata</h2>'
                    . '<p>Peserta tidak hanya mempelajari dasar sintaks, tetapi langsung mempraktikkan arsitektur modern seperti Next.js, Laravel API, PostgreSQL, containerization Docker, hingga integrasi model kecerdasan buatan.</p>'
                    . '<ul>'
                    . '<li>Pengerjaan proyek riil portofolio siap presentasi kepada calon employer.</li>'
                    . '<li>Sesi bedah portofolio dan simulasi interview teknis oleh Lead Developer.</li>'
                    . '<li>Akses gratis ke repository komponen internal dan komunitas eksklusif Diggity.</li>'
                    . '</ul>',
            ],
            [
                'slug'              => 'sertifikasi-iso-27001',
                'category'          => 'Achievement',
                'title'             => 'Pencapaian: Diggity Resmi Raih Sertifikasi Keamanan Informasi ISO 27001:2022',
                'excerpt'           => 'Langkah nyata Diggity dalam menjamin standar keamanan data dan kerahasiaan informasi kelas dunia untuk seluruh produk dan layanan klien.',
                'author'            => 'Corporate Governance',
                'published_date'    => '2026-09-15 11:00:00',
                'image'             => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=1200&auto=format&fit=crop',
                'is_featured'       => false,
                'featured_priority' => null,
                'tags'              => ['ISO 27001', 'Security', 'Compliance'],
                'content'           => '<p>Sebagai bukti komitmen terhadap integritas data dan keamanan siber, Diggity berhasil meraih akreditasi sertifikasi <strong>ISO/IEC 27001:2022</strong> untuk Sistem Manajemen Keamanan Informasi (SMKI).</p>'
                    . '<h2>Jaminan Keamanan untuk Klien Enterprise</h2>'
                    . '<p>Audit ketat mencakup kontrol akses aplikasi, enkripsi database, prosedur tanggap insiden siber, serta manajemen kontinuitas bisnis (<em>Business Continuity Plan</em>).</p>'
                    . '<ul>'
                    . '<li>Ruang lingkup mencakup Software Engineering, Cloud SaaS, dan Data Operations.</li>'
                    . '<li>Diaudit oleh lembaga sertifikasi independen terakreditasi internasional.</li>'
                    . '<li>Siklus pengawasan tahunan untuk menjaga standar keamanan berkelanjutan.</li>'
                    . '</ul>',
            ],
            [
                'slug'              => 'ekspansi-layanan-cloud-enterprise',
                'category'          => 'Solutions',
                'title'             => 'Diggity Luncurkan Divisi Solusi Cloud & DevOps Enterprise',
                'excerpt'           => 'Memperluas penawaran solusi IT dengan arsitektur cloud terdistribusi, otomatisasi CI/CD, dan migrasi server skala korporasi.',
                'author'            => 'Solutions Team',
                'published_date'    => '2026-09-10 10:00:00',
                'image'             => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1200&auto=format&fit=crop',
                'is_featured'       => false,
                'featured_priority' => null,
                'tags'              => ['Cloud', 'Solutions', 'DevOps'],
                'content'           => '<p>Menjawab kebutuhan organisasi modern terhadap infrastruktur yang tangguh dan elastis, Diggity secara resmi meluncurkan divisi khusus <strong>Cloud &amp; DevOps Enterprise</strong>.</p>'
                    . '<h2>Layanan Utama Divisi Cloud &amp; DevOps</h2>'
                    . '<p>Divisi baru ini membantu perusahaan memigrasi sistem legacy ke arsitektur cloud-native tanpa downtime, sekaligus mengoptimalkan biaya komputasi bulanan.</p>'
                    . '<ul>'
                    . '<li>Perancangan arsitektur Multi-Cloud dan Kubernetes Auto-Scaling.</li>'
                    . '<li>Implementasi pipeline CI/CD otomatis dan <em>Infrastructure as Code</em> (IaC).</li>'
                    . '<li>Monitoring performa 24/7 dengan alert proaktif dan SLA enterprise.</li>'
                    . '</ul>',
            ],
            [
                'slug'              => 'diggity-tech-summit-2026',
                'category'          => 'Events',
                'title'             => 'Seminar Tahunan Diggity Tech Summit 2026 Segera Digelar di Yogyakarta',
                'excerpt'           => 'Menghadirkan lebih dari 20 praktisi teknologi terkemuka untuk membahas adopsi AI generatif, arsitektur headless CMS, dan strategi growth digital.',
                'author'            => 'Events Committee',
                'published_date'    => '2026-09-05 09:00:00',
                'image'             => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop',
                'is_featured'       => false,
                'featured_priority' => null,
                'tags'              => ['Events', 'Seminar', 'Networking'],
                'content'           => '<p>Diggity Tech Summit 2026 kembali hadir sebagai ajang pertemuan tahunan bagi para pemimpin teknologi, developer, founder startup, dan praktisi bisnis digital di Yogyakarta.</p>'
                    . '<h2>Topik &amp; Agenda Utama</h2>'
                    . '<p>Lebih dari 20 pembicara industri akan berbagi studi kasus nyata seputar transformasi digital, otomatisasi berbasis AI, dan strategi ekspansi produk digital.</p>'
                    . '<ul>'
                    . '<li>Keynote Session: Masa Depan Enterprise AI &amp; Otomasi Operasional.</li>'
                    . '<li>Workshop Teknis: Arsitektur Headless CMS Modern &amp; Skalabilitas API.</li>'
                    . '<li>Networking Lounge bersama partner bisnis dan komunitas alumni Diggity.</li>'
                    . '</ul>',
            ],
            [
                'slug'              => 'program-beasiswa-talenta-digital',
                'category'          => 'Company',
                'title'             => 'Program Beasiswa Talenta Digital Diggity 2026 Dibuka untuk Mahasiswa',
                'excerpt'           => 'Inisiatif CSR Diggity untuk memberikan beasiswa pendidikan teknologi dan mentoring karir gratis bagi 100 mahasiswa berprestasi.',
                'author'            => 'People & Culture',
                'published_date'    => '2026-08-28 10:00:00',
                'image'             => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1200&auto=format&fit=crop',
                'is_featured'       => false,
                'featured_priority' => null,
                'tags'              => ['CSR', 'Scholarship', 'Education'],
                'content'           => '<p>Sebagai bagian dari komitmen tanggung jawab sosial perusahaan (CSR), Diggity membuka <strong>Program Beasiswa Talenta Digital 2026</strong> bagi 100 mahasiswa berprestasi dari seluruh Indonesia.</p>'
                    . '<h2>Manfaat Program Beasiswa</h2>'
                    . '<p>Penerima beasiswa akan mendapatkan akses penuh ke kursus terstruktur Diggity Academy, sesi mentoring intensif, serta kesempatan magang dan penyaluran kerja melalui Diggity Job Connect.</p>'
                    . '<ul>'
                    . '<li>Pembebasan biaya pelatihan teknologi hingga 100%.</li>'
                    . '<li>Mentoring karier langsung bersama Senior Engineer dan Product Manager.</li>'
                    . '<li>Sertifikat kompetensi digital terverifikasi untuk menunjang portofolio karier.</li>'
                    . '</ul>',
            ],
            [
                'slug'              => 'maintenance-infrastruktur-q4',
                'category'          => 'Announcement',
                'title'             => 'Pemberitahuan: Peningkatan Kapasitas Server & Maintenance Terjadwal Q4',
                'excerpt'           => 'Informasi pembaruan infrastruktur cloud data center untuk meningkatkan kecepatan respons API dan reliabilitas uptime hingga 99.99%.',
                'author'            => 'Infrastructure Operations',
                'published_date'    => '2026-08-20 08:00:00',
                'image'             => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=1200&auto=format&fit=crop',
                'is_featured'       => false,
                'featured_priority' => null,
                'tags'              => ['Announcement', 'Maintenance', 'Server'],
                'content'           => '<p>Dalam rangka meningkatkan performa layanan dan reliabilitas infrastruktur cloud, tim Infrastructure Operations Diggity akan melaksanakan pembaruan kapasitas server terjadwal pada periode kuartal keempat.</p>'
                    . '<h2>Detail Peningkatan Layanan</h2>'
                    . '<p>Pembaruan dilakukan secara bertahap dengan mekanisme <em>zero-downtime rolling update</em> sehingga layanan utama klien tetap dapat diakses secara normal.</p>'
                    . '<ul>'
                    . '<li>Peningkatan kapasitas klaster database dan caching layer untuk mempercepat respons API.</li>'
                    . '<li>Pembaruan patch keamanan sistem operasi dan firewall aplikasi web (WAF).</li>'
                    . '<li>Target peningkatan reliabilitas uptime hingga 99.99% untuk seluruh layanan SaaS.</li>'
                    . '</ul>',
            ],
        ];

        foreach ($articles as $item) {
            Blog::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id'       => $categoryIds[$item['category']],
                    'content_type'      => 'news',
                    'title'             => $item['title'],
                    'excerpt'           => $item['excerpt'],
                    'content'           => $item['content'],
                    'author'            => $item['author'],
                    'published_date'    => $item['published_date'],
                    'status'            => 'published',
                    'is_featured'       => $item['is_featured'],
                    'featured_priority' => $item['featured_priority'],
                    'tags'              => $item['tags'],
                    'image'             => $item['image'],
                    'meta_title'        => $item['title'],
                    'meta_description'  => $item['excerpt'],
                ]
            );
        }
    }
}
