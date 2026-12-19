<?php

declare(strict_types=1);

return [
    'status' => 'Planning and scoping',
    'repo_url' => null,
    'linkedin_url' => 'https://www.linkedin.com/in/omartahersaad',
    'demo_image' => null,

    'show' => [
        'how_it_works' => false,
        'demo' => false,
        'stack' => false,
    ],

    'milestones' => [
        ['title' => 'Plan and scope the MVP', 'done' => true],
        ['title' => 'GitHub webhooks and job queue', 'done' => false],
        ['title' => 'First draft lands in Buffer Ideas', 'done' => false],
        ['title' => 'Weekly digest, tests and public README', 'done' => false],
    ],

    // Newest first. One entry per weekly LinkedIn post.
    'log' => [
        [
            'date' => '2026-12-22',
            'title' => "Why I'm building Ship-to-post",
            'summary' => 'I started creating content, went back to Buffer, and found the gap between shipping code and posting about it.',
            'url' => null,
        ],
    ],
];
