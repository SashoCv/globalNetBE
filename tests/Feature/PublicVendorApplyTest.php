<?php

namespace Tests\Feature;

use App\Models\ShopVendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicVendorApplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_apply_with_website_without_scheme(): void
    {
        Mail::fake();

        $this->postJson('/api/public/shop-vendors', [
            'name' => 'Тест Фирма ДООЕЛ',
            'edb' => 'MK4000000000000',
            'contact_person' => 'Тест Лице',
            'email' => 'apply-test@example.com',
            'phone' => '070000000',
            'city' => 'Скопје',
            'address' => 'ул. Тестова бр. 1',
            'website' => 'primer.mk/shop',
            'description' => 'Опис на дејноста.',
            'has_delivery' => false,
            'category_ids' => [],
        ])->assertCreated();

        $vendor = ShopVendor::where('email', 'apply-test@example.com')->firstOrFail();
        $this->assertSame('https://primer.mk/shop', $vendor->website);
        $this->assertFalse($vendor->has_delivery);
        $this->assertSame('pending', $vendor->status);
    }

    public function test_has_delivery_is_saved(): void
    {
        Mail::fake();

        $this->postJson('/api/public/shop-vendors', [
            'name' => 'Firma',
            'email' => 'delivery-test@example.com',
            'description' => 'Opis',
            'has_delivery' => true,
        ])->assertCreated();

        $this->assertTrue(ShopVendor::where('email', 'delivery-test@example.com')->value('has_delivery'));
    }
}
