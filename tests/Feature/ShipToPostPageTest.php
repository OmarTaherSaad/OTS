<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Controllers\ShipToPostController;
use Tests\TestCase;

class ShipToPostPageTest extends TestCase
{
    /** @return array<string, mixed> */
    private function content(): array
    {
        return require resource_path('content/ship-to-post.php');
    }

    public function test_page_renders_status_and_newest_log_entry(): void
    {
        $content = $this->content();

        $response = $this->get(route('projects.ship-to-post'));

        $response->assertOk();
        $response->assertSee($content['status']);
        $response->assertSee($content['log'][0]['title']);
    }

    public function test_section_with_false_flag_is_not_rendered(): void
    {
        $this->assertFalse($this->content()['show']['how_it_works']);

        $this->get(route('projects.ship-to-post'))
            ->assertOk()
            ->assertDontSee('How it works');
    }

    public function test_missing_required_key_throws_descriptive_exception(): void
    {
        $content = $this->content();
        unset($content['milestones']);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('milestones');

        ShipToPostController::assertValid($content);
    }
}
