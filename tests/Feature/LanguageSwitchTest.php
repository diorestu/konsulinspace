<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_switch_language_to_english_and_indonesian(): void
    {
        $response = $this->from('/')->get(route('lang.switch', 'en'));
        $response->assertRedirect('/');
        $response->assertSessionHas('locale', 'en');

        $homeEn = $this->withSession(['locale' => 'en'])->get('/');
        $homeEn->assertOk();
        $homeEn->assertSee('Home');
        $homeEn->assertSee('Contact');
        $homeEn->assertSee('Book a Room');
        $homeEn->assertSee('Our Services');
        $homeEn->assertSee('Most Popular Rooms');
        $homeEn->assertSee('Frequently Asked Questions');
        $homeEn->assertSee('>EN<', false);

        $responseId = $this->from('/')->get(route('lang.switch', 'id'));
        $responseId->assertRedirect('/');
        $responseId->assertSessionHas('locale', 'id');

        $homeId = $this->withSession(['locale' => 'id'])->get('/');
        $homeId->assertOk();
        $homeId->assertSee('Beranda');
        $homeId->assertSee('Kontak');
        $homeId->assertSee('Pesan Ruangan');
        $homeId->assertSee('Layanan Kami');
        $homeId->assertSee('Pilihan Ruangan Terpopuler');
        $homeId->assertSee('Pertanyaan Umum');
        $homeId->assertSee('>ID<', false);
    }

    public function test_unsupported_locale_is_ignored(): void
    {
        $response = $this->withSession(['locale' => 'id'])
            ->from('/')
            ->get(route('lang.switch', 'fr'));

        $response->assertRedirect('/');
        $response->assertSessionHas('locale', 'id');
    }
}
