<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Link;
use App\Models\User;
use Illuminate\Database\Seeder;

class LinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- User 1: Andi Pratama ---
        $user1 = User::updateOrCreate(
            ['email' => 'andi.pratama@qrcode.test'],
            [
                'name' => 'Andi Pratama',
                'password' => 'password123',
            ]
        );

        // --- User 2: Sari Dewi ---
        $user2 = User::updateOrCreate(
            ['email' => 'sari.dewi@qrcode.test'],
            [
                'name' => 'Sari Dewi',
                'password' => 'password123',
            ]
        );

        $categories = Category::pluck('id', 'slug');

        $linksUser1 = [
            [
                'category_slug' => 'e-commerce',
                'title' => 'Tokopedia — Belanja Online Indonesia',
                'original_url' => 'https://www.tokopedia.com',
                'description' => 'Marketplace terbesar di Indonesia dengan jutaan produk dari berbagai kategori.',
            ],
            [
                'category_slug' => 'e-commerce',
                'title' => 'Shopee Indonesia',
                'original_url' => 'https://shopee.co.id',
                'description' => 'Platform belanja online dengan promo gratis ongkir setiap hari dan flash sale menarik.',
            ],
            [
                'category_slug' => 'e-commerce',
                'title' => 'Blibli — Belanja Elektronik & Fashion',
                'original_url' => 'https://www.blibli.com',
                'description' => 'Toko online terpercaya untuk produk elektronik, fashion, dan kebutuhan rumah tangga.',
            ],
            [
                'category_slug' => 'edukasi',
                'title' => 'Dicoding — Platform Belajar Developer',
                'original_url' => 'https://www.dicoding.com',
                'description' => 'Platform belajar coding bahasa Indonesia terlengkap untuk menjadi developer profesional.',
            ],
            [
                'category_slug' => 'edukasi',
                'title' => 'Dokumentasi Resmi Laravel',
                'original_url' => 'https://laravel.com/docs',
                'description' => 'Panduan resmi framework PHP Laravel — dari instalasi, routing, Eloquent, hingga deployment.',
            ],
            [
                'category_slug' => 'sosial-media',
                'title' => 'LinkedIn — Jaringan Profesional',
                'original_url' => 'https://www.linkedin.com',
                'description' => 'Media sosial profesional untuk membangun koneksi karir, mencari kerja, dan berbagi artikel.',
            ],
            [
                'category_slug' => 'sosial-media',
                'title' => 'YouTube Indonesia',
                'original_url' => 'https://www.youtube.com',
                'description' => 'Platform streaming video terbesar di dunia — tutorial, hiburan, dan konten edukatif.',
            ],
            [
                'category_slug' => 'portofolio',
                'title' => 'GitHub — Repositori Open Source',
                'original_url' => 'https://github.com',
                'description' => 'Platform hosting kode sumber berbasis Git untuk kolaborasi proyek dan portofolio developer.',
            ],
            [
                'category_slug' => 'industrial',
                'title' => 'Pertamina — Energi untuk Negeri',
                'original_url' => 'https://www.pertamina.com',
                'description' => 'Portal resmi PT Pertamina (Persero), perusahaan energi BUMN terbesar di Indonesia.',
            ],
            [
                'category_slug' => 'lainnya',
                'title' => 'Hacker News — Tech & Startup',
                'original_url' => 'https://news.ycombinator.com',
                'description' => 'Forum diskusi teknologi, startup, dan pemrograman yang populer di kalangan developer dunia.',
            ],
        ];

        $linksUser2 = [
            [
                'category_slug' => 'portofolio',
                'title' => 'Behance — Galeri Desain Kreatif',
                'original_url' => 'https://www.behance.net',
                'description' => 'Platform portofolio desainer grafis, UI/UX, ilustrasi, dan karya kreatif digital.',
            ],
            [
                'category_slug' => 'portofolio',
                'title' => 'Dribbble — Komunitas Desainer UI/UX',
                'original_url' => 'https://dribbble.com',
                'description' => 'Komunitas desainer profesional untuk berbagi karya visual, mockup, dan inspirasi desain.',
            ],
            [
                'category_slug' => 'sosial-media',
                'title' => 'Instagram Official',
                'original_url' => 'https://www.instagram.com',
                'description' => 'Media sosial berbasis foto dan video pendek — reels, stories, dan konten kreatif visual.',
            ],
            [
                'category_slug' => 'sosial-media',
                'title' => 'Twitter / X — Microblogging',
                'original_url' => 'https://x.com',
                'description' => 'Platform microblogging untuk berbagi opini, berita terkini, dan tren teknologi global.',
            ],
            [
                'category_slug' => 'edukasi',
                'title' => 'freeCodeCamp — Belajar Coding Gratis',
                'original_url' => 'https://www.freecodecamp.org',
                'description' => 'Kurikulum coding gratis berbasis proyek nyata mencakup HTML, CSS, JavaScript, Python, dan SQL.',
            ],
            [
                'category_slug' => 'edukasi',
                'title' => 'MDN Web Docs — Referensi Web',
                'original_url' => 'https://developer.mozilla.org',
                'description' => 'Dokumentasi lengkap standar web oleh Mozilla — HTML, CSS, JavaScript API, dan aksesibilitas.',
            ],
            [
                'category_slug' => 'industrial',
                'title' => 'Astra International — Grup Otomotif',
                'original_url' => 'https://www.astra.co.id',
                'description' => 'Portal resmi Astra International, konglomerat otomotif, keuangan, dan agribisnis terbesar di Indonesia.',
            ],
            [
                'category_slug' => 'industrial',
                'title' => 'Kementerian Perindustrian RI',
                'original_url' => 'https://www.kemenperin.go.id',
                'description' => 'Portal informasi resmi sektor industri nasional, regulasi, dan program hilirisasi industri 4.0.',
            ],
            [
                'category_slug' => 'e-commerce',
                'title' => 'Bukalapak — Marketplace UMKM',
                'original_url' => 'https://www.bukalapak.com',
                'description' => 'Marketplace online yang fokus memberdayakan UMKM dan warung tradisional di seluruh Indonesia.',
            ],
            [
                'category_slug' => 'lainnya',
                'title' => 'Product Hunt — Produk Digital Terbaru',
                'original_url' => 'https://www.producthunt.com',
                'description' => 'Komunitas untuk menemukan dan mendiskusikan aplikasi, tools, dan produk digital terbaru dari seluruh dunia.',
            ],
        ];

        foreach ([[$user1, $linksUser1], [$user2, $linksUser2]] as [$user, $linksList]) {
            foreach ($linksList as $item) {
                $categoryId = $categories[$item['category_slug']] ?? $categories->first();

                if (! $categoryId) {
                    continue;
                }

                $host   = parse_url($item['original_url'], PHP_URL_HOST) ?? '';
                $domain = strtolower((string) preg_replace('/^www\./i', '', $host));

                Link::updateOrCreate(
                    [
                        'user_id'      => $user->id,
                        'original_url' => $item['original_url'],
                    ],
                    [
                        'category_id' => $categoryId,
                        'title'       => $item['title'],
                        'domain'      => $domain,
                        'description' => $item['description'],
                    ]
                );
            }
        }
    }
}
