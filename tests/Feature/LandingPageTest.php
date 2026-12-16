<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    private function landing(): string
    {
        config(['app.landing_v2' => true]);

        $response = $this->get('/');
        $response->assertStatus(200);

        return $response->getContent();
    }

    public function test_pricing_ctas_put_the_query_before_the_hash(): void
    {
        $html = $this->landing();

        $this->assertMatchesRegularExpression('/href="\?subject=Pricing\+[^"#]+#contact"/', $html);
        $this->assertStringNotContainsString('#contact?', $html);
    }

    public function test_project_images_clear_onload_before_swapping_src(): void
    {
        $html = $this->landing();

        $this->assertStringContainsString('onload="this.onload=null;this.src=this.dataset.full"', $html);
        $this->assertStringNotContainsString('onload="this.src=this.dataset.full"', $html);
    }

    public function test_typewriter_has_static_sr_only_text_and_hides_animation(): void
    {
        $html = $this->landing();

        $this->assertMatchesRegularExpression('/<span class="sr-only">Senior Backend Engineer, Laravel Architect[^<]*<\/span>/', $html);
        $this->assertStringContainsString('<span aria-hidden="true" x-text="text">', $html);
    }

    public function test_copy_is_consistent(): void
    {
        $html = $this->landing();

        $this->assertStringNotContainsString('More than 7 years', $html);
        $this->assertSame(1, substr_count($html, 'within 24 hours on business days'));
    }
}
