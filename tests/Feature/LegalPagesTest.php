<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_legal_pages_render_with_store_brand(): void
    {
        foreach (['/refund-policy', '/privacy-policy', '/terms-and-conditions'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee(config('app.name'))
                ->assertDontSee('Supplement Factory');
        }
    }

    public function test_short_urls_redirect(): void
    {
        $this->get('/terms')->assertRedirect('/terms-and-conditions');
        $this->get('/return-policy')->assertRedirect('/refund-policy');
    }

    public function test_footer_links_to_all_policies(): void
    {
        $this->get('/refund-policy')
            ->assertSee(route('privacy-policy'))
            ->assertSee(route('terms'));
    }

    public function test_checkout_requires_accepting_terms(): void
    {
        $this->post('/checkout', [])->assertSessionHasErrors('accept_terms');
    }
}
