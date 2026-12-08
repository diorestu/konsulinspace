<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\HeroSlide;
use App\Models\Inquiry;
use App\Models\Room;
use App\Models\RoomMedia;
use App\Models\User;
use App\Models\VirtualOfficePackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@konsulinspace.com'],
            [
                'name' => 'Administrator KonsulinSpace',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '0812-9876-5432',
            ]
        );

        // 2. Create Sample Rooms
        $roomsData = [
            [
                'name' => 'Flexi Hot Desk - Open Space',
                'category' => 'coworking',
                'capacity' => '1 Orang / Seat',
                'area_sqm' => '120 m² (Shared Area)',
                'price_hourly' => 50000,
                'price_daily' => 150000,
                'price_monthly' => 1750000,
                'location_floor' => 'Lantai 2 - Main Lounge',
                'short_description' => 'Akses fleksibel ke area open co-working dengan fasilitas lengkap, koneksi super cepat, dan free coffee.',
                'description' => 'Flexi Hot Desk di KonsulinSpace dirancang khusus bagi freelancer, digital nomad, dan profesional modern yang membutuhkan tempat kerja produktif dan fleksibel. Pilih meja mana saja di open space, nikmati koneksi WiFi gigabit, akses pantry, dan suasana kolaboratif yang inspiratif.',
                'amenities' => [
                    'WiFi High-Speed 300 Mbps',
                    'Free Flow Artisanal Coffee & Tea',
                    'Ergonomic Mesh Chair & Power Outlet',
                    'Akses Ruang Komunal & Lounge',
                    'Layanan Cetak / Print 20 lbr/hari',
                    'Biometric 24/7 Access (Bulanan)',
                ],
                'is_featured' => true,
                'status' => 'available',
                'order_position' => 1,
                'media' => [
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'coworking-hotdesk-1.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 450000,
                        'is_primary' => true,
                    ],
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1527192491265-7e15c55b1ed2?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'coworking-hotdesk-2.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 420000,
                        'is_primary' => false,
                    ],
                ],
            ],
            [
                'name' => 'Dedicated Desk - Creative Hive',
                'category' => 'coworking',
                'capacity' => '1 Orang (Meja Tetap Pribadi)',
                'area_sqm' => 'Area Semi-Private',
                'price_hourly' => null,
                'price_daily' => 200000,
                'price_monthly' => 2200000,
                'location_floor' => 'Lantai 2 - East Wing',
                'short_description' => 'Meja kerja tetap milik Anda sendiri dengan loker pribadi, monitor stand, dan privasi optimal.',
                'description' => 'Dedicated Desk memberikan kepastian meja tetap setiap hari tanpa perlu berebut tempat. Dilengkapi loker pribadi dengan kunci gembok digital, colokan eksklusif, ergonomic chair tier premium, dan kuota gratis ruang rapat 5 jam setiap bulan.',
                'amenities' => [
                    'Personal Dedicated Desk & Lockable Cabinet',
                    'Ergonomic Herman Miller Style Chair',
                    'WiFi Dedicated LAN Port & 300 Mbps',
                    'Free Flow Coffee, Tea & Mineral Water',
                    'Free Kuota Meeting Room 5 Jam/Bulan',
                    'Mail & Package Handling Support',
                ],
                'is_featured' => true,
                'status' => 'available',
                'order_position' => 2,
                'media' => [
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1517502884422-41eaead166d4?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'dedicated-desk-1.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 480000,
                        'is_primary' => true,
                    ],
                ],
            ],
            [
                'name' => 'Executive Boardroom Alpha',
                'category' => 'meeting_room',
                'capacity' => '14 - 18 Orang',
                'area_sqm' => '42 m²',
                'price_hourly' => 350000,
                'price_daily' => 2500000,
                'price_monthly' => null,
                'location_floor' => 'Lantai 3 - Conference Hub',
                'short_description' => 'Ruang rapat mewah kedap suara dengan Smart TV 75 inch, video conference 4K, dan audio conference Polycom.',
                'description' => 'Ruang rapat prestisius dengan nuansa modern kontemporer yang cocok untuk pertemuan eksekutif, rapat pemegang saham, pitching investor, dan presentasi strategis. Dikelilingi dinding acoustic soundproof dengan pencahayaan ambient yang dapat disesuaikan.',
                'amenities' => [
                    '4K UHD Smart TV 75" with Wireless Casting',
                    'Logitech Rally Plus 4K Video Conference Bar',
                    'Glass Magnetic Whiteboard & Markers',
                    'Acoustic Soundproofing Wall (38 dB)',
                    'HDMI / Type-C Multi-dock Hub',
                    'Butler Service & Welcome Drink Presentation',
                ],
                'is_featured' => true,
                'status' => 'available',
                'order_position' => 3,
                'media' => [
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'boardroom-alpha-1.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 520000,
                        'is_primary' => true,
                    ],
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'boardroom-alpha-2.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 490000,
                        'is_primary' => false,
                    ],
                ],
            ],
            [
                'name' => 'Focus Meeting Pod Emerald',
                'category' => 'meeting_room',
                'capacity' => '4 - 6 Orang',
                'area_sqm' => '18 m²',
                'price_hourly' => 150000,
                'price_daily' => 1000000,
                'price_monthly' => null,
                'location_floor' => 'Lantai 2 - West Wing',
                'short_description' => 'Ruang diskusi intimate dan agile untuk sesi sprint, one-on-one, atau interview klien penting.',
                'description' => 'Ideal untuk tim kecil yang membutuhkan ruang fokus tanpa distraksi. Dilengkapi display 55 inch untuk presentasi cepat, whiteboard magnetic, dan pendingin ruangan independen.',
                'amenities' => [
                    '55" Ultra HD Presentation Screen',
                    'Jabra Speak Wireless Audio System',
                    'Magnetic Whiteboard & Note Pads',
                    'High-speed WiFi Dedicated SSID',
                    'Air Purifier HEPA Filter inside Room',
                ],
                'is_featured' => false,
                'status' => 'available',
                'order_position' => 4,
                'media' => [
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'meeting-pod-1.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 410000,
                        'is_primary' => true,
                    ],
                ],
            ],
            [
                'name' => 'Private Office Suite - Platinum Suite 302',
                'category' => 'private_office',
                'capacity' => '6 - 8 Orang',
                'area_sqm' => '28 m²',
                'price_hourly' => null,
                'price_daily' => null,
                'price_monthly' => 12500000,
                'location_floor' => 'Lantai 3 - Private Suites Corner',
                'short_description' => 'Kantor privat siap pakai lengkap dengan perabot mewah, akses smart lock mandiri, dan view kota.',
                'description' => 'Private Office Suite menghadirkan kebebasan penuh kantor korporat tanpa kerumitan sewa jangka panjang tradisional. Ruangan sudah full furnished dengan meja manajer dan staff, koneksi internet khusus berkecepatan tinggi, serta akses 24/7 dengan smart lock NFC.',
                'amenities' => [
                    'Fully Furnished (Meja, Kursi Ergonomis, Filing Cabinet)',
                    'Smart Digital Lock Access with RFID Keycard',
                    'Dedicated High-speed Internet & Static IP (Opsional)',
                    'Gratis 10 Jam Kuota Meeting Room / Bulan',
                    'Layanan Resepsionis & Surat-Menyurat Profesional',
                    'Cleaning Service Harian & Pemeliharaan AC Rutin',
                    'Akses Bebas Semua Fasilitas Lounge & Pantry',
                ],
                'is_featured' => true,
                'status' => 'available',
                'order_position' => 5,
                'media' => [
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'private-suite-1.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 510000,
                        'is_primary' => true,
                    ],
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'private-suite-2.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 480000,
                        'is_primary' => false,
                    ],
                ],
            ],
            [
                'name' => 'Virtual Office - Prestige Corporate Plan',
                'category' => 'virtual_office',
                'capacity' => 'Legalitas & Domisili Resmi Perusahaan',
                'area_sqm' => 'Layanan Virtual',
                'price_hourly' => null,
                'price_daily' => null,
                'price_monthly' => 650000,
                'location_floor' => 'Greenwich Business Park, Blok B1',
                'short_description' => 'Alamat bisnis untuk PKP, izin domisili resmi, penerimaan surat, dan kuota ruang rapat.',
                'description' => 'Solusi legalitas terbaik untuk startup, konsultan, dan PT/CV yang membutuhkan alamat zonasi perkantoran komersial resmi di Greenwich Business Park, BSD City, Tangerang. Termasuk nomor telepon khusus dengan sambungan profesional, notifikasi surat instan via WhatsApp Admin K-Space, dan fasilitas ruang rapat.',
                'amenities' => [
                    'Alamat Bisnis Prestisius di Gedung Grade-A Komersial',
                    'Dedicated Local Telephone Number & Call Forwarding',
                    'Meeting Room Facility 4 hours/month',
                    'PT. Address & Mail',
                    'Resepsionis Profesional Menyambut Tamu Perusahaan',
                    'Diskon Khusus Sewa Coworking & Event Space',
                ],
                'is_featured' => true,
                'status' => 'available',
                'order_position' => 6,
                'media' => [
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'virtual-office-1.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 460000,
                        'is_primary' => true,
                    ],
                ],
            ],
            [
                'name' => 'Grand Auditorium & Event Hall',
                'category' => 'event_space',
                'capacity' => '60 - 100 Orang',
                'area_sqm' => '150 m²',
                'price_hourly' => 1250000,
                'price_daily' => 8000000,
                'price_monthly' => null,
                'location_floor' => 'Lantai 3 - Event & Workshop Hall',
                'short_description' => 'Ruang serbaguna modular untuk seminar, workshop teknologi, konferensi pers, dan networking night.',
                'description' => 'Event hall dengan layout fleksibel (theater, classroom, banquet, or U-shape). Dilengkapi sound system profesional line-array, wireless mics, dual laser projector, lighting panggung, dan area registrasi tamu yang luas.',
                'amenities' => [
                    'Dual Laser Projector 6500 Lumens + Motorized Screen',
                    'Professional Sound System & 4 Wireless Handheld Mics',
                    'Stage Podium & Modular Stage Platform',
                    'High-speed WiFi Multi-AP up to 150 Devices concurrent',
                    'Live Streaming Setup & Fiber Connection Ready',
                    'Dedicated Event Coordinator & Sound Engineer on Duty',
                ],
                'is_featured' => true,
                'status' => 'available',
                'order_position' => 7,
                'media' => [
                    [
                        'file_path' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',
                        'file_name' => 'event-hall-1.jpg',
                        'file_type' => 'image',
                        'mime_type' => 'image/jpeg',
                        'file_size' => 550000,
                        'is_primary' => true,
                    ],
                ],
            ],
        ];

        foreach ($roomsData as $data) {
            $mediaList = $data['media'] ?? [];
            unset($data['media']);

            $data['slug'] = Str::slug($data['name']);
            $room = Room::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Re-seed media
            $room->media()->delete();
            foreach ($mediaList as $index => $media) {
                $room->media()->create([
                    'file_path' => $media['file_path'],
                    'file_name' => $media['file_name'],
                    'file_type' => $media['file_type'],
                    'mime_type' => $media['mime_type'],
                    'file_size' => $media['file_size'],
                    'is_primary' => $media['is_primary'] ?? ($index === 0),
                    'order_position' => $index,
                ]);
            }
        }

        // 3. Create Sample Inquiries
        $firstRoom = Room::where('category', 'coworking')->first();
        $meetingRoom = Room::where('category', 'meeting_room')->first();
        $virtualOffice = Room::where('category', 'virtual_office')->first();

        $sampleInquiries = [
            [
                'room_id' => $firstRoom?->id,
                'service_type' => 'coworking',
                'name' => 'Rian Pratama',
                'email' => 'rian.pratama@techinnovasi.id',
                'phone' => '0813-1122-3344',
                'company_name' => 'PT Tech Inovasi Nusantara',
                'start_date' => now()->addDays(2)->format('Y-m-d'),
                'duration' => '3 Bulan',
                'notes' => 'Halo tim KonsulinSpace, kami membutuhkan 4 dedicated desk untuk tim developer kami mulai awal bulan depan.',
                'status' => 'new',
            ],
            [
                'room_id' => $meetingRoom?->id,
                'service_type' => 'meeting_room',
                'name' => 'Dian Sastrawan',
                'email' => 'dian@kreasiaruna.com',
                'phone' => '0812-5566-7788',
                'company_name' => 'Aruna Creative Agency',
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'duration' => '1 Hari Penuh (8 Jam)',
                'notes' => 'Ingin sewa Boardroom Alpha untuk presentasi pitch deck investor. Butuh catering kopi dan snack.',
                'status' => 'contacted',
            ],
            [
                'room_id' => $virtualOffice?->id,
                'service_type' => 'virtual_office',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@nusantaracipta.co.id',
                'phone' => '0818-7788-9900',
                'company_name' => 'PT Nusantara Cipta Makmur',
                'start_date' => now()->addDays(7)->format('Y-m-d'),
                'duration' => '1 Tahun',
                'notes' => 'Mau konsultasi paket Virtual Office untuk pendirian PT baru sekaligus pengurusan PKP.',
                'status' => 'dealing',
            ],
        ];

        foreach ($sampleInquiries as $inq) {
            Inquiry::create($inq);
        }

        // 4. Create Virtual Office Packages
        VirtualOfficePackage::query()->delete();
        foreach (self::defaultVirtualOfficePackagesData() as $pkgData) {
            VirtualOfficePackage::create($pkgData);
        }

        // 5. Create Default Hero Carousel Slides
        $heroSlidesData = [
            [
                'title' => 'Ruang Kerja & Virtual Office di BSD, Tangerang',
                'badge_text' => 'Greenwich Business Park, BSD City',
                'subtitle' => 'Co-working space fleksibel, private office siap pakai, dan legalitas domisili resmi untuk perizinan usaha Anda di kawasan bisnis terdepan.',
                'image_path' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=2100&q=80',
                'cta_primary_text' => 'Lihat Ruangan',
                'cta_primary_link' => '#ruangan',
                'cta_secondary_text' => 'Reservasi Sekarang',
                'cta_secondary_link' => '/kontak',
                'slide_type' => 'with_text',
                'order_position' => 1,
                'status' => 'active',
            ],
            [
                'title' => 'Alamat Domisili Resmi PT & CV di BSD Tangerang',
                'badge_text' => 'Legalitas Usaha & PKP',
                'subtitle' => 'Zonasi komersial perkantoran resmi untuk pengukuhan PKP, surat domisili gedung, penanganan surat masuk kilat, dan resepsionis representatif.',
                'image_path' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2100&q=80',
                'cta_primary_text' => 'Paket Virtual Office',
                'cta_primary_link' => '#virtual-office',
                'cta_secondary_text' => 'Tanya Admin K-Space',
                'cta_secondary_link' => 'https://wa.me/6285183440300?text=Halo%20Admin%20K-Space,%20saya%20tertarik%20dengan%20paket%20virtual%20office.',
                'slide_type' => 'with_text',
                'order_position' => 2,
                'status' => 'active',
            ],
            [
                'title' => 'Meeting Room Profesional & Video Conference',
                'badge_text' => 'Audio Visual 4K & Kedap Suara',
                'subtitle' => 'Ruang rapat 4 hingga 20 orang dilengkapi monitor presentasi 4K, mikrofon konferensi jernih, whiteboard, dan free flow minuman.',
                'image_path' => 'https://images.unsplash.com/photo-1497215842964-222b430dc094?auto=format&fit=crop&w=2100&q=80',
                'cta_primary_text' => 'Sewa Ruang Rapat',
                'cta_primary_link' => '/rooms?category=meeting_room',
                'cta_secondary_text' => 'Hubungi Kami',
                'cta_secondary_link' => '/kontak',
                'slide_type' => 'with_text',
                'order_position' => 3,
                'status' => 'active',
            ],
            [
                'title' => 'Private Office Siap Huni Tim 2 - 20 Orang',
                'badge_text' => 'Akses Kunci Mandiri 24/7',
                'subtitle' => 'Ruangan kantor privat fully-furnished dengan meja ergonomis, akses kartu RFID mandiri, kuota print gratis, dan free-flow kopi harian.',
                'image_path' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=2100&q=80',
                'cta_primary_text' => 'Pilihan Unit Kantor',
                'cta_primary_link' => '/rooms?category=private_office',
                'cta_secondary_text' => 'Jadwal Survei Gedung',
                'cta_secondary_link' => '/kontak',
                'slide_type' => 'with_text',
                'order_position' => 4,
                'status' => 'active',
            ],
        ];

        foreach ($heroSlidesData as $slide) {
            HeroSlide::firstOrCreate(
                ['title' => $slide['title']],
                $slide
            );
        }

        // 6. Create Default Blog Articles
        foreach (self::defaultArticlesData() as $articleData) {
            Article::firstOrCreate(
                ['slug' => $articleData['slug']],
                $articleData
            );
        }
    }

    /**
     * Default Virtual Office packages (VO tiers + Paket Pendirian).
     */
    public static function defaultVirtualOfficePackagesData(): array
    {
        return [
            [
                'name' => 'Virtual Office',
                'slug' => 'virtual-office',
                'tagline' => 'Alamat domisili komersial resmi untuk legalitas perusahaan & pendirian PT/CV Anda di BSD City.',
                'price_monthly' => 2600000,
                'price_yearly' => 2600000,
                'price_note' => 'exclude PPn',
                'billing_period' => 'tahun',
                'features' => [
                    'Meeting Room Facility 4 hours/month',
                    'PT. Address & Mail',
                    'Layanan Resepsionis & Penerimaan Tamu Profesional',
                    'Zonasi Perkantoran Komersial untuk Pengurusan PKP',
                ],
                'is_popular' => false,
                'status' => 'active',
                'order_position' => 1,
                'cta_text' => 'Pilih Paket Virtual Office',
            ],
            [
                'name' => 'VO Gold',
                'slug' => 'vo-gold',
                'tagline' => 'Paket Virtual Office bernilai terbaik sudah termasuk PPN dengan kuota meeting room lebih luas.',
                'price_monthly' => 4500000,
                'price_yearly' => 4500000,
                'price_note' => 'inc PPN',
                'billing_period' => 'tahun',
                'features' => [
                    'Meeting Room Facility 8 hours/month',
                    'PT. Address & Mail',
                    'Layanan Resepsionis & Penerimaan Tamu Profesional',
                    'Zonasi Perkantoran Komersial untuk Pengurusan PKP',
                    'Dedicated Telephone & Call Handling',
                    'Prioritas Reservasi Ruang Rapat',
                ],
                'is_popular' => true,
                'status' => 'active',
                'order_position' => 2,
                'cta_text' => 'Pilih VO Gold',
            ],
            [
                'name' => 'VO Platinum',
                'slug' => 'vo-platinum',
                'tagline' => 'Paket Virtual Office premium all-in termasuk PPN, kuota meeting 12 jam, dan signage perusahaan.',
                'price_monthly' => 5000000,
                'price_yearly' => 5000000,
                'price_note' => 'inc PPN',
                'billing_period' => 'tahun',
                'features' => [
                    'Meeting Room Facility 12 hours/month',
                    'PT. Address & Mail',
                    'Layanan Resepsionis & Penerimaan Tamu Profesional',
                    'Zonasi Perkantoran Komersial untuk Pengurusan PKP',
                    'Dedicated Telephone Number & Call Forwarding',
                    'Signage Nama Perusahaan di Area Lobby',
                    'Free Flow Kopi & Teh Saat Berkunjung',
                ],
                'is_popular' => false,
                'status' => 'active',
                'order_position' => 3,
                'cta_text' => 'Pilih VO Platinum',
            ],
            [
                'name' => 'Penerbitan CV + VO',
                'slug' => 'penerbitan-cv-vo',
                'tagline' => 'Paket pendirian legalitas CV resmi Kemenkumham & alamat domisili Virtual Office 1 tahun di BSD.',
                'price_monthly' => 4900000,
                'price_yearly' => 4900000,
                'price_note' => 'exclude PPn',
                'billing_period' => 'tahun',
                'features' => [
                    'Akta Notaris & SK Kemenkumham Pendirian CV',
                    'NIB (Nomor Induk Berusaha) & OSS RBA',
                    'NPWP Badan Usaha & SKT Pajak',
                    'Virtual Office 1 Tahun di BSD City',
                    'Meeting Room Facility 4 hours/month',
                    'PT. Address & Mail',
                    'Layanan Resepsionis & Tamu Profesional',
                    'Zonasi Perkantoran Komersial untuk Pengurusan PKP',
                ],
                'is_popular' => false,
                'status' => 'active',
                'order_position' => 4,
                'cta_text' => 'Pilih Paket CV + VO',
            ],
            [
                'name' => 'Penerbitan PT + VO',
                'slug' => 'penerbitan-pt-vo',
                'tagline' => 'Solusi terlengkap pendirian PT resmi Kemenkumham & alamat domisili Virtual Office 1 tahun di BSD.',
                'price_monthly' => 6900000,
                'price_yearly' => 6900000,
                'price_note' => 'exclude PPn',
                'billing_period' => 'tahun',
                'features' => [
                    'Akta Notaris & SK Kemenkumham Pendirian PT',
                    'NIB (Nomor Induk Berusaha) & OSS RBA',
                    'NPWP Badan Usaha & SKT Pajak',
                    'Virtual Office 1 Tahun di BSD City',
                    'Meeting Room Facility 4 hours/month',
                    'PT. Address & Mail',
                    'Layanan Resepsionis & Tamu Profesional',
                    'Zonasi Perkantoran Komersial untuk Pengurusan PKP',
                ],
                'is_popular' => true,
                'status' => 'active',
                'order_position' => 5,
                'cta_text' => 'Pilih Paket PT + VO',
            ],
        ];
    }

    /**
     * Default initial blog articles for KonsulinSpace.
     */
    public static function defaultArticlesData(): array
    {
        return [
            [
                'title' => 'Panduan Lengkap Memilih Virtual Office Resmi untuk Pendirian PT & PKP di BSD',
                'slug' => 'panduan-memilih-virtual-office-resmi-bsd-tangerang',
                'category' => 'Legalitas & PT',
                'excerpt' => 'Pelajari syarat zonasi komersial, dokumen domisili, dan tips memilih penyedia Virtual Office terpercaya di kawasan bisnis BSD City Tangerang.',
                'featured_image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Tim Legal KonsulinSpace',
                'meta_title' => 'Panduan Memilih Virtual Office Resmi untuk PT & PKP di BSD',
                'meta_description' => 'Tips memilih Virtual Office zonasi komersial resmi untuk pendirian PT, CV, dan pengurusan PKP di BSD City, Tangerang.',
                'meta_keywords' => 'virtual office BSD, pendirian PT BSD, syarat PKP Tangerang, alamat domisili usaha',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'is_featured' => true,
                'content' => <<<'HTML'
<p>Memulai perusahaan baru berbentuk PT atau CV membutuhkan alamat domisili usaha yang sah secara hukum. Namun, menyewa gedung perkantoran konvensional sejak hari pertama sering kali menyedot biaya operasional yang besar. Di sinilah <strong>Virtual Office</strong> menjadi solusi paling efisien bagi startup, konsultan, maupun perusahaan berkembang.</p>

<h2>1. Pastikan Berada di Zonasi Perkantoran Komersial</h2>
<p>Hal terpenting sebelum menyewa Virtual Office adalah memastikan gedung penyedia berada pada <strong>zonasi komersial atau perkantoran resmi</strong> sesuai tata ruang pemerintah daerah. Zonasi ini wajib dipenuhi agar perusahaan Anda lolos verifikasi perizinan NIB/OSS RBA hingga pengukuhan Pengusaha Kena Pajak (PKP).</p>
<p>KonsulinSpace berlokasi strategis di <strong>Greenwich Business Park, Blok B1, Kec. Pagedangan, Kabupaten Tangerang</strong>—kawasan bisnis komersial mapan di jantung BSD City yang memenuhi standar domisili usaha resmi.</p>

<h2>2. Cek Layanan Penanganan Surat &amp; Resepsionis</h2>
<p>Alamat perusahaan bukan hanya formalitas di atas akta notaris, melainkan titik komunikasi resmi dari klien, bank, maupun instansi pajak. Pastikan penyedia Virtual Office memiliki resepsionis profesional untuk menyambut tamu perusahaan dan mengelola penerimaan surat serta paket secara tertib (<em>PT. Address &amp; Mail</em>).</p>

<h2>3. Ketersediaan Fasilitas Meeting Room</h2>
<p>Sewaktu-waktu Anda pasti perlu bertemu klien, investor, atau melakukan rapat tim secara luring. Memilih paket Virtual Office yang sudah mencakup kuota ruang rapat bulanan—seperti fasilitas <strong>Meeting Room 4 hours/month</strong> di KonsulinSpace—akan sangat menghemat anggaran pertemuan bisnis Anda.</p>

<h2>Mulai Legalitas Bisnis Anda Bersama KonsulinSpace</h2>
<p>KonsulinSpace menyediakan paket Virtual Office mulai dari <strong>Rp 2.600.000 / tahun</strong> (exclude PPn), serta paket bundling lengkap <strong>Penerbitan CV + VO</strong> dan <strong>Penerbitan PT + VO</strong> yang sudah mencakup akta notaris, SK Kemenkumham, NIB, hingga NPWP badan usaha.</p>
HTML,
            ],
            [
                'title' => 'Keuntungan Menggunakan Private Office Siap Huni Dibanding Sewa Ruko Konvensional',
                'slug' => 'keuntungan-private-office-siap-huni-dibanding-ruko',
                'category' => 'Tips Bisnis',
                'excerpt' => 'Bandingkan biaya setup, fleksibilitas kontrak, dan fasilitas pendukung antara unit Private Office modern dengan menyewa ruko konvensional.',
                'featured_image' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Admin K-Space',
                'meta_title' => 'Keuntungan Private Office Siap Huni vs Sewa Ruko di BSD',
                'meta_description' => 'Mengapa tim modern memilih Private Office fully-furnished dibanding menyewa ruko konvensional di BSD City Tangerang.',
                'meta_keywords' => 'private office BSD, sewa kantor siap huni Tangerang, perbandingan private office dan ruko',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'is_featured' => false,
                'content' => <<<'HTML'
<p>Ketika tim Anda mulai tumbuh menjadi 4 hingga 15 orang, kebutuhan akan ruang kerja privat yang tenang dan representatif menjadi prioritas. Banyak pemilik bisnis dihadapkan pada dua pilihan: menyewa ruko konvensional atau memilih <strong>Private Office siap huni</strong>.</p>

<h2>Tanpa Biaya Renovasi &amp; Pembelian Furnitur di Awal</h2>
<p>Menyewa kantor atau ruko kosong biasanya mewajibkan kontrak minimal 1–2 tahun ditambah biaya pemasangan internet bisnis, partisi kaca, meja-kursi ergonomis, AC, serta perlengkapan keamanan. Di Private Office KonsulinSpace, seluruh meja kerja, kursi, lemari arsip, internet fiber 300 Mbps, dan listrik sudah siap digunakan sejak hari pertama Anda masuk.</p>

<h2>Akses Fasilitas Meeting Room &amp; Layanan Resepsionis</h2>
<p>Setiap penyewa unit Private Office di KonsulinSpace mendapatkan akses fasilitas tambahan berupa ruang rapat representatif untuk presentasi klien serta dukungan resepsionis yang siap menyambut tamu perusahaan Anda dengan profesional.</p>

<h2>Efisiensi Biaya Operasional Bulanan</h2>
<p>Semua biaya pemeliharaan gedung, kebersihan harian, utilitas air-listrik, dan keamanan 24/7 sudah terintegrasi dalam satu tagihan bulanan yang transparan. Anda dapat langsung fokus mengembangkan produk dan melayani pelanggan tanpa pusing mengurus operasional gedung.</p>
HTML,
            ],
            [
                'title' => '5 Tips Mengoptimalkan Meeting Room untuk Presentasi Klien & Pitching Investor',
                'slug' => 'tips-mengoptimalkan-meeting-room-presentasi-klien',
                'category' => 'Produktivitas Kerja',
                'excerpt' => 'Kesan pertama saat rapat menentukan kepercayaan mitra bisnis. Simak persiapan praktis sebelum menggelar pertemuan penting di ruang rapat.',
                'featured_image' => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Admin K-Space',
                'meta_title' => '5 Tips Mengoptimalkan Meeting Room untuk Pitching Investor',
                'meta_description' => 'Tips persiapan ruang rapat profesional agar presentasi klien dan pitching investor berjalan lancar tanpa kendala teknis.',
                'meta_keywords' => 'meeting room BSD, tips presentasi klien, fasilitas ruang rapat KonsulinSpace',
                'status' => 'published',
                'published_at' => now()->subDay(),
                'is_featured' => false,
                'content' => <<<'HTML'
<p>Pertemuan tatap muka dengan klien strategis atau calon investor adalah momen krusial bagi pertumbuhan bisnis. Lingkungan ruang rapat yang tenang, rapi, dan didukung perangkat presentasi modern akan langsung meningkatkan kredibilitas perusahaan Anda.</p>

<h2>1. Datang 15 Menit Lebih Awal untuk Uji Perangkat</h2>
<p>Selalu pastikan koneksi laptop Anda ke layar Smart TV 4K atau proyektor berjalan mulus sebelum tamu tiba. Jika ada peserta daring melalui Zoom atau Google Meet, uji mikrofon konferensi dan kamera terlebih dahulu.</p>

<h2>2. Pilih Ruangan dengan Kapasitas &amp; Akustik Tepat</h2>
<p>Hindari ruangan yang terlalu sempit atau terlalu bising. Member KonsulinSpace dapat memanfaatkan fasilitas ruang rapat berperedam suara agar diskusi strategis berjalan fokus dan rahasia perusahaan tetap terjaga.</p>

<h2>3. Siapkan Agenda Tertulis &amp; Papan Tulis</h2>
<p>Gunakan whiteboard magnetik untuk merangkum poin keputusan penting selama diskusi berlangsung. Langkah sederhana ini membuat rapat jauh lebih terstruktur dan menghasilkan tindak lanjut yang jelas.</p>
HTML,
            ],
        ];
    }
}
