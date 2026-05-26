<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $response = $this->get('/admin/reports');
        $response->assertRedirect('/login');

        $responsePrint = $this->get('/admin/reports/print');
        $responsePrint->assertRedirect('/login');
    }

    public function test_admin_can_access_admin_reports_and_print(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/reports');
        $response->assertStatus(200);

        $responsePrint = $this->actingAs($admin)->get('/admin/reports/print?type=sales');
        $responsePrint->assertStatus(200);
        $responsePrint->assertSee('Laporan Riwayat Penjualan');
    }

    public function test_kasir_can_access_kasir_reports_and_print(): void
    {
        $kasir = User::factory()->create([
            'role' => 'kasir',
        ]);

        $response = $this->actingAs($kasir)->get('/kasir/reports');
        $response->assertStatus(200);

        $responsePrint = $this->actingAs($kasir)->get('/kasir/reports/print?type=sales');
        $responsePrint->assertStatus(200);
        $responsePrint->assertSee('Laporan Riwayat Penjualan');
    }

    public function test_low_stock_notification_is_shown_when_stock_is_low(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $product = \App\Models\Product::create([
            'name' => 'Sandal Keren A',
            'price' => 150000,
        ]);
        $product->sizes()->create([
            'size' => '42',
            'stock' => 5,
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Peringatan: Stok Menipis!');
        $response->assertSee('Sandal Keren A');
        $response->assertSee('42');
    }

    public function test_low_stock_notification_is_not_shown_when_stock_is_sufficient(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $product = \App\Models\Product::create([
            'name' => 'Sandal Keren B',
            'price' => 150000,
        ]);
        $product->sizes()->create([
            'size' => '42',
            'stock' => 6,
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertDontSee('Peringatan: Stok Menipis!');
    }
}
