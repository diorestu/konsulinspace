<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\HeroSlide;
use App\Models\Inquiry;
use App\Models\LandingPopup;
use App\Models\Room;
use App\Models\RoomMedia;
use App\Models\User;
use App\Models\VirtualOfficePackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KonsulinSpaceTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Konsulin',
            'email' => 'admin@konsulinspace.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    public function test_home_page_loads_successfully()
    {
        $room = Room::create([
            'name' => 'Private Office Test',
            'category' => 'private_office',
            'capacity' => '4 Orang',
            'price_monthly' => 5500000,
            'status' => 'available',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('KonsulinSpace');
        $response->assertSee('Private Office Test');
        // Layanan Kami section only shows Private Office and Virtual Office (no Co-Working Space)
        if (preg_match('/<section id="layanan".*?<\/section>/s', $response->getContent(), $matches)) {
            $layananHtml = $matches[0];
            $this->assertStringContainsString('Private Office', $layananHtml);
            $this->assertStringContainsString('Virtual Office', $layananHtml);
            $this->assertStringNotContainsString('Co-Working Space', $layananHtml);
        } else {
            $this->fail('Section #layanan not found on home page.');
        }
        // Product card has 4-column layout, shadow hover, rating star, and detail CTA
        $response->assertSee('lg:grid-cols-4');
        $response->assertSee('hover:shadow-lg');
        $response->assertSee('4.9');
        $response->assertSee('Detail');
        // FAQ accordion
        $response->assertSee('faqAccordion');
        $response->assertSee('<details', false);
        // Landing page location copywriting BSD, Tangerang
        $response->assertSee('BSD, Tangerang');
        $response->assertSee('3 Lantai');
        $response->assertDontSee('4 Lantai');
        $response->assertDontSee('Sudirman');
        $response->assertDontSee('Jakarta');
        // Hero 21:9 carousel and logo
        $response->assertSee('heroCarousel');
        $response->assertSee('aspect-[21/9]');
        $response->assertSee('carousel-slide');
        $response->assertSee('konsulinspace-logo.png');
        $response->assertSee('konsulinspace-logo-white.png');
        // Meta tags, OG images, and Favicon
        $response->assertSee('og:image');
        $response->assertSee('og-image.png');
        $response->assertSee('favicon-32x32.png');
        $response->assertSee('apple-touch-icon.png');
        $response->assertSee('name="keywords"', false);
        $response->assertSee('rel="canonical"', false);
        // Landing page does not contain reservation form or location sections
        $response->assertDontSee('id="reservasi"', false);
        $response->assertDontSee('id="kontak"', false);
        $response->assertDontSee('Formulir Reservasi');
        // Portal Admin link is removed from public header and footer
        $response->assertDontSee('Portal Admin');
        // Studio Podcast facility is removed
        $response->assertDontSee('Studio Podcast');
        // Header menu items: Beranda, Virtual Office, Our Space, Kontak
        $response->assertSee('Beranda');
        $response->assertSee('Our Space');
        $response->assertSee('Kontak');
        // Pesan Ruangan CTA button with Call icon
        $response->assertSee('Pesan Ruangan');
        $response->assertSee('data-track-cta="whatsapp"', false);
        // Universal tracking script
        $response->assertSee('trackWhatsAppClick');
        // Landing page shows popular rooms and catalog link
        $response->assertSee('Pilihan Ruangan Terpopuler');
        $response->assertSee(route('rooms.catalog'));
        // Scroll to Top button above WhatsApp
        $response->assertSee('id="scrollToTopBtn"', false);
        $response->assertSee('aria-label="Scroll ke Atas"', false);
    }

    public function test_contact_page_loads_with_reservation_form_and_location()
    {
        $response = $this->get('/kontak');
        $response->assertStatus(200);
        $response->assertSee('Kontak & Reservasi Ruangan');
        $response->assertSee('Formulir Reservasi');
        $response->assertSee('Greenwich Business Park, Blok B1');
        $response->assertSee('Pagedangan');
        $response->assertSee('085183440300');
        $response->assertSee('https://wa.me/6285183440300');
        $response->assertDontSee('81908797799');
        $response->assertSee('Admin K-Space');
        $response->assertDontSee('Sudirman');
        $response->assertDontSee('Jakarta');
        $response->assertDontSee('Portal Admin');
        $response->assertSee('date-white-icon');
        $response->assertSee('pr-10');
        $response->assertSee('pr-3.5');
    }

    public function test_reusable_components_render_properly()
    {
        $renderedSelect = (string) $this->blade('<x-select name="test_select" theme="dark" label="Pilihan"><option value="1">Satu</option></x-select>');
        $this->assertStringContainsString('appearance-none', $renderedSelect);
        $this->assertStringContainsString('pr-10', $renderedSelect);
        $this->assertStringContainsString('pr-3.5', $renderedSelect);
        $this->assertStringContainsString('<svg', $renderedSelect);

        $renderedDateInput = (string) $this->blade('<x-input type="date" name="test_date" theme="dark" white-date-icon="true" />');
        $this->assertStringContainsString('type="date"', $renderedDateInput);
        $this->assertStringContainsString('date-white-icon', $renderedDateInput);
        $this->assertStringContainsString('brightness(0)_invert(1)', $renderedDateInput);
    }

    public function test_room_detail_page_loads_with_media()
    {
        $room = Room::create([
            'name' => 'Boardroom Test',
            'category' => 'meeting_room',
            'capacity' => '10 Orang',
            'price_hourly' => 300000,
            'status' => 'available',
        ]);

        $room->media()->create([
            'file_path' => 'https://example.com/test.jpg',
            'file_name' => 'test.jpg',
            'file_type' => 'image',
            'is_primary' => true,
        ]);

        $response = $this->get('/rooms/' . $room->slug);
        $response->assertStatus(200);
        $response->assertSee('Boardroom Test');
        $response->assertSee('10 Orang');
    }

    public function test_public_user_can_submit_inquiry()
    {
        $room = Room::create([
            'name' => 'Private Office Test',
            'category' => 'private_office',
            'price_monthly' => 10000000,
            'status' => 'available',
        ]);

        $response = $this->post('/inquiry', [
            'name' => 'Ahmad Fauzi',
            'email' => 'fauzi@example.com',
            'phone' => '08123456789',
            'company_name' => 'Startup Maju',
            'service_type' => 'private_office',
            'room_id' => $room->id,
            'notes' => 'Butuh ruangan untuk 5 orang',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'name' => 'Ahmad Fauzi',
            'email' => 'fauzi@example.com',
            'company_name' => 'Startup Maju',
        ]);
    }

    public function test_admin_login_and_logout()
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);

        $loginResponse = $this->post('/admin/login', [
            'email' => 'admin@konsulinspace.com',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);

        $logoutResponse = $this->post('/admin/logout');
        $logoutResponse->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_admin_dashboard_requires_authentication()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_authenticated_admin_can_view_dashboard_and_rooms()
    {
        $response = $this->actingAs($this->admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Overview');

        $roomsResponse = $this->actingAs($this->admin)->get('/admin/rooms');
        $roomsResponse->assertStatus(200);
        $roomsResponse->assertSee('Kelola Ruangan');

        $createResponse = $this->actingAs($this->admin)->get('/admin/rooms/create');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Tambah Ruangan');

        $room = Room::create([
            'name' => 'Sample Room',
            'category' => 'coworking',
            'status' => 'available',
        ]);
        $editResponse = $this->actingAs($this->admin)->get('/admin/rooms/' . $room->id . '/edit');
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Edit Ruangan');
    }

    public function test_dropzone_temp_media_upload_endpoint_for_image_and_video()
    {
        Storage::fake('public');

        // Test Image Upload
        $fakeImage = UploadedFile::fake()->image('room-photo.jpg', 600, 400);
        $imageResponse = $this->actingAs($this->admin)->postJson('/admin/rooms/upload-temp-media', [
            'file' => $fakeImage,
        ]);

        $imageResponse->assertStatus(200);
        $imageResponse->assertJson([
            'success' => true,
            'file_name' => 'room-photo.jpg',
            'file_type' => 'image',
        ]);

        // Test Video Upload
        $fakeVideo = UploadedFile::fake()->create('virtual-tour.mp4', 2048, 'video/mp4');
        $videoResponse = $this->actingAs($this->admin)->postJson('/admin/rooms/upload-temp-media', [
            'file' => $fakeVideo,
        ]);

        $videoResponse->assertStatus(200);
        $videoResponse->assertJson([
            'success' => true,
            'file_name' => 'virtual-tour.mp4',
            'file_type' => 'video',
        ]);
    }

    public function test_admin_can_create_room_with_dropzone_media()
    {
        Storage::fake('public');

        $mediaData = [
            'file_path' => 'rooms/sample.jpg',
            'file_name' => 'sample.jpg',
            'file_type' => 'image',
            'mime_type' => 'image/jpeg',
            'file_size' => 12345,
        ];

        $response = $this->actingAs($this->admin)->post('/admin/rooms', [
            'name' => 'Studio Creator Pod',
            'category' => 'meeting_room',
            'capacity' => '4 Orang',
            'area_sqm' => '20 m²',
            'price_hourly' => 200000,
            'status' => 'available',
            'amenities_input' => "WiFi 300 Mbps\nMicrophone Shure",
            'uploaded_media' => [
                json_encode($mediaData),
            ],
        ]);

        $response->assertRedirect('/admin/rooms');
        $this->assertDatabaseHas('rooms', [
            'name' => 'Studio Creator Pod',
            'category' => 'meeting_room',
        ]);

        $room = Room::where('name', 'Studio Creator Pod')->first();
        $this->assertNotNull($room);
        $this->assertCount(1, $room->media);
        $this->assertTrue($room->media->first()->is_primary);
    }

    public function test_admin_can_update_room_and_delete_room()
    {
        $room = Room::create([
            'name' => 'Old Room Name',
            'category' => 'coworking',
            'price_hourly' => 45000,
            'status' => 'available',
        ]);

        $response = $this->actingAs($this->admin)->put('/admin/rooms/' . $room->id, [
            'name' => 'Updated Room Name',
            'category' => 'coworking',
            'price_hourly' => 55000,
            'status' => 'booked',
        ]);

        $response->assertRedirect('/admin/rooms');
        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'name' => 'Updated Room Name',
            'status' => 'booked',
        ]);

        $deleteResponse = $this->actingAs($this->admin)->delete('/admin/rooms/' . $room->id);
        $deleteResponse->assertRedirect('/admin/rooms');
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_admin_can_manage_inquiries()
    {
        $inquiry = Inquiry::create([
            'name' => 'Budi Client',
            'email' => 'budi@test.com',
            'phone' => '081299998888',
            'service_type' => 'virtual_office',
            'status' => 'new',
        ]);

        $indexResponse = $this->actingAs($this->admin)->get('/admin/inquiries');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Budi Client');

        $statusResponse = $this->actingAs($this->admin)->patch('/admin/inquiries/' . $inquiry->id . '/status', [
            'status' => 'contacted',
        ]);
        $statusResponse->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'contacted',
        ]);
    }

    public function test_guest_cannot_access_virtual_offices_admin()
    {
        $response = $this->get('/admin/virtual-offices');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_sidebar_contains_virtual_office_menu()
    {
        $response = $this->actingAs($this->admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Kelola Virtual Office');
        $response->assertSee(route('admin.virtual-offices.index'));
    }

    public function test_admin_can_view_virtual_offices_list()
    {
        VirtualOfficePackage::create([
            'name' => 'Diamond Elite',
            'slug' => 'diamond-elite',
            'tagline' => 'Paket kantor virtual eksekutif',
            'price_monthly' => 950000,
            'features' => ['Layanan Resepsionis', 'Ruang Rapat 12 Jam'],
            'status' => 'active',
            'order_position' => 1,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/virtual-offices');
        $response->assertStatus(200);
        $response->assertSee('Kelola Paket Virtual Office');
        $response->assertSee('Diamond Elite');
        $response->assertSee('Rp 950.000');
        $response->assertSee('2 Fasilitas');
    }

    public function test_admin_can_create_virtual_office_package()
    {
        $response = $this->actingAs($this->admin)->post('/admin/virtual-offices', [
            'name' => 'Custom Executive VO',
            'tagline' => 'Alamat prestisius BSD',
            'price_monthly' => 500000,
            'price_yearly' => 5500000,
            'price_note' => 'exclude PPn',
            'billing_period' => 'tahun',
            'features_text' => "- Alamat Bisnis Resmi\n- Resepsionis Tamu\n- Surat & Paket",
            'is_popular' => 1,
            'status' => 'active',
            'order_position' => 2,
            'cta_text' => 'Pilih Executive',
        ]);

        $response->assertRedirect('/admin/virtual-offices');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('virtual_office_packages', [
            'name' => 'Custom Executive VO',
            'price_monthly' => 500000,
            'price_note' => 'exclude PPn',
            'billing_period' => 'tahun',
            'is_popular' => 1,
            'status' => 'active',
        ]);

        $package = VirtualOfficePackage::where('name', 'Custom Executive VO')->first();
        $this->assertCount(3, $package->features);
        $this->assertEquals(['Alamat Bisnis Resmi', 'Resepsionis Tamu', 'Surat & Paket'], $package->features);
    }

    public function test_admin_can_edit_and_update_virtual_office_package()
    {
        $package = VirtualOfficePackage::create([
            'name' => 'Starter Pack VO',
            'price_monthly' => 300000,
            'price_note' => 'include PPn',
            'billing_period' => 'bulan',
            'features' => ['Alamat Surat'],
            'status' => 'active',
        ]);

        $editPage = $this->actingAs($this->admin)->get('/admin/virtual-offices/' . $package->id . '/edit');
        $editPage->assertStatus(200);
        $editPage->assertSee('Starter Pack VO');

        $updateResponse = $this->actingAs($this->admin)->put('/admin/virtual-offices/' . $package->id, [
            'name' => 'Starter Pack VO Revised',
            'tagline' => 'Tagline baru',
            'price_monthly' => 380000,
            'price_note' => 'exclude PPn',
            'billing_period' => 'tahun',
            'features_text' => "Alamat Surat\nNotifikasi WhatsApp",
            'is_popular' => 0,
            'status' => 'active',
            'order_position' => 5,
        ]);

        $updateResponse->assertRedirect('/admin/virtual-offices');
        $this->assertDatabaseHas('virtual_office_packages', [
            'id' => $package->id,
            'name' => 'Starter Pack VO Revised',
            'price_monthly' => 380000,
            'price_note' => 'exclude PPn',
            'billing_period' => 'tahun',
        ]);

        $package->refresh();
        $this->assertCount(2, $package->features);
    }

    public function test_admin_can_delete_virtual_office_package()
    {
        $package = VirtualOfficePackage::create([
            'name' => 'Temporary VO Package',
            'price_monthly' => 250000,
            'status' => 'inactive',
        ]);

        $response = $this->actingAs($this->admin)->delete('/admin/virtual-offices/' . $package->id);
        $response->assertRedirect('/admin/virtual-offices');
        $this->assertDatabaseMissing('virtual_office_packages', ['id' => $package->id]);
    }

    public function test_home_page_displays_active_virtual_office_packages()
    {
        VirtualOfficePackage::create([
            'name' => 'Paket Alpha Dynamic',
            'price_monthly' => 420000,
            'features' => ['Fitur Khusus Alpha 1', 'Fitur Khusus Alpha 2'],
            'status' => 'active',
            'order_position' => 1,
        ]);

        VirtualOfficePackage::create([
            'name' => 'Paket Hidden Dynamic',
            'price_monthly' => 990000,
            'features' => ['Fitur Tersembunyi'],
            'status' => 'inactive',
            'order_position' => 2,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Paket Alpha Dynamic');
        $response->assertSee('Rp 420.000');
        $response->assertSee('Fitur Khusus Alpha 1');
        $response->assertDontSee('Paket Hidden Dynamic');
    }

    public function test_single_virtual_office_package_displays_price_note_and_key_features()
    {
        VirtualOfficePackage::query()->delete();
        VirtualOfficePackage::create([
            'name' => 'Virtual Office',
            'slug' => 'virtual-office',
            'tagline' => 'Alamat domisili komersial resmi untuk legalitas perusahaan.',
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
            'is_popular' => true,
            'status' => 'active',
            'order_position' => 1,
            'cta_text' => 'Pilih Paket Virtual Office',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Rp 2.600.000');
        $response->assertSee('exclude PPn');
        $response->assertDontSee('/ tahun');
        $response->assertSee('Meeting Room Facility 4 hours/month');
        $response->assertSee('PT. Address & Mail');
        $response->assertDontSee('Surat Keterangan Domisili Gedung (SKDU)');
        $response->assertDontSee('Notifikasi Surat & Dokumen via WhatsApp Real-time');
        $response->assertSee('data-track-cta="whatsapp"', false);
    }

    public function test_virtual_office_section_displays_penerbitan_pt_and_cv_packages()
    {
        VirtualOfficePackage::query()->delete();
        VirtualOfficePackage::create([
            'name' => 'Virtual Office',
            'slug' => 'virtual-office',
            'price_monthly' => 2600000,
            'price_note' => 'exclude PPn',
            'billing_period' => 'tahun',
            'features' => ['Meeting Room Facility 4 hours/month', 'PT. Address & Mail'],
            'status' => 'active',
            'order_position' => 1,
        ]);
        VirtualOfficePackage::create([
            'name' => 'Penerbitan CV + VO',
            'slug' => 'penerbitan-cv-vo',
            'price_monthly' => 4900000,
            'price_note' => 'exclude PPn',
            'billing_period' => 'tahun',
            'features' => ['Akta Notaris & SK Kemenkumham Pendirian CV', 'Virtual Office 1 Tahun di BSD City'],
            'status' => 'active',
            'order_position' => 2,
        ]);
        VirtualOfficePackage::create([
            'name' => 'Penerbitan PT + VO',
            'slug' => 'penerbitan-pt-vo',
            'price_monthly' => 6900000,
            'price_note' => 'exclude PPn',
            'billing_period' => 'tahun',
            'features' => ['Akta Notaris & SK Kemenkumham Pendirian PT', 'Virtual Office 1 Tahun di BSD City'],
            'is_popular' => true,
            'status' => 'active',
            'order_position' => 3,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Virtual Office');
        $response->assertSee('Penerbitan CV + VO');
        $response->assertSee('Penerbitan PT + VO');
        $response->assertSee('Rp 2.600.000');
        $response->assertSee('Rp 4.900.000');
        $response->assertSee('Rp 6.900.000');
        $response->assertSee('Akta Notaris & SK Kemenkumham Pendirian CV');
        $response->assertSee('Akta Notaris & SK Kemenkumham Pendirian PT');
    }

    public function test_vo_gold_and_platinum_appear_above_paket_pendirian()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        $response->assertSee('Virtual Office');
        $response->assertSee('VO Gold');
        $response->assertSee('Rp 4.500.000');
        $response->assertSee('VO Platinum');
        $response->assertSee('Rp 5.000.000');
        $response->assertSee('inc PPN');
        $response->assertSee('Paket Pendirian Perusahaan + Virtual Office');
        $response->assertSee('Penerbitan CV + VO');
        $response->assertSee('Penerbitan PT + VO');

        // Paket pendirian must be placed below VO Gold and VO Platinum
        $posVoGold = strpos($content, 'VO Gold');
        $posVoPlatinum = strpos($content, 'VO Platinum');
        $posPendirianSection = strpos($content, 'Paket Pendirian Perusahaan + Virtual Office');
        $posPenerbitanCv = strpos($content, 'Penerbitan CV + VO');
        $posPenerbitanPt = strpos($content, 'Penerbitan PT + VO');

        $this->assertNotFalse($posVoGold);
        $this->assertNotFalse($posVoPlatinum);
        $this->assertNotFalse($posPendirianSection);
        $this->assertNotFalse($posPenerbitanCv);
        $this->assertNotFalse($posPenerbitanPt);

        $this->assertLessThan($posPendirianSection, $posVoGold);
        $this->assertLessThan($posPendirianSection, $posVoPlatinum);
        $this->assertLessThan($posPenerbitanCv, $posPendirianSection);
        $this->assertLessThan($posPenerbitanPt, $posPendirianSection);
    }

    public function test_all_virtual_office_cards_use_cta_text_and_link_from_database_with_arrow_and_hover_animation()
    {
        $goldPackage = VirtualOfficePackage::where('slug', 'vo-gold')->firstOrFail();
        $goldPackage->update([
            'cta_text' => 'Daftar VO Gold Sekarang',
            'cta_link' => 'https://example.com/order-vo-gold',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        $response->assertSee('<span>Pilih Paket Virtual Office</span>', false);
        $response->assertSee('<span>Daftar VO Gold Sekarang</span>', false);
        $response->assertSee('href="https://example.com/order-vo-gold"', false);
        $response->assertSee('<span>Pilih VO Platinum</span>', false);
        $response->assertSee('<span>Pilih Paket CV + VO</span>', false);
        $response->assertSee('<span>Pilih Paket PT + VO</span>', false);
        $response->assertSee('motion-safe:group-hover:translate-x-1', false);
        $response->assertSee('d="M14 5l7 7m0 0l-7 7m7-7H3"', false);
    }

    public function test_header_menu_contains_only_specified_items_and_no_faq()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Header must not have #faq link in its nav
        $headerHtml = '';
        if (preg_match('/<header.*?<\/header>/s', $response->getContent(), $matches)) {
            $headerHtml = $matches[0];
        }

        $this->assertNotEmpty($headerHtml);
        $this->assertStringContainsString('Beranda', $headerHtml);
        $this->assertStringContainsString('Virtual Office', $headerHtml);
        $this->assertStringContainsString('Our Space', $headerHtml);
        $this->assertStringContainsString('Blog', $headerHtml);
        $this->assertStringNotContainsString('Co-working Space', $headerHtml);
        $this->assertStringContainsString('Kontak', $headerHtml);
        $this->assertStringContainsString('Pesan Ruangan', $headerHtml);
        // FAQ must be removed from header
        $this->assertStringNotContainsString('#faq', $headerHtml);
        $this->assertStringNotContainsString('>FAQ<', $headerHtml);
    }

    public function test_landing_page_shows_only_4_popular_rooms()
    {
        // Create 6 private_office rooms + 1 coworking room (should be excluded)
        Room::create([
            'name' => 'Hidden Coworking Room',
            'category' => 'coworking',
            'capacity' => '1 Orang',
            'price_hourly' => 50000,
            'status' => 'available',
            'is_featured' => true,
            'order_position' => 0,
        ]);

        for ($i = 1; $i <= 6; $i++) {
            Room::create([
                'name' => "Room {$i}",
                'category' => 'private_office',
                'capacity' => '4 Orang',
                'price_monthly' => 5000000 * $i,
                'status' => 'available',
                'order_position' => $i,
            ]);
        }

        $response = $this->get('/');
        $response->assertStatus(200);

        // Should see Room 1, 2, 3, 4 and NOT coworking room
        $response->assertSee('Room 1');
        $response->assertSee('Room 2');
        $response->assertSee('Room 3');
        $response->assertSee('Room 4');
        $response->assertDontSee('Hidden Coworking Room');
        // Section #ruangan should not contain Room 5 and Room 6
        if (preg_match('/<section id="ruangan".*?<\/section>/s', $response->getContent(), $matches)) {
            $ruanganHtml = $matches[0];
            $this->assertStringContainsString('Room 1', $ruanganHtml);
            $this->assertStringContainsString('Room 4', $ruanganHtml);
            $this->assertStringNotContainsString('Room 5', $ruanganHtml);
            $this->assertStringNotContainsString('Room 6', $ruanganHtml);
        }
    }

    public function test_home_page_displays_unavailable_office_cards_instead_of_empty_message()
    {
        Room::create([
            'name' => 'Private Office Suite 301',
            'category' => 'private_office',
            'capacity' => '6 Orang',
            'price_monthly' => 8500000,
            'status' => 'booked',
            'order_position' => 1,
        ]);

        Room::create([
            'name' => 'Private Office Suite 302',
            'category' => 'private_office',
            'capacity' => '8 Orang',
            'price_monthly' => 10500000,
            'status' => 'maintenance',
            'order_position' => 2,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Private Office Suite 301');
        $response->assertSee('Private Office Suite 302');
        $response->assertSee('Tidak Tersedia');
        $response->assertDontSee('Belum ada ruangan yang ditampilkan.');
    }

    public function test_dedicated_rooms_catalog_page_loads_and_filters()
    {
        $cowork = Room::create([
            'name' => 'Cowork Room Special',
            'category' => 'coworking',
            'status' => 'available',
        ]);

        $private = Room::create([
            'name' => 'Private Suite Alpha',
            'category' => 'private_office',
            'price_monthly' => 8500000,
            'status' => 'available',
        ]);

        $meeting = Room::create([
            'name' => 'Meeting Room Elite',
            'category' => 'meeting_room',
            'price_hourly' => 150000,
            'status' => 'available',
        ]);

        VirtualOfficePackage::create([
            'name' => 'VO Test Package',
            'slug' => 'vo-test-package',
            'price_monthly' => 2600000,
            'status' => 'active',
        ]);

        // General catalog: only shows private office and meeting room (as facility), plus virtual office
        $response = $this->get('/rooms');
        $response->assertStatus(200);
        $response->assertSee('Our Space &amp; Virtual Office', false);
        $response->assertSee('Private Suite Alpha');
        $response->assertSee('Meeting Room Elite');
        $response->assertSee('Fasilitas Tambahan');
        // Coworking is excluded
        $response->assertDontSee('Cowork Room Special');
        // Virtual office packages are displayed
        $response->assertSee('VO Test Package');

        // Filter by category private_office
        $filterPrivate = $this->get('/rooms?category=private_office');
        $filterPrivate->assertStatus(200);
        $filterPrivate->assertSee('Private Suite Alpha');
        $filterPrivate->assertDontSee('Meeting Room Elite');
        $filterPrivate->assertDontSee('Cowork Room Special');

        // Filter by category virtual_office
        $filterVO = $this->get('/rooms?category=virtual_office');
        $filterVO->assertStatus(200);
        $filterVO->assertSee('VO Test Package');
        $filterVO->assertDontSee('Private Suite Alpha');
        $filterVO->assertDontSee('Meeting Room Elite');

        // Filter by category meeting_room: shows as facility without price
        $filterMeeting = $this->get('/rooms?category=meeting_room');
        $filterMeeting->assertStatus(200);
        $filterMeeting->assertSee('Meeting Room Elite');
        $filterMeeting->assertSee('Fasilitas Tambahan');
        $filterMeeting->assertDontSee('Private Suite Alpha');
    }

    public function test_google_tracking_tags_render_when_configured()
    {
        config([
            'services.google.site_verification' => 'test-gsc-verification-code',
            'services.google.gtm_id' => 'GTM-TEST1234',
            'services.google.ga4_id' => 'G-TESTGA456',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('name="google-site-verification" content="test-gsc-verification-code"', false);
        $response->assertSee('GTM-TEST1234');
        $response->assertSee('G-TESTGA456');
    }

    public function test_admin_can_manage_hero_slides()
    {
        // 1. Admin views hero slides
        $indexResponse = $this->actingAs($this->admin)->get('/admin/hero-slides');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Kelola Hero Carousel');

        // 2. Admin creates with_text slide
        $createResponse = $this->actingAs($this->admin)->post('/admin/hero-slides', [
            'slide_type' => 'with_text',
            'title' => 'New Awesome Slide',
            'badge_text' => 'Greenwich BSD',
            'subtitle' => 'Deskripsi slide baru',
            'image_url_input' => 'https://images.unsplash.com/photo-12345678',
            'cta_primary_text' => 'Lihat Sekarang',
            'cta_primary_link' => '#ruangan',
            'status' => 'active',
            'order_position' => 1,
        ]);
        $createResponse->assertRedirect('/admin/hero-slides');
        $this->assertDatabaseHas('hero_slides', [
            'title' => 'New Awesome Slide',
            'slide_type' => 'with_text',
        ]);

        // 3. Admin creates image_only slide
        $imageOnlyResponse = $this->actingAs($this->admin)->post('/admin/hero-slides', [
            'slide_type' => 'image_only',
            'image_url_input' => 'https://images.unsplash.com/photo-banner-only',
            'status' => 'active',
            'order_position' => 2,
        ]);
        $imageOnlyResponse->assertRedirect('/admin/hero-slides');
        $this->assertDatabaseHas('hero_slides', [
            'slide_type' => 'image_only',
            'image_path' => 'https://images.unsplash.com/photo-banner-only',
        ]);

        // 4. Admin edits slide
        $slide = HeroSlide::where('title', 'New Awesome Slide')->first();
        $editPage = $this->actingAs($this->admin)->get('/admin/hero-slides/' . $slide->id . '/edit');
        $editPage->assertStatus(200);
        $editPage->assertSee('New Awesome Slide');

        $updateResponse = $this->actingAs($this->admin)->put('/admin/hero-slides/' . $slide->id, [
            'slide_type' => 'with_text',
            'title' => 'New Awesome Slide Updated',
            'image_url_input' => 'https://images.unsplash.com/photo-12345678',
            'status' => 'active',
            'order_position' => 3,
        ]);
        $updateResponse->assertRedirect('/admin/hero-slides');
        $this->assertDatabaseHas('hero_slides', [
            'id' => $slide->id,
            'title' => 'New Awesome Slide Updated',
        ]);

        // 5. Admin deletes slide
        $deleteResponse = $this->actingAs($this->admin)->delete('/admin/hero-slides/' . $slide->id);
        $deleteResponse->assertRedirect('/admin/hero-slides');
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
    }

    public function test_meta_pixel_code_is_rendered_on_public_pages()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<meta name="facebook-domain-verification" content="ffbs9yjsgaa6aha53grk41b4j0y6eq" />', false);
        $response->assertSee('https://connect.facebook.net/en_US/fbevents.js', false);
        $response->assertSee("fbq('init', '1174770498382697');", false);
        $response->assertSee("fbq('track', 'PageView');", false);
        $response->assertSee('https://www.facebook.com/tr?id=1174770498382697&ev=PageView&noscript=1', false);
    }

    public function test_public_blog_index_and_detail_work_and_hide_drafts()
    {
        $published = Article::create([
            'title' => 'Tips Sukses Membangun Startup di BSD',
            'category' => 'Tips Bisnis',
            'excerpt' => 'Ringkasan strategi startup BSD.',
            'content' => '<p>Isi lengkap panduan startup di kawasan Greenwich Business Park.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $draft = Article::create([
            'title' => 'Artikel Draft Rahasia',
            'category' => 'Tips Bisnis',
            'content' => '<p>Konten belum siap terbit.</p>',
            'status' => 'draft',
        ]);

        $indexResponse = $this->get('/blog');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Blog &amp; Artikel KonsulinSpace', false);
        $indexResponse->assertSee('Tips Sukses Membangun Startup di BSD');
        $indexResponse->assertDontSee('Artikel Draft Rahasia');

        $detailResponse = $this->get('/blog/' . $published->slug);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Tips Sukses Membangun Startup di BSD');
        $detailResponse->assertSee('Isi lengkap panduan startup di kawasan Greenwich Business Park.');

        $published->refresh();
        $this->assertEquals(1, $published->views_count);

        // Guest cannot access draft article detail
        $draftResponse = $this->get('/blog/' . $draft->slug);
        $draftResponse->assertStatus(404);
    }

    public function test_guest_cannot_access_articles_admin()
    {
        $response = $this->get('/admin/articles');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_sidebar_contains_blog_management_menu()
    {
        $response = $this->actingAs($this->admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Kelola Artikel Blog');
        $response->assertSee(route('admin.articles.index'));
    }

    public function test_admin_can_crud_blog_articles()
    {
        Storage::fake('public');

        $cover = UploadedFile::fake()->image('article-cover.jpg', 1200, 675);

        // 1. Create
        $createResponse = $this->actingAs($this->admin)->post('/admin/articles', [
            'title' => 'Panduan Legalitas PT Perorangan 2026',
            'category' => 'Legalitas & PT',
            'author_name' => 'Tim Legal KonsulinSpace',
            'excerpt' => 'Ringkasan syarat PT perorangan terbaru.',
            'content' => "Paragraf pertama artikel.\n\nParagraf kedua artikel.",
            'image_file' => $cover,
            'status' => 'published',
            'is_featured' => 1,
            'meta_title' => 'SEO Legalitas PT Perorangan',
            'meta_keywords' => 'legalitas PT, virtual office BSD',
        ]);

        $createResponse->assertRedirect('/admin/articles');
        $createResponse->assertSessionHas('success');

        $article = Article::where('title', 'Panduan Legalitas PT Perorangan 2026')->first();
        $this->assertNotNull($article);
        $this->assertEquals('published', $article->status);
        $this->assertTrue($article->is_featured);
        Storage::disk('public')->assertExists($article->featured_image);

        // 2. Index
        $indexResponse = $this->actingAs($this->admin)->get('/admin/articles');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Panduan Legalitas PT Perorangan 2026');

        // 3. Edit & Update
        $editResponse = $this->actingAs($this->admin)->get('/admin/articles/' . $article->id . '/edit');
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Panduan Legalitas PT Perorangan 2026');

        $updateResponse = $this->actingAs($this->admin)->put('/admin/articles/' . $article->id, [
            'title' => 'Panduan Legalitas PT Perorangan 2026 Revisi',
            'slug' => $article->slug,
            'category' => 'Virtual Office',
            'content' => '<p>Konten artikel telah direvisi.</p>',
            'status' => 'draft',
        ]);

        $updateResponse->assertRedirect('/admin/articles');
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Panduan Legalitas PT Perorangan 2026 Revisi',
            'category' => 'Virtual Office',
            'status' => 'draft',
        ]);

        // 4. Delete
        $oldImage = $article->featured_image;
        $deleteResponse = $this->actingAs($this->admin)->delete('/admin/articles/' . $article->id);
        $deleteResponse->assertRedirect('/admin/articles');
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        Storage::disk('public')->assertMissing($oldImage);
    }

    public function test_hero_background_uses_random_product_images_from_database()
    {
        RoomMedia::query()->delete();
        Room::query()->delete();
        HeroSlide::query()->delete();

        $room = Room::create([
            'name' => 'Private Office Hero Test',
            'category' => 'private_office',
            'price_monthly' => 5000000,
            'status' => 'available',
        ]);

        RoomMedia::create([
            'room_id' => $room->id,
            'file_path' => 'https://example.com/product-hero-photo.jpg',
            'file_name' => 'product-hero-photo.jpg',
            'file_type' => 'image',
            'is_primary' => true,
            'order_position' => 0,
        ]);

        RoomMedia::create([
            'room_id' => $room->id,
            'file_path' => 'https://example.com/product-video.mp4',
            'file_name' => 'product-video.mp4',
            'file_type' => 'video',
            'is_primary' => false,
            'order_position' => 1,
        ]);

        HeroSlide::create([
            'title' => 'Hero Slide Static',
            'slide_type' => 'with_text',
            'image_path' => 'https://example.com/static-hero-should-be-replaced.jpg',
            'status' => 'active',
            'order_position' => 1,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('https://example.com/product-hero-photo.jpg', false);
        $response->assertDontSee('https://example.com/static-hero-should-be-replaced.jpg', false);
        $response->assertDontSee('https://example.com/product-video.mp4', false);
    }

    public function test_hero_fallback_uses_product_image_when_no_hero_slides_exist()
    {
        RoomMedia::query()->delete();
        Room::query()->delete();
        HeroSlide::query()->delete();

        $room = Room::create([
            'name' => 'Meeting Room Hero Fallback',
            'category' => 'meeting_room',
            'price_hourly' => 200000,
            'status' => 'available',
        ]);

        RoomMedia::create([
            'room_id' => $room->id,
            'file_path' => 'https://example.com/fallback-product-photo.jpg',
            'file_name' => 'fallback-product-photo.jpg',
            'file_type' => 'image',
            'is_primary' => true,
            'order_position' => 0,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('https://example.com/fallback-product-photo.jpg', false);
    }

    public function test_global_font_uses_geist_instead_of_outfit()
    {
        $publicResponse = $this->get('/');
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('family=Geist:', false);
        $publicResponse->assertSee("font-family: 'Geist'", false);
        $publicResponse->assertDontSee('Outfit');

        $loginResponse = $this->get('/admin/login');
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('family=Geist:', false);
        $loginResponse->assertDontSee('Outfit');

        $adminResponse = $this->actingAs($this->admin)->get('/admin');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('family=Geist:', false);
        $adminResponse->assertDontSee('Outfit');
    }

    public function test_legal_bundling_cards_show_mulai_dari_above_price_and_ppn_note_below_price()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        // Only the 2 bundling legal packages (CV + VO and PT + VO) should have 'Mulai dari'
        $this->assertSame(2, substr_count($content, '>Mulai dari<'));
        $response->assertSee('flex flex-col items-start gap-2', false);

        // Ensure 'Mulai dari' appears after the Bundling Legalitas Usaha section heading
        $posBundlingSection = strpos($content, 'Bundling Legalitas Usaha');
        $posFirstMulaiDari = strpos($content, '>Mulai dari<');
        $this->assertNotFalse($posBundlingSection);
        $this->assertNotFalse($posFirstMulaiDari);
        $this->assertGreaterThan($posBundlingSection, $posFirstMulaiDari);

        // Ensure 'Mulai dari' appears above 'Rp 4.900.000' and 'exclude PPn' appears below it
        $posCvPrice = strpos($content, 'Rp 4.900.000');
        $posCvExcludePpn = strpos($content, 'exclude PPn', $posCvPrice);
        $this->assertNotFalse($posCvPrice);
        $this->assertNotFalse($posCvExcludePpn);
        $this->assertLessThan($posCvPrice, $posFirstMulaiDari);
        $this->assertGreaterThan($posCvPrice, $posCvExcludePpn);
    }

    public function test_virtual_office_cards_show_per_tahun_below_price_only_for_non_bundling_packages()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        // Only the 3 Paket Virtual Office cards (Virtual Office, VO Gold, VO Platinum) should show 'per tahun'
        $this->assertSame(3, substr_count($content, '>per tahun<'));

        // Ensure 'per tahun' appears below the price and above the PPN note, and before the Bundling section
        $posVoPrice = strpos($content, 'Rp 2.600.000');
        $posPerTahun = strpos($content, '>per tahun<', $posVoPrice);
        $posVoExcludePpn = strpos($content, 'exclude PPn', $posVoPrice);
        $posBundlingSection = strpos($content, 'Bundling Legalitas Usaha');

        $this->assertNotFalse($posVoPrice);
        $this->assertNotFalse($posPerTahun);
        $this->assertNotFalse($posVoExcludePpn);
        $this->assertNotFalse($posBundlingSection);

        $this->assertGreaterThan($posVoPrice, $posPerTahun);
        $this->assertLessThan($posVoExcludePpn, $posPerTahun);
        $this->assertLessThan($posBundlingSection, $posPerTahun);
    }

    public function test_vo_platinum_card_shows_plus_2_bulan_gratis_below_price_only_for_platinum()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        $this->assertSame(1, substr_count($content, '>+ 2 Bulan Gratis<'));

        $posPlatinumTitle = strpos($content, 'VO Platinum');
        $posPlatinumPrice = strpos($content, 'Rp 5.000.000', $posPlatinumTitle);
        $posPerTahun = strpos($content, '>per tahun<', $posPlatinumPrice);
        $posBonus = strpos($content, '>+ 2 Bulan Gratis<');
        $posIncPpn = strpos($content, 'inc PPN', $posPlatinumPrice);
        $posBundlingSection = strpos($content, 'Bundling Legalitas Usaha');

        $this->assertNotFalse($posPlatinumTitle);
        $this->assertNotFalse($posPlatinumPrice);
        $this->assertNotFalse($posPerTahun);
        $this->assertNotFalse($posBonus);
        $this->assertNotFalse($posIncPpn);
        $this->assertNotFalse($posBundlingSection);

        $this->assertGreaterThan($posPlatinumPrice, $posBonus);
        $this->assertGreaterThan($posPerTahun, $posBonus);
        $this->assertLessThan($posIncPpn, $posBonus);
        $this->assertLessThan($posBundlingSection, $posBonus);
    }

    public function test_product_feature_points_use_uniform_regular_font_without_bold()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $response->assertSee('<span class="font-normal">Meeting Room Facility 4 hours/month</span>', false);
        $response->assertSee('<span class="font-normal">PT. Address &amp; Mail</span>', false);
        $response->assertSee('<span class="font-normal">Akta Notaris &amp; SK Kemenkumham Pendirian PT</span>', false);
        $response->assertDontSee('<span class="text-slate-900 font-bold">', false);
        $response->assertDontSee('<span class="font-medium">Layanan Resepsionis', false);

        $room = Room::create([
            'name' => 'Regular Font Room',
            'category' => 'private_office',
            'price_monthly' => 5000000,
            'amenities' => ['WiFi High-Speed 300 Mbps', 'Akses 24 Jam'],
            'status' => 'available',
        ]);

        $roomResponse = $this->get('/rooms/' . $room->slug);
        $roomResponse->assertStatus(200);
        $roomResponse->assertSee('<span class="font-normal">WiFi High-Speed 300 Mbps</span>', false);
        $roomResponse->assertSee('<span class="font-normal">Akses 24 Jam</span>', false);
    }

    public function test_landing_page_displays_active_popup_with_1_second_delay_and_link()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('id="landingPopupDialog"', false);
        $response->assertSee('id="landingPopupLink"', false);
        $response->assertSee('href="#virtual-office"', false);
        $response->assertSee('Promo Spesial BSD');
        $response->assertSee('Paket Virtual Office &amp; Private Office Siap Pakai', false);
        $response->assertSee('popupDialog.showModal();', false);
        $response->assertSee('}, 1000);', false);
    }

    public function test_admin_can_update_and_toggle_landing_popup_content_and_link()
    {
        Storage::fake('public');

        $editResponse = $this->actingAs($this->admin)->get('/admin/popup');
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Popup Landing Page');

        $badLinkResponse = $this->actingAs($this->admin)->put('/admin/popup', [
            'status' => 'active',
            'title' => 'Test Invalid Link',
            'link_url' => 'javascript:alert(1)',
        ]);
        $badLinkResponse->assertSessionHasErrors(['link_url']);

        $uploadedImage = UploadedFile::fake()->image('promo-popup.jpg', 800, 500);

        $updateResponse = $this->actingAs($this->admin)->put('/admin/popup', [
            'status' => 'active',
            'badge_text' => 'Diskon Tahun Baru',
            'title' => 'Promo Sewa Private Office BSD',
            'description' => 'Gratis setup dan meeting room 10 jam/bulan untuk pendaftar bulan ini.',
            'image_file' => $uploadedImage,
            'link_url' => 'https://wa.me/6285183440300?text=Halo%20Promo',
            'cta_text' => 'Klaim Promo Sekarang',
        ]);

        $updateResponse->assertRedirect('/admin/popup');
        $updateResponse->assertSessionHas('success');

        $popup = LandingPopup::first();
        $this->assertNotNull($popup);
        $this->assertEquals('Diskon Tahun Baru', $popup->badge_text);
        $this->assertEquals('Promo Sewa Private Office BSD', $popup->title);
        $this->assertEquals('https://wa.me/6285183440300?text=Halo%20Promo', $popup->link_url);
        $this->assertEquals('Klaim Promo Sekarang', $popup->cta_text);
        $this->assertEquals('active', $popup->status);
        Storage::disk('public')->assertExists($popup->image_path);

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Diskon Tahun Baru');
        $homeResponse->assertSee('Promo Sewa Private Office BSD');
        $homeResponse->assertSee('https://wa.me/6285183440300?text=Halo%20Promo', false);
        $homeResponse->assertSee('Klaim Promo Sekarang');
        $homeResponse->assertSee('data-cta-label="landing_popup"', false);

        // Disable popup and verify it no longer renders on landing page
        $disableResponse = $this->actingAs($this->admin)->put('/admin/popup', [
            'status' => 'inactive',
            'badge_text' => 'Diskon Tahun Baru',
            'title' => 'Promo Sewa Private Office BSD',
            'description' => 'Gratis setup.',
            'link_url' => 'https://wa.me/6285183440300',
            'cta_text' => 'Klaim Promo Sekarang',
        ]);
        $disableResponse->assertRedirect('/admin/popup');

        $homeDisabled = $this->get('/');
        $homeDisabled->assertStatus(200);
        $homeDisabled->assertDontSee('id="landingPopupDialog"', false);
    }

    public function test_landing_page_popup_uses_4_by_2_image_and_zero_border_radius()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        $start = strpos($content, '<dialog id="landingPopupDialog"');
        $end = strpos($content, '</dialog>', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);

        $dialogHtml = substr($content, $start, $end - $start + 9);
        $this->assertStringContainsString('aspect-[4/2]', $dialogHtml);
        $this->assertStringContainsString('data-lenis-prevent', $dialogHtml);
        $this->assertStringNotContainsString('aspect-square', $dialogHtml);
        $this->assertStringNotContainsString('aspect-[16/10]', $dialogHtml);
        $this->assertStringContainsString('rounded-none', $dialogHtml);
        $this->assertDoesNotMatchRegularExpression('/\brounded-(?!none\b)[a-z0-9\[\]-]+/', $dialogHtml);
    }

    public function test_admin_popup_remove_image_clears_image_even_when_url_input_present_and_file_upload_overrides_url()
    {
        Storage::fake('public');

        $uploadedImage = UploadedFile::fake()->image('promo-square.png', 1000, 1000);

        $uploadResponse = $this->actingAs($this->admin)->put('/admin/popup', [
            'status' => 'active',
            'title' => 'Promo 1:1',
            'image_file' => $uploadedImage,
            'image_url_input' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
        ]);

        $uploadResponse->assertRedirect('/admin/popup');
        $uploadResponse->assertSessionHas('success');

        $popup = LandingPopup::first();
        $this->assertNotNull($popup);
        $this->assertStringStartsWith('popups/', $popup->image_path);
        Storage::disk('public')->assertExists($popup->image_path);
        $this->assertStringContainsString('/storage/' . $popup->image_path, $popup->image_url);

        $removeResponse = $this->actingAs($this->admin)->put('/admin/popup', [
            'status' => 'active',
            'title' => 'Promo Tanpa Gambar',
            'remove_image' => '1',
            'image_url_input' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
        ]);

        $removeResponse->assertRedirect('/admin/popup');
        $removeResponse->assertSessionHas('success');

        $popup->refresh();
        $this->assertNull($popup->image_path);
    }

    public function test_admin_popup_description_uses_rich_text_editor_and_renders_sanitized_styling()
    {
        $editResponse = $this->actingAs($this->admin)->get('/admin/popup');
        $editResponse->assertStatus(200);
        $editResponse->assertSee('id="popupDescriptionEditor"', false);
        $editResponse->assertSee('popup-editor', false);

        $updateResponse = $this->actingAs($this->admin)->put('/admin/popup', [
            'status' => 'active',
            'title' => 'Promo Rich Text',
            'description' => '<p class="ql-align-center"><span class="ql-badge-blue arbitrary-class">PROMO TERBATAS</span> <strong style="color: rgb(3, 83, 164);">Diskon 20%</strong> <em onclick="alert(1)">khusus bulan ini</em><script>alert(1)</script></p><ul><li>Gratis 2 bulan</li></ul>',
            'link_url' => '#virtual-office',
            'cta_text' => 'Ambil Promo',
        ]);

        $updateResponse->assertRedirect('/admin/popup');
        $updateResponse->assertSessionHas('success');

        $popup = LandingPopup::first();
        $this->assertNotNull($popup);
        $this->assertStringNotContainsString('<script>', $popup->description);
        $this->assertStringNotContainsString('onclick', $popup->description);
        $this->assertStringNotContainsString('arbitrary-class', $popup->description);
        $this->assertStringContainsString('class="ql-align-center"', $popup->description);
        $this->assertStringContainsString('class="ql-badge-blue"', $popup->description);
        $this->assertStringContainsString('style="color: rgb(3, 83, 164)"', $popup->description);
        $this->assertStringContainsString('<ul><li>Gratis 2 bulan</li></ul>', $popup->description);

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('popup-rich-content', false);
        $homeResponse->assertSee('<span class="ql-badge-blue">PROMO TERBATAS</span>', false);
        $homeResponse->assertSee('<strong style="color: rgb(3, 83, 164)">Diskon 20%</strong>', false);
        $homeResponse->assertSee('<ul><li>Gratis 2 bulan</li></ul>', false);
        $homeResponse->assertDontSee('<script>alert(1)</script>', false);

        // Empty Quill markup normalizes description to null
        $clearResponse = $this->actingAs($this->admin)->put('/admin/popup', [
            'status' => 'active',
            'title' => 'Promo Tanpa Deskripsi',
            'description' => '<p><br></p>',
            'link_url' => '#virtual-office',
        ]);
        $clearResponse->assertRedirect('/admin/popup');

        $popup->refresh();
        $this->assertNull($popup->description);
        $this->assertFalse($popup->has_description);
    }

    public function test_all_pages_apply_logo_matching_navy_and_gold_accents()
    {
        $room = Room::create([
            'name' => 'Navy Gold Suite',
            'category' => 'private_office',
            'price_monthly' => 5500000,
            'status' => 'available',
        ]);
        $article = Article::create([
            'title' => 'Panduan Bisnis Navy Gold',
            'category' => 'Tips Bisnis',
            'content' => '<p>Konten artikel.</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $publicPages = [
            '/',
            '/rooms',
            '/rooms/' . $room->slug,
            '/blog',
            '/blog/' . $article->slug,
            '/kontak',
        ];

        foreach ($publicPages as $url) {
            $res = $this->get($url);
            $res->assertStatus(200);
            $res->assertSee('#050820', false);
            $res->assertSee('#001845', false);
            $res->assertSee('#d49f4a', false);
        }

        $loginRes = $this->get('/admin/login');
        $loginRes->assertStatus(200);
        $loginRes->assertSee('#050820', false);
        $loginRes->assertSee('#d49f4a', false);

        $adminPages = [
            '/admin',
            '/admin/rooms',
            '/admin/virtual-offices',
            '/admin/hero-slides',
            '/admin/popup',
            '/admin/articles',
            '/admin/inquiries',
            '/admin/profile',
        ];

        foreach ($adminPages as $url) {
            $res = $this->actingAs($this->admin)->get($url);
            $res->assertStatus(200);
            $res->assertSee('#050820', false);
            $res->assertSee('#d49f4a', false);
        }
    }
}
