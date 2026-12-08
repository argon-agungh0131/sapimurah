<?php

namespace Tests\Feature;

use Tests\TestCase;

class StorefrontTest extends TestCase
{
    public function test_home_page_renders_static_cattle_catalog(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sapi Murah');
        $response->assertSee('Sapi Peranakan Ongole (PO)');
        $response->assertSee('Sapi Limousin Kelas A');
        $response->assertSee('Kalkulator Patungan Qurban');
    }

    public function test_cattle_detail_page_renders_and_returns_404_for_unknown_slug(): void
    {
        $this->get('/sapi/sapi-po-ongole-standar-320')
            ->assertStatus(200)
            ->assertSee('Sapi Peranakan Ongole (PO)')
            ->assertSee('310 - 345 kg');

        $this->get('/sapi/slug-tidak-ada')->assertStatus(404);
    }

    public function test_syarat_qurban_page_renders(): void
    {
        $this->get('/syarat-qurban')
            ->assertStatus(200)
            ->assertSee('Syarat Sah Qurban Sapi');
    }

    public function test_order_preview_validates_and_calculates_total_from_static_config(): void
    {
        $invalid = $this->postJson('/pesan', [
            'customer_name' => '',
            'customer_phone' => '123',
        ]);

        $invalid->assertStatus(422)
            ->assertJsonValidationErrors(['customer_name', 'customer_phone', 'items']);

        $valid = $this->postJson('/pesan', [
            'customer_name' => 'Ahmad Fauzi',
            'customer_phone' => '081234567890',
            'delivery_zone' => 'Kabupaten Bogor, Karawang, Cikarang',
            'delivery_slot' => 'H-2 Idul Adha',
            'delivery_address' => 'Masjid Al-Ikhlas Jl. Merdeka No. 12 Cikarang',
            'shahibul_names' => 'Ahmad, Budi, Candra',
            'items' => [
                ['id' => 'SM-PO-320', 'qty' => 1],
            ],
        ]);

        $valid->assertStatus(200)
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('receipt.subtotal', 23500000)
            ->assertJsonPath('receipt.shipping_fee', 350000)
            ->assertJsonPath('receipt.grand_total', 23850000);
    }
}
