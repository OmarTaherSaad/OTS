<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use RuntimeException;

class ShipToPostController extends Controller
{
    private const REQUIRED_KEYS = ['status', 'show', 'milestones', 'log', 'linkedin_url'];

    public function __invoke(): View
    {
        /** @var array<string, mixed> $content */
        $content = require resource_path('content/ship-to-post.php');

        self::assertValid($content);

        return view('projects.ship-to-post', ['content' => $content]);
    }

    /**
     * @param  array<string, mixed>  $content
     *
     * @throws RuntimeException when a required key is missing
     */
    public static function assertValid(array $content): void
    {
        $missing = array_diff(self::REQUIRED_KEYS, array_keys($content));

        if ($missing !== []) {
            throw new RuntimeException(
                'resources/content/ship-to-post.php is missing required key(s): '.implode(', ', $missing)
            );
        }
    }
}
