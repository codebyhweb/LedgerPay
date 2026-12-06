<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_sitemap_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/about',
            '/products',
            '/products/wallet',
            '/wallet',
            '/products/bills',
            '/bills',
            '/products/transfers',
            '/transfers',
            '/security',
            '/privacy',
            '/terms',
            '/fees',
            '/compliance',
            '/help',
            '/contact',
            '/faqs',
            '/report-issue',
            '/careers',
            '/partnerships',
            '/blog',
            '/blog/introducing-ledgerpay-everyday-money-calm',
            '/download',
            '/referral',
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_contact_form_submission(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'subject' => 'Partnership Inquiry',
            'message' => 'Hello from automated test',
        ]);

        $response->assertSessionHas('success');
    }

    public function test_report_issue_submission(): void
    {
        $response = $this->post('/report-issue', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '08035550142',
            'transaction_ref' => 'PT-1234-5678',
            'transaction_type' => 'Bank Transfer (Outbound)',
            'amount' => 15000.00,
            'description' => 'Test dispute complaint description',
        ]);

        $response->assertSessionHas('ticket_success');
    }
}
