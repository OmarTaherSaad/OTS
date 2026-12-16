<?php

return [
    'profile_url' => env('LINKEDIN_PROFILE_URL', 'https://www.linkedin.com/in/omartahersaad/'),

    'cache_ttl' => (int) env('LINKEDIN_CACHE_TTL', 86400),

    'cache_path' => storage_path('app/linkedin/experience.json'),

    'seed_path' => resource_path('data/linkedin-profile.json'),

    'export_path' => storage_path('app/linkedin/export/Positions.json'),

    // Optional: path to an extracted LinkedIn data archive folder containing
    // Positions.json and Education.json from linkedin.com/settings/data-privacy
    'export_dir' => env('LINKEDIN_EXPORT_DIR'),

    /*
    | Curated copy keyed by "{company-slug}|{role-slug}" then "{company-slug}".
    | LinkedIn scrapes often omit descriptions; these fill gaps after sync.
    */
    'enrichments' => [
        'toters|senior-software-engineer-backend' => [
            'role' => 'Senior Software Engineer (Backend)',
            'company' => 'Toters Delivery',
            'period' => 'Jun 2026 – Present',
            'location' => 'Lebanon',
            'logo' => 'toters',
            'highlights' => [
                'Own the retail commission rules engine end-to-end, from domain design to production, as a DDD module inside the Laravel codebase.',
                'Introduced SonarCloud quality and security gates on every backend pull request, so new code is checked for bugs, vulnerabilities and coverage before merge.',
                'Cut CI pipeline time by 20% and made shared test environments more stable for the backend team.',
            ],
            'tags' => ['Laravel', 'DDD', 'SonarCloud', 'CI/CD'],
        ],
        'karat|expert-interview-engineer' => [
            'role' => 'Expert Interview Engineer',
            'company' => 'Karat',
            'period' => 'Sep 2025 – Present',
            'location' => 'United States',
            'logo' => 'karat',
            'highlights' => [
                'Conducted 200+ structured technical interviews for Karat\'s client companies, assessing algorithms, systems thinking and code quality against calibrated rubrics.',
                'Write consistent, evidence-based hiring recommendations that client engineering teams use to make interview decisions.',
            ],
            'tags' => ['Algorithms', 'Systems Design', 'Code Quality'],
        ],
        'foodics|senior-software-engineer-backend' => [
            'role' => 'Senior Software Engineer (Backend)',
            'company' => 'Foodics',
            'period' => 'Sep 2024 – Jun 2026',
            'location' => 'Cairo, Egypt',
            'logo' => 'foodics',
            'highlights' => [
                'Built backend services for a high-traffic, multi-tenant restaurant and retail platform across MENA.',
                'Led the shift to a modular monolith with clear domain boundaries, documenting key decisions as ADRs.',
                'Applied DDD and TDD in core domains, lowering regression risk and making releases more predictable.',
                'Resolved production issues with Sentry and Datadog; shipped features end-to-end with cross-functional teams.',
            ],
            'tags' => ['Laravel', 'DDD', 'TDD', 'Modular Monolith', 'Multi-tenant'],
        ],
        'rasmal|software-engineer-backend' => [
            'role' => 'Software Engineer (Backend)',
            'company' => 'RasMal',
            'period' => 'Mar 2024 – Sep 2024',
            'location' => 'Saudi Arabia',
            'logo' => 'rasmal',
            'highlights' => [
                'Developed backend services in Yii2 for Pentugram, an investment platform of three connected sub-platforms used by investors and venture capital firms.',
                'Built deal-flow management features that gave investors better visibility of each deal across its lifecycle.',
                'Hardened the data import and export pipelines for investment and portfolio data, making ingestion and reporting more reliable.',
            ],
            'tags' => ['Yii2', 'InvestTech', 'Data Pipelines'],
        ],
        'stryve|software-engineer-full-stack' => [
            'role' => 'Software Engineer (Full Stack)',
            'company' => 'Stryve',
            'period' => 'Jan 2022 – Mar 2024',
            'location' => 'Cairo, Egypt',
            'logo' => 'stryve',
            'highlights' => [
                'Built a mobile digital wallet linked to a physical payment card, used for money transfers and B2B invoice collection in Egypt.',
                'Built web portals for bank agents, Stryve agents and the other parties involved in client approval, plus supplier portals for managing invoices with detailed reports.',
                'Delivered services that passed PCI-DSS compliance and received Central Bank of Egypt approval.',
                'Contributed to infrastructure that processed EGP 1B+ in B2B invoices for 1,500+ SMEs and 10+ enterprise suppliers.',
            ],
            'tags' => ['FinTech', 'PCI-DSS', 'Payments', 'Laravel'],
        ],
        'stemless|software-engineer-backend' => [
            'role' => 'Software Engineer (Backend)',
            'company' => 'Stemless Co',
            'period' => 'Aug 2021 – May 2022',
            'location' => 'Portland, Oregon, United States',
            'logo' => 'stemless',
            'highlights' => [
                'Implemented payments, SMS notifications and a loyalty program module in Laravel.',
                'Kept unit test coverage above 90% on all features delivered.',
                'Redesigned the database schema to remove redundancy, improving query performance and data integrity.',
            ],
            'tags' => ['Laravel', 'PHPUnit', 'Twilio', 'Payments'],
        ],
        'agecs|full-stack-engineer' => [
            'role' => 'Full Stack Engineer',
            'company' => 'AGECS',
            'period' => 'Nov 2019 – Jul 2021',
            'location' => 'Cairo, Egypt',
            'logo' => 'agecs',
            'highlights' => [
                'Built the AGECS Solutions platform from scratch with Laravel and Vue.js.',
                'Designed a payment and product registration gateway integrated with Fawry and Stripe.',
                'Integrated AGECS with several partner companies through APIs and shipped 4 internal desktop applications in C#.',
            ],
            'tags' => ['Laravel', 'Vue.js', 'C#', 'Stripe', 'Fawry'],
        ],
    ],

    'education_fallback' => [
        'degree' => 'B.Sc. in Computer and Systems Engineering — Computer Engineering',
        'university' => 'Faculty of Engineering, Ain Shams University',
        'location' => 'Cairo, Egypt',
        'duration' => '2015 – 2020',
        'project' => 'Graduation Project: Gesture Recognition Using Machine Learning — a deep-learning mouse-replacement system using computer vision. Supervised by Dr. Ashraf Salem and Dr. Khaled Salah (Siemens EDA).',
    ],
];
