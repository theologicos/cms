<?php

declare(strict_types=1);

/**
 * Portfolio CMS content seed.
 *
 * This is a clean content reseed: content tables (pages, projects, articles,
 * experiences, education, skills, categories, tags, content_tags, social_links
 * and settings) are cleared and repopulated. The media library and any extra
 * users are preserved. The initial administrator is upserted from ADMIN_* env
 * values in .env.
 *
 * Usage:
 *   php database/seeds/seed.php
 */

require dirname(__DIR__, 2) . '/app/bootstrap.php';

use App\Core\Database;
use App\Core\Env;
use App\Models\Setting;

$pdo = Database::connection();

// ---------------------------------------------------------------------------
// Guard: schema must exist
// ---------------------------------------------------------------------------
try {
    Database::fetch('SELECT 1 FROM settings LIMIT 1');
} catch (Throwable $e) {
    fwrite(STDERR, "Schema not found. Import database/migrations/001_create_schema.sql first.\n");
    exit(1);
}

// ---------------------------------------------------------------------------
// Clean content tables (keep media and users)
// ---------------------------------------------------------------------------
$contentTables = [
    'content_tags',
    'projects',
    'articles',
    'experiences',
    'education',
    'skills',
    'pages',
    'categories',
    'tags',
    'social_links',
    'settings',
];

$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
foreach ($contentTables as $table) {
    $pdo->exec('TRUNCATE TABLE `' . $table . '`');
}
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

// ---------------------------------------------------------------------------
// Seed administrator from environment
// ---------------------------------------------------------------------------
$adminName = trim((string) Env::get('ADMIN_NAME', 'Theodore V. Adanza'));
$adminEmail = strtolower(trim((string) Env::get('ADMIN_EMAIL', 'admin@theologicos.local')));
$adminPassword = (string) Env::get('ADMIN_PASSWORD', '');

if ($adminEmail === '' || filter_var($adminEmail, FILTER_VALIDATE_EMAIL) === false) {
    fwrite(STDERR, "ADMIN_EMAIL must be set to a valid email address in .env.\n");
    exit(1);
}
if ($adminPassword === '') {
    fwrite(STDERR, "ADMIN_PASSWORD must be set in .env before seeding.\n");
    exit(1);
}
if (strlen($adminPassword) < 8) {
    fwrite(STDERR, "ADMIN_PASSWORD must be at least 8 characters long.\n");
    exit(1);
}

$existingAdmin = Database::fetch('SELECT id FROM users WHERE email = ?', [$adminEmail]);
if ($existingAdmin !== null) {
    Database::update('users', [
        'name' => $adminName,
        'password_hash' => password_hash($adminPassword, PASSWORD_DEFAULT),
        'role' => 'admin',
    ], 'id = :id', ['id' => (int) $existingAdmin['id']]);
} else {
    Database::insert('users', [
        'name' => $adminName,
        'email' => $adminEmail,
        'password_hash' => password_hash($adminPassword, PASSWORD_DEFAULT),
        'role' => 'admin',
    ]);
}

// Optional editor account: only created when both values are supplied.
$editorEmail = strtolower(trim((string) Env::get('SEED_EDITOR_EMAIL', '')));
$editorPassword = (string) Env::get('SEED_EDITOR_PASSWORD', '');
if ($editorEmail !== '' && $editorPassword !== '' && filter_var($editorEmail, FILTER_VALIDATE_EMAIL) !== false) {
    $existingEditor = Database::fetch('SELECT id FROM users WHERE email = ?', [$editorEmail]);
    if ($existingEditor === null && strlen($editorPassword) >= 8) {
        Database::insert('users', [
            'name' => trim((string) Env::get('SEED_EDITOR_NAME', 'Editor')),
            'email' => $editorEmail,
            'password_hash' => password_hash($editorPassword, PASSWORD_DEFAULT),
            'role' => 'editor',
        ]);
    }
}

// ---------------------------------------------------------------------------
// Settings
// ---------------------------------------------------------------------------
$settings = [
    'site_title' => 'theologicos',
    'site_tagline' => 'Notes, projects, and infrastructure.',
    'site_description' => 'Personal portfolio of Theodore V. Adanza — BS Computer Science student in Zamboanga City, Philippines. Projects in web systems, knowledge management, and personal infrastructure; writing on computing, Linux, security, and Catholic doctrine.',
    'owner_name' => 'Theodore V. Adanza',
    'owner_role' => 'BS Computer Science student',
    'owner_location' => 'Zamboanga City, Philippines',
    'footer_text' => '© 2026 Theodore V. Adanza. Built with native PHP.',
    'contact_content' => <<<'MD'
## Get in touch

I am glad to connect about software projects, internships, knowledge management, or shared interests in computing and Catholic theology.

Email is not published here. The active channels listed below are the most reliable ways to reach me.
MD,
];
foreach ($settings as $key => $value) {
    Setting::set($key, $value);
}

// ---------------------------------------------------------------------------
// Categories
// ---------------------------------------------------------------------------
$categoryDefs = [
    ['name' => 'Knowledge Management', 'slug' => 'knowledge-management', 'type' => 'general', 'description' => 'Linked note-taking, personal knowledge bases, and publishing workflows.'],
    ['name' => 'Web Systems', 'slug' => 'web-systems', 'type' => 'project', 'description' => 'Backend and full-stack web applications built for coursework, clients, and personal use.'],
    ['name' => 'Infrastructure', 'slug' => 'infrastructure', 'type' => 'project', 'description' => 'Data synchronization, backups, Linux desktops, and personal computing infrastructure.'],
    ['name' => 'Android & Desktop Apps', 'slug' => 'android-desktop-apps', 'type' => 'project', 'description' => 'Native or desktop-oriented utilities and learning projects.'],
    ['name' => 'Personal Tools', 'slug' => 'personal-tools', 'type' => 'project', 'description' => 'Small tools and experiments made to support daily work and study.'],
    ['name' => 'Computer Science', 'slug' => 'computer-science', 'type' => 'article', 'description' => 'Notes on programming, software design, and computer science fundamentals.'],
    ['name' => 'Linux', 'slug' => 'linux', 'type' => 'article', 'description' => 'Linux setup notes, desktop customization, and system administration.'],
    ['name' => 'Security', 'slug' => 'security', 'type' => 'article', 'description' => 'Malware analysis, removable media incidents, and defensive computing notes.'],
    ['name' => 'Catholic Doctrine', 'slug' => 'catholic-doctrine', 'type' => 'article', 'description' => 'Notes and principles for studying and organizing Catholic theology.'],
    ['name' => 'Internship', 'slug' => 'internship', 'type' => 'article', 'description' => 'Reflections and documentation from internship work.'],
];
$categoryIds = [];
foreach ($categoryDefs as $category) {
    $categoryIds[$category['slug']] = Database::insert('categories', $category);
}

// ---------------------------------------------------------------------------
// Tags
// ---------------------------------------------------------------------------
$tagNames = [
    'PHP', 'Python', 'Django', 'Bootstrap 5', 'Chart.js', 'Quartz', 'Markdown',
    'DTI', 'Internship', 'Obsidian', 'Linux', 'Security', 'Kotlin', 'Android',
    'Catholic Doctrine', 'Theology', 'Knowledge Management', 'MariaDB', 'MySQL',
    'Syncthing', 'restic', 'VeraCrypt', 'QR Code', 'DOMPDF', 'Windows',
    'Malware Analysis', 'VBScript', 'Ubuntu', 'Networking', 'Android Studio',
    'Writing', 'JavaScript', 'GitHub',
];
$tagIds = [];
foreach ($tagNames as $name) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name) ?? $name, '-'));
    $tagIds[$name] = Database::insert('tags', ['name' => $name, 'slug' => $slug]);
}

/** @param array<int, string> $names @param array<string, int> $tagIds */
function seed_attach_tags(string $type, int $contentId, array $names, array $tagIds): void
{
    foreach (array_unique($names) as $name) {
        if (!isset($tagIds[$name])) {
            fwrite(STDERR, "Unknown tag in seed: {$name}\n");
            continue;
        }
        Database::insert('content_tags', [
            'tag_id' => $tagIds[$name],
            'taggable_type' => $type,
            'taggable_id' => $contentId,
        ]);
    }
}

// ---------------------------------------------------------------------------
// Pages
// ---------------------------------------------------------------------------
$pages = [
    [
        'title' => 'Theodore V. Adanza',
        'slug' => 'home',
        'excerpt' => 'BS Computer Science student building web systems, knowledge tools, and personal infrastructure.',
        'content' => <<<'MD'
I am **Theodore V. Adanza** (`TheoDrHashiriya` / `theologicos`), a BS Computer Science student based in Zamboanga City, Philippines. I build web systems, knowledge tools, and personal infrastructure — and I write about what I learn along the way.

## What I work on

- **Web systems** — backend and full-stack work in PHP, Python, and Django, from data modeling through delivery.
- **Knowledge management** — an interconnected Markdown vault published at [theonary.vercel.app](https://theonary.vercel.app/), supported by a [unified data system](/projects/theologicos-unified-data-system).
- **Internship work** — web systems built during my internship at DTI Regional Office IX, documented in a public journal at [interngarden.vercel.app](https://interngarden.vercel.app/).
- **Catholic doctrine notes** — an encyclopedic, source-linked study of Catholic teaching guided by the [principles I use for treating Catholic doctrine](/writing/principles-for-treating-catholic-doctrine).

## Around the site

Use **Projects** for case notes and repositories, **Experience** and **Education** for background, **Skills** for the tools I use, and **Writing** for longer notes on computing, Linux, security, and theology.
MD,
        'publish_status' => 'published',
        'meta_title' => 'Theodore V. Adanza',
        'meta_description' => 'Portfolio of Theodore V. Adanza, a BS Computer Science student in Zamboanga City building web systems, knowledge tools, and personal infrastructure.',
        'sort_order' => 1,
        'published_at' => '2026-01-10 09:00:00',
    ],
    [
        'title' => 'About',
        'slug' => 'about',
        'excerpt' => 'A computer science student interested in web systems, knowledge management, Linux, and Catholic theology.',
        'content' => <<<'MD'
I am **Theodore V. Adanza**, a BS Computer Science student based in Zamboanga City, Philippines. My work sits at the intersection of practical software engineering and careful documentation: I like building systems that solve concrete problems, then writing down how they work so the knowledge stays useful.

## What I study and build

My primary focus is backend and web development. I have worked with PHP, Python, and Django, designed relational schemas, and built server-rendered interfaces with Bootstrap 5 and Chart.js. During my internship at the **Department of Trade and Industry — Regional Office IX**, I contributed to two client projects: a document tracking system (`doctrack`) and a second tracking project that remains on hold.

I also maintain my own knowledge and infrastructure stack: an [Obsidian](https://obsidian.md/) vault published with Quartz at [theonary.vercel.app](https://theonary.vercel.app/), synchronized across devices with Syncthing and backed up with restic. This portfolio itself is built with native PHP and PDO as a small, transparent MVC application.

## Interests

- Backend and full-stack web development
- Knowledge management and linked note-taking
- Linux desktops, servers, and personal data infrastructure
- Information security and incident analysis
- Catholic doctrine and theology

## A note on privacy

I keep my educational institution, study dates, and former supervisor details private. You can reach me through the channels on the [contact page](/contact).
MD,
        'publish_status' => 'published',
        'meta_title' => 'About — Theodore V. Adanza',
        'meta_description' => 'Background, interests, and focus areas of Theodore V. Adanza, BS Computer Science student.',
        'sort_order' => 2,
        'published_at' => '2026-01-10 09:10:00',
    ],
    [
        'title' => 'Colophon',
        'slug' => 'colophon',
        'excerpt' => 'How this portfolio is built and maintained.',
        'content' => <<<'MD'
This site is a small, hand-built content management system written in **native PHP 8.2+** with **PDO** and **MySQL/MariaDB**. It uses a custom MVC structure, a server-rendered Markdown parser, session authentication, CSRF protection, and a small vanilla JavaScript layer for theme switching, search, and responsive navigation.

## Design

The documentation-style layout is closely modeled on the Quartz documentation interface used by [theonary.vercel.app](https://theonary.vercel.app/): a three-column explorer layout, restrained typography, subtle borders, and a neutral palette with warm light and dark themes. Type is set in locally served **EB Garamond** for body copy and **JetBrains Mono** for interface and code details.

## Content workflow

All projects, writing, experience entries, education details, skills, pages, tags, categories, and links are editable from the authenticated admin panel. Markdown content can be previewed before saving, and unpublished entries remain hidden from the public site unless previewed by a signed-in editor.

## Sources

Initial content is drawn from my personal notes in Theonary and my internship journal in Interngarden, with private details intentionally omitted.
MD,
        'publish_status' => 'published',
        'meta_title' => 'Colophon — theologicos',
        'meta_description' => 'How the theologicos portfolio is built, designed, and maintained.',
        'sort_order' => 3,
        'published_at' => '2026-01-12 10:00:00',
    ],
];
$pageIds = [];
foreach ($pages as $page) {
    $pageIds[$page['slug']] = Database::insert('pages', $page);
}

// ---------------------------------------------------------------------------
// Projects
// ---------------------------------------------------------------------------
$projects = [
    [
        'title' => 'doctrack',
        'slug' => 'doctrack',
        'short_description' => 'A DTI Regional Office IX document tracking system, originally built with Django and later rewritten in raw PHP.',
        'description' => <<<'MD'
## Overview

`doctrack` is a document tracking system built during my internship at the Department of Trade and Industry — Regional Office IX. The system was authored by **Theodore Adanza** and **Jovel Jandugan** in **March 2026**.

## What I worked on

The project began as a Django application. My contributions covered backend models, database schema design, a custom user model, templates, admin configuration, and frontend work. Later, the system was rewritten from Django into raw PHP.

## Repositories

- [TheoDrHashiriya/doctrack](https://github.com/TheoDrHashiriya/doctrack)
- [jj-jandugan/DTI_doctrack](https://github.com/jj-jandugan/DTI_doctrack)
MD,
        'technologies' => json_encode(['Python', 'Django', 'PHP'], JSON_UNESCAPED_UNICODE),
        'category_id' => $categoryIds['web-systems'],
        'project_status' => 'Completed',
        'publish_status' => 'published',
        'repo_url' => 'https://github.com/TheoDrHashiriya/doctrack',
        'live_url' => null,
        'project_date' => '2026-03-01',
        'featured' => 1,
        'sort_order' => 1,
        'published_at' => '2026-05-25 09:00:00',
    ],
    [
        'title' => 'theonary',
        'slug' => 'theonary',
        'short_description' => 'A personal Quartz-powered knowledge site and encyclopedic note network spanning computing, Linux, security, and Catholic doctrine.',
        'description' => <<<'MD'
## Overview

**theonary** is my personal knowledge site, published with [Quartz](https://quartz.jzhao.xyz/) at [theonary.vercel.app](https://theonary.vercel.app/). It collects linked notes from my Obsidian vault and organizes them as an interconnected web of concepts rather than a flat blog.

## Themes

The vault includes study notes across several overlapping areas:

- **Computing and projects** — Linux setup notes, a Kotlin calculator walkthrough, the Daily Time Record documentation, and personal infrastructure notes.
- **Knowledge management** — notes on Obsidian, the inbox method for writing encyclopedic notes, and how linked concepts improve learning.
- **Security** — a write-up analyzing a trojan discovered on a USB drive.
- **Catholic doctrine** — principles for writing and maintaining linked notes faithful to Church teaching.

## Approach

Notes are written in Markdown, linked to one another, and published as a static site. The vault is designed to remain readable in plain Markdown and navigable whether it holds a few notes or many.
MD,
        'technologies' => json_encode(['Quartz', 'Markdown', 'TypeScript', 'Obsidian'], JSON_UNESCAPED_UNICODE),
        'category_id' => $categoryIds['knowledge-management'],
        'project_status' => 'Ongoing',
        'publish_status' => 'published',
        'repo_url' => null,
        'live_url' => 'https://theonary.vercel.app/',
        'project_date' => null,
        'featured' => 1,
        'sort_order' => 2,
        'published_at' => '2026-05-25 09:05:00',
    ],
    [
        'title' => 'theonary Daily Time Record',
        'slug' => 'theonary-daily-time-record',
        'short_description' => 'A QR code-based employee attendance management system built on MVCS principles with PHP and MariaDB.',
        'description' => <<<'MD'
## Overview

The **theonary Daily Time Record** is a web-based attendance management system designed around MVCS (Models, Views, Controllers, Services) separation. It uses user-specific 4-digit user numbers and QR codes to record time-in and time-out events while reducing manual entry and opportunities for time manipulation.

## Features

- **QR code-based time recording** — employees enter their user number and scan their QR code to log attendance.
- **Role-based administration** — administrators manage users, departments, event records, and system logs.
- **Automatic classification** — attendance entries are marked as early, on-time, or late against departmental schedules.
- **Dashboards and KPIs** — Chart.js visualizations summarize attendance data.
- **PDF reports** — DOMPDF generates printable records for users, event records, system logs, departments, monthly attendance, and QR codes.
- **QR code lifecycle** — administrators can regenerate QR codes; old codes are expired and logged so they can no longer authenticate.
- **Notifications and audit logs** — selected system logs notify administrators, and critical actions leave an audit trail.
- **Responsive interface** — usable across desktop and mobile browsers, with a system-wide dark mode.

## Scope and constraints

The system targets small to medium-sized organizations with limited resources. It was developed by a single student over roughly two months and ten days. It does not include biometric scanners, native mobile apps, payroll integration, shift scheduling, or enterprise intrusion detection.

## Repository

Source code: [theologicos/dtr](https://github.com/theologicos/dtr)
MD,
        'technologies' => json_encode(['PHP', 'MariaDB', 'Chart.js', 'DOMPDF'], JSON_UNESCAPED_UNICODE),
        'category_id' => $categoryIds['web-systems'],
        'project_status' => 'Completed',
        'publish_status' => 'published',
        'repo_url' => 'https://github.com/theologicos/dtr',
        'live_url' => null,
        'project_date' => null,
        'featured' => 1,
        'sort_order' => 3,
        'published_at' => '2026-05-25 09:10:00',
    ],
    [
        'title' => 'theologicos Unified Data System',
        'slug' => 'theologicos-unified-data-system',
        'short_description' => 'A personal data infrastructure that keeps notes, backups, and devices synchronized across Android, Linux, and encrypted storage.',
        'description' => <<<'MD'
## Overview

The **theologicos Unified Data System** is the set of tools and conventions I use to keep notes and data synchronized across devices and backed up reliably. It connects an Android phone (`infinix`), an Ubuntu machine (`theobuntu`), encrypted/backup targets (`cryptologicos` and `restologicos` on `kingston`), and the published knowledge site (`theonary`).

## Topology

```text
flowchart BT
    android["infinix"]
    theobuntu["theobuntu"]
    cryptica["cryptologicos"]
    kingston["restologicos"]
    theonary["theonary.vercel.app"]

    android <-- syncthing --> theobuntu
    theobuntu -- restic --> cryptica & kingston
    android & theobuntu -- quartzprep --> theonary
```

## How it fits together

- **Syncthing** keeps notes and working files synchronized between the Android device and the Ubuntu machine.
- **restic** creates backups from the Ubuntu machine to the `cryptologicos` and `kingston` backup targets.
- **quartzprep** prepares and publishes content from the Android and Ubuntu devices to `theonary.vercel.app`.

The goal is a small, understandable setup where synchronization, backup, and publishing are separate concerns and the data remains accessible outside any single application.
MD,
        'technologies' => json_encode(['Syncthing', 'restic', 'Quartz', 'Android', 'Ubuntu'], JSON_UNESCAPED_UNICODE),
        'category_id' => $categoryIds['infrastructure'],
        'project_status' => 'Ongoing',
        'publish_status' => 'published',
        'repo_url' => null,
        'live_url' => null,
        'project_date' => null,
        'featured' => 1,
        'sort_order' => 4,
        'published_at' => '2026-05-25 09:15:00',
    ],
    [
        'title' => 'unknown-tracker',
        'slug' => 'unknown-tracker',
        'short_description' => 'A second client tracking project started during the DTI internship with Bootstrap 5 and Chart.js; currently on hold.',
        'description' => <<<'MD'
## Overview

`unknown-tracker` was the second client project during my internship at DTI Regional Office IX. Work started on the interface foundation using **Bootstrap 5** and **Chart.js**.

## Status

The client became unresponsive before the project could progress further, so development is on hold. There is no public repository for this project at this time.
MD,
        'technologies' => json_encode(['Bootstrap 5', 'Chart.js'], JSON_UNESCAPED_UNICODE),
        'category_id' => $categoryIds['web-systems'],
        'project_status' => 'On hold',
        'publish_status' => 'published',
        'repo_url' => null,
        'live_url' => null,
        'project_date' => null,
        'featured' => 0,
        'sort_order' => 5,
        'published_at' => '2026-05-25 09:20:00',
    ],
    [
        'title' => 'Kotlin Calculator',
        'slug' => 'kotlin-calculator',
        'short_description' => 'A simple Android calculator built with Kotlin and Android Studio supporting addition, subtraction, multiplication, and division of integers and decimals.',
        'description' => <<<'MD'
## Overview

A simple calculator app built with **Kotlin** and **Android Studio**. It supports multiplication, division, addition, and subtraction of both integers and decimal numbers.

## Implementation notes

- Input is appended to a workings screen, with guards so decimals and operators cannot be entered in invalid positions.
- Calculation parses the workings string into a list of numbers and operators, resolves multiplication and division first, then handles addition and subtraction.
- `AC` clears both screens and the delete key removes one character at a time.

A detailed walkthrough with code excerpts is available in the writing section: [Building a Calculator in Kotlin](/writing/building-a-calculator-in-kotlin).
MD,
        'technologies' => json_encode(['Kotlin', 'Android Studio', 'Android'], JSON_UNESCAPED_UNICODE),
        'category_id' => $categoryIds['android-desktop-apps'],
        'project_status' => 'Completed',
        'publish_status' => 'published',
        'repo_url' => null,
        'live_url' => null,
        'project_date' => null,
        'featured' => 0,
        'sort_order' => 6,
        'published_at' => '2026-05-25 09:25:00',
    ],
    [
        'title' => 'interngarden',
        'slug' => 'interngarden',
        'short_description' => 'A Quartz-published internship journal documenting my internship at DTI Regional Office IX.',
        'description' => <<<'MD'
## Overview

**interngarden** is my public internship journal, built with Quartz and Markdown and published at [interngarden.vercel.app](https://interngarden.vercel.app/).

It records the work, progress, and reflections from my internship at the **Department of Trade and Industry — Regional Office IX**, including the two client projects I contributed to: `doctrack` and `unknown-tracker`.

## Approach

The journal follows the same Markdown-first workflow as theonary, keeping the entries readable as plain text while publishing them as a linked static site.
MD,
        'technologies' => json_encode(['Quartz', 'Markdown', 'TypeScript'], JSON_UNESCAPED_UNICODE),
        'category_id' => $categoryIds['knowledge-management'],
        'project_status' => 'Completed',
        'publish_status' => 'published',
        'repo_url' => null,
        'live_url' => 'https://interngarden.vercel.app/',
        'project_date' => null,
        'featured' => 0,
        'sort_order' => 7,
        'published_at' => '2026-05-25 09:30:00',
    ],
];

$projectTags = [
    'doctrack' => ['PHP', 'Python', 'Django', 'DTI', 'Internship'],
    'theonary' => ['Quartz', 'Markdown', 'Obsidian', 'Knowledge Management', 'Catholic Doctrine', 'Linux'],
    'theonary-daily-time-record' => ['PHP', 'MariaDB', 'Chart.js', 'DOMPDF', 'QR Code'],
    'theologicos-unified-data-system' => ['Syncthing', 'restic', 'Quartz', 'Linux', 'Android', 'VeraCrypt'],
    'unknown-tracker' => ['Bootstrap 5', 'Chart.js', 'DTI', 'Internship'],
    'kotlin-calculator' => ['Kotlin', 'Android', 'Android Studio'],
    'interngarden' => ['Quartz', 'Markdown', 'Internship', 'DTI', 'Writing'],
];

foreach ($projects as $project) {
    $id = Database::insert('projects', $project);
    seed_attach_tags('project', $id, $projectTags[$project['slug']] ?? [], $tagIds);
}

// ---------------------------------------------------------------------------
// Experience
// ---------------------------------------------------------------------------
$experienceId = Database::insert('experiences', [
    'organization' => 'Department of Trade and Industry (DTI) — Regional Office IX',
    'role' => 'Backend / Web Developer Intern',
    'location' => 'Office of the Regional Director, NS Valderosa Street, Zone IV, Zamboanga City',
    'description' => <<<'MD'
Internship with the Office of the Regional Director at DTI Regional Office IX, working on internal web systems and contributing to two client projects. The experience is documented in a public journal at [interngarden.vercel.app](https://interngarden.vercel.app/).
MD,
    'responsibilities' => <<<'MD'
- Developed Django backend components, database schemas, a custom user model, templates, admin configuration, and frontend work for the `doctrack` document tracking system.
- Set up the second client project interface using Bootstrap 5 and Chart.js.
- Built the `doctrack` landing page.
- Maintained a written internship journal documenting the work and progress.
MD,
    'accomplishments' => <<<'MD'
- Contributed across two client projects during the internship: `doctrack` and `unknown-tracker`.
- Worked toward the 252-hour internship requirement, with around 165 hours rendered at the time of writing.
- Recorded approximately 186 commits across the projects: 177 in `doctrack` and 9 in `unknown-tracker`.
- Published the internship journal as a Quartz site at [interngarden.vercel.app](https://interngarden.vercel.app/).
MD,
    'start_date' => '2026-03-02',
    'end_date' => '2026-05-22',
    'is_current' => 0,
    'links' => json_encode([
        ['label' => 'Internship journal (interngarden)', 'url' => 'https://interngarden.vercel.app/'],
        ['label' => 'doctrack repository', 'url' => 'https://github.com/TheoDrHashiriya/doctrack'],
    ], JSON_UNESCAPED_UNICODE),
    'publish_status' => 'published',
    'featured' => 1,
    'sort_order' => 1,
    'published_at' => '2026-05-25 08:00:00',
]);

// ---------------------------------------------------------------------------
// Education
// ---------------------------------------------------------------------------
Database::insert('education', [
    'institution' => null,
    'degree' => 'BS Computer Science',
    'field_of_study' => 'Computer Science',
    'location' => null,
    'start_date' => null,
    'end_date' => null,
    'description' => <<<'MD'
Undergraduate studies in computer science, with coursework and projects spanning programming, databases, web development, operating systems, and computer networks.

Institution details and dates are kept private.
MD,
    'accomplishments' => null,
    'additional_info' => null,
    'publish_status' => 'published',
    'sort_order' => 1,
    'published_at' => '2026-01-10 09:20:00',
]);

// ---------------------------------------------------------------------------
// Skills
// ---------------------------------------------------------------------------
$skillDefs = [
    ['Programming Languages', 'PHP', 'Backend scripting and server-rendered web applications.'],
    ['Programming Languages', 'Python', 'Scripting and backend development with Django.'],
    ['Programming Languages', 'Java', 'Object-oriented programming coursework.'],
    ['Programming Languages', 'C++', 'Data structures and algorithms coursework.'],
    ['Programming Languages', 'Kotlin', 'Android app development.'],
    ['Programming Languages', 'JavaScript', 'Interactive frontend behavior.'],
    ['Programming Languages', 'SQL', 'Relational queries and schema design.'],
    ['Programming Languages', 'HTML / CSS', 'Semantic markup and responsive styling.'],

    ['Web Development', 'Django', 'Models, views, templates, custom user models, and admin configuration.'],
    ['Web Development', 'Bootstrap 5', 'Responsive layouts and components.'],
    ['Web Development', 'Chart.js', 'Dashboards and data visualization.'],
    ['Web Development', 'Quartz', 'Publishing linked Markdown knowledge sites.'],
    ['Web Development', 'DOMPDF', 'Generating PDF reports from HTML.'],
    ['Web Development', 'MVC / MVCS', 'Structuring applications around separation of concerns.'],
    ['Web Development', 'CRUD & REST', 'Designing data operations and HTTP endpoints.'],

    ['Databases', 'MySQL / MariaDB', 'Relational databases, joins, constraints, and transactions.'],
    ['Databases', 'ER Modeling', 'Entity-relationship design and database schemas.'],
    ['Databases', 'Data Structures & Algorithms', 'Foundational problem solving and complexity awareness.'],

    ['Development Tools', 'Git & GitHub', 'Version control and collaborative workflows.'],
    ['Development Tools', 'Android Studio', 'Kotlin Android development.'],
    ['Development Tools', 'Obsidian', 'Linked Markdown note-taking and personal knowledge management.'],
    ['Development Tools', 'Markdown', 'Writing structured, portable documentation.'],
    ['Development Tools', 'Vite & npm', 'Frontend tooling and package management.'],
    ['Development Tools', 'FFmpeg', 'Media processing.'],
    ['Development Tools', 'VeraCrypt', 'Encrypted storage volumes.'],

    ['Operating Systems & Infrastructure', 'Ubuntu Linux', 'Server and desktop setup, networking, and maintenance.'],
    ['Operating Systems & Infrastructure', 'Syncthing', 'Peer-to-peer file synchronization.'],
    ['Operating Systems & Infrastructure', 'restic', 'Encrypted backups and snapshots.'],
    ['Operating Systems & Infrastructure', 'Personal Infrastructure', 'Data synchronization, backups, and publishing workflows.'],

    ['Other', 'Object-Oriented Programming', 'Designing software around objects and responsibilities.'],
    ['Other', 'Computer Networks', 'Networking fundamentals and protocol awareness.'],
    ['Other', 'Automata Theory', 'Formal languages and computation models.'],
    ['Other', 'Knowledge Management', 'Linking, organizing, and maintaining durable notes.'],
    ['Other', 'Technical Writing', 'Explaining systems and ideas clearly in Markdown.'],
];
$order = 0;
foreach ($skillDefs as [$category, $name, $description]) {
    Database::insert('skills', [
        'name' => $name,
        'category' => $category,
        'description' => $description,
        'proficiency' => null,
        'publish_status' => 'published',
        'sort_order' => ++$order,
        'published_at' => '2026-01-10 09:30:00',
    ]);
}

// ---------------------------------------------------------------------------
// Articles / writing
// ---------------------------------------------------------------------------
$articles = [
    [
        'title' => 'How Obsidian has helped me',
        'slug' => 'how-obsidian-has-helped-me',
        'summary' => 'A short note on how Obsidian improved my learning through linked notes and a flexible personal knowledge base.',
        'content' => <<<'MD'
Obsidian has improved my learning. It is a free and flexible note-taking application. Before Obsidian, I was not keen on writing digital study notes. Now, learning concepts have become more interesting with it.

## Visualized knowledge interconnections

One of the biggest reasons why it improved my learning is visualized knowledge interconnections. I link notes to one another. As my vault grows, I see how concepts relate to one another in a graph of note connections.

## A flexible personal knowledge database

Another major reason is that it enables me to develop a personal knowledge database that is flexible, highly scalable, and readable in other programs. My vault is structured in such a way that it can be usable and navigable with few or many notes.

## A philosophy of knowledge management

Obsidian is not just a tool for writing. It has given me a unique philosophy of knowledge management that does not demand a strict structure nor require only itself to access these notes.
MD,
        'category_id' => $categoryIds['knowledge-management'],
        'publish_status' => 'published',
        'featured' => 1,
        'published_at' => '2026-01-20 10:00:00',
        'tags' => ['Obsidian', 'Knowledge Management', 'Markdown', 'Writing'],
    ],
    [
        'title' => 'The Inbox Method for Writing Encyclopedic Notes',
        'slug' => 'the-inbox-method-for-writing-encyclopedic-notes',
        'summary' => 'A collecting-first workflow for writing encyclopedic notes: gather atomic propositions in an inbox, cite sources, then synthesize.',
        'content' => <<<'MD'
Use the inbox method. Write each distinct concept or idea about the subject as propositions in a list. For example:

**Subject of the note**

Inbox of propositions

- Subject is this. (Source)
- Subject is that. (Source)
- Subject is related to [Another subject]. (Source)

**Structured note**

Paragraph 1…

Paragraph 2…

## Why collect first?

Collecting propositions before organizing them keeps the structure from hardening too early. Each bullet carries one idea and a citation, so the raw material stays clear, checkable, and easy to reorder when the subject becomes clearer.

Once enough propositions are gathered, they can be grouped into paragraphs and connected to related subjects as links. Sources remain attached to the claims they support instead of being detached from the text.
MD,
        'category_id' => $categoryIds['knowledge-management'],
        'publish_status' => 'published',
        'featured' => 0,
        'published_at' => '2026-02-05 10:00:00',
        'tags' => ['Knowledge Management', 'Writing', 'Markdown', 'Obsidian'],
    ],
    [
        'title' => 'Trojan Discovered on USB',
        'slug' => 'trojan-discovered-on-usb',
        'summary' => 'Analysis of a Windows USB shortcut trojan found during a classroom USB-sharing incident: hidden folders, a malicious VBScript shortcut, and a trojan-miner payload.',
        'content' => <<<'MD'
## The incident

On Monday, February 16, 2026, as a result of classroom USB-sharing to collect and store student project files for academic submission, a virus was spread to an unknown number of computing and storage devices. Its origin was unknown and the symptoms were clear: some users reported an inability to access their USB files, and the USB volume only showed a Windows shortcut (`.lnk` file) labelled as the USB drive.

Fast forward 17 days to March 5: an infected USB was submitted for analysis. Its users reported that only a shortcut file was visible to them — `USB Drive.lnk`, for example — and they could not access their files normally using File Explorer.

The USB partition was safely copied and backed up into an image file using the `ddrescue` data recovery tool.

> **Info**
>
> Windows systems use the Hidden and System file attributes to hide files and folders in File Explorer. Unlike Windows, UNIX-based systems do not use this convention to hide their files and folders.

## Mounting the image

To take advantage of the difference in how files are hidden, I mounted the image and scanned the root of the drive, `virus-usb`. Four folders were found which were previously hidden:

```text
/media/virus-usb$ ls -lh
total 80K
drwxr-xr-x  2 root root  16K Feb 23 12:37 'Activity 3'
drwxr-xr-x  2 root root  16K Apr 12  2025 'System Volume Information'
drwxr-xr-x  2 root root  16K Feb 16 11:54  sysvolume
drwxr-xr-x 12 root root  16K Feb 16 11:33 'USB Drive'
-rwxr-xr-x  1 root root 1.3K Feb 16 11:56 'USB Drive.lnk'
```

On initial inspection, `Activity 3` seemed to be a normal, user-created folder, and `System Volume Information` a legitimate Windows system folder present at the root of each accessible volume. We can also see the `USB Drive.lnk` shortcut, which would normally be the only file visible in File Explorer.

What really caught my eye were the `sysvolume` folder and the `USB Drive.lnk` Windows shortcut.

## The Windows shortcut

Using `lnkinfo`, I determined the following information:

```text
/media/virus-usb$ lnkinfo "USB Drive.lnk"
...
Link information:
        ...
        Local path                      : E:\sysvolume\u135350.vbs
        Relative path                   : .\sysvolume\u135350.vbs
        Working directory               : E:\sysvolume
        ...
```

The `USB Drive.lnk` shortcut points to a VBScript file `u135350.vbs` inside `sysvolume`, which unfortunately could not be found.

> **Info**
>
> VBScript is a now deprecated Windows scripting language which was formerly popular, especially as a classic attack vector for many malicious applications, such as the 2016 Ukraine Electric Power Attack.

The link target identifier also showed the hidden/system attributes of the target folder:

```text
Shell item: 3
        ...
        Name                    : SYSVOL~1
        Modification time       : Feb 16, 2026 03:54:02
        File attribute flags    : 0x00000016
                Is hidden (FILE_ATTRIBUTE_HIDDEN)
                Is system (FILE_ATTRIBUTE_SYSTEM)
                Is directory (FILE_ATTRIBUTE_DIRECTORY)
```

The `sysvolume` folder, short-named `SYSVOL~1`, is confirmed to have been hidden from the average user via `FILE_ATTRIBUTE_HIDDEN` and `FILE_ATTRIBUTE_SYSTEM`.

## The suspicious folder

`sysvolume` is not a standard Windows system folder. As stated previously, this folder was made hidden via the Hidden and System attributes, which only made it more suspicious. Scanning its contents revealed three files of interest:

```text
/media/virus-usb/sysvolume$ ls -lh
total 13M
-rwxr-xr-x 1 root root 13M Jan 30 10:57 u583202.dat
-rwxr-xr-x 1 root root   4 Feb 16 11:54 u612140.bin
-rwxr-xr-x 1 root root 442 Mar  5 16:00 u878065.bat
```

## Analyzing u583202.dat

I submitted the suspicious `u583202.dat` to VirusTotal for analysis. According to its report, out of 72 security vendors, an overwhelming majority of 52 found it to be malicious, detecting it as a trojan and miner.

I then calculated the file's SHA256 cryptographic checksum and searched it online:

```text
/media/virus-usb/sysvolume$ sha256sum u583202.dat
e60ab99da105ee27ee09ea64ed8eb46d8edc92ee37f039dbc3e2bb9f587a33ba  u583202.dat
```

> **Info**
>
> A SHA256 checksum is an algorithm that acts like a file's unique digital fingerprint. This checksum is consistent even if the file's name is changed.

Online, I found a Hybrid Analysis overview of a file with the exact same SHA256 signature. It had a threat score of 58/100 and was tagged as malicious. It was submitted on January 31, only 16 days before the seemingly initial classroom outbreak of the virus.

## Observations

- Hidden folders carrying both `SYSTEM` and `HIDDEN` attributes are not automatically trustworthy on removable media.
- The shortcut-only view in Windows Explorer was a symptom, not the cause: the `.lnk` pointed into a hidden directory.
- Recording cryptographic hashes made it possible to match the file across VirusTotal and Hybrid Analysis even without relying on the filename.
- Imaging the drive with `ddrescue` before analysis preserved the evidence and allowed inspection from a Linux system.
MD,
        'category_id' => $categoryIds['security'],
        'publish_status' => 'published',
        'featured' => 1,
        'published_at' => '2026-03-06 10:00:00',
        'tags' => ['Security', 'Windows', 'Malware Analysis', 'VBScript'],
    ],
    [
        'title' => 'Setting Up a Custom Ubuntu Server Desktop Experience',
        'slug' => 'setting-up-a-custom-ubuntu-server-desktop-experience',
        'summary' => 'Notes from turning an Ubuntu Server install into a customized daily-driver desktop: networking, dotfiles, mounts, VeraCrypt, AppImages, ly, ble.sh, and more.',
        'content' => <<<'MD'
## Requirements

- A bootable USB
- An image writing software (Rufus, GNOME Disks, or another tool)
- Free storage on the target device

## Installing Ubuntu

Install Ubuntu from the prepared USB. The base system here starts from Ubuntu Server and is customized into a desktop experience.

## Networking

To connect to the internet, either tether a phone over USB or connect via Ethernet. Then install NetworkManager:

```bash
sudo apt update && sudo apt install network-manager
```

To replace the default `systemd-networkd` with NetworkManager for convenience, edit the Netplan configuration file:

```bash
sudo nano /etc/netplan/*.yaml
```

Specify NetworkManager as the renderer:

```yaml
network:
  version: 2
  renderer: NetworkManager
```

Apply the configuration and reboot to resolve network issues:

```bash
sudo netplan generate
sudo netplan apply
reboot
```

Verify the devices:

```bash
nmcli device
```

The Wi-Fi device should not be labelled `unmanaged`. After migrating to NetworkManager, there is no need to disable `systemd-networkd` services for compatibility purposes.

## Dotfiles

I use my private dotfile configurations. Clone the repository in the home directory:

```bash
git clone git@github.com:theologicos/dotfiles ~/.dotfiles
```

## Mounting partitions automatically on boot

If you have a shared partition on your storage device that should mount automatically at startup, configure it through `/etc/fstab`.

Create the mount point:

```bash
sudo mkdir -p /path/to/folder
```

Identify the partition and retrieve its filesystem type and UUID:

```bash
lsblk -o NAME,FSTYPE,UUID
```

Example output:

```text
NAME        FSTYPE    UUID
nvme0n1
├─nvme0n1p1 vfat      8C25-C9F4
├─nvme0n1p2
├─nvme0n1p3 BitLocker 6fd79c5c-fd47-4dbe-86c4-92e7c712bfcc
├─nvme0n1p4 ntfs      76581DBE581D7E55
```

Edit `/etc/fstab`:

```bash
sudo nano /etc/fstab
```

Add an entry using this format:

```text
UUID=<UUID> <mount-point> <filesystem-type> <options> <dump> <pass>
```

For example:

```text
UUID=76581DBE581D7E55 /mnt/shared ntfs defaults 0 0
```

The UUID and filesystem type must match the values shown by `lsblk`. Test the configuration without rebooting:

```bash
sudo mount -a
```

If no errors are shown, the partition will mount automatically on future boots.

## Accessing VeraCrypt drives

Install the latest VeraCrypt Ubuntu GUI `.deb` file, or mount from the command line:

```bash
veracrypt --text /path/to/device /path/to/mountpoint
```

## Programs

### APT packages

Use the dotfiles scripts to install preferred packages:

```bash
cd ~/.dotfiles
./install-apt-packages.sh
```

### AppImages

Install preferred AppImages with the provided script:

```bash
cd ~/.dotfiles
./install-appimages.sh
```

`appimaged` is a daemon that automatically integrates AppImages (notably creating XDG desktop entries) found in designated directories. If you do not use many AppImages, its user service can be disabled:

```bash
systemctl --user disable --now appimaged.service
```

It can be re-enabled with `systemctl` or by running `~/Applications/appimaged.AppImage`.

### ly

`ly` is my preferred display manager / login screen. Install the Zig Version Manager (`zvm`) first:

```bash
sudo apt install zvm
zvm install 0.16
```

Install other dependencies as necessary, then install `ly` for systemd following its instructions. To update `ly`:

```bash
sudo "$(which zig)" build installnoconf
```

### ble.sh

`ble.sh` (Bash Line Editor) adds intellisense-style completion to the terminal. After installing from source, update an existing copy with:

```bash
# Update in a ble.sh session
ble-update

# Update outside ble.sh sessions
bash /path/to/ble.sh --update
```

### VSCodium

VSCodium is a more open-source, privacy-respecting fork of VS Code. Add the Debian/Ubuntu package repository and install it using the official instructions. To install all extensions from the dotfiles repository:

```bash
cd ~/.dotfiles
./install-codium-extensions.sh
```

### DBeaver Community Edition

For viewing and managing databases, install `dbeaver-ce` from the official download page or repository instructions.

### Flatpak applications

Install Flatpak and add the Flathub repository following the official instructions, then reboot. Applications installed this way include:

```bash
flatpak install flathub com.bilingify.readest
flatpak install flathub com.tomjwatson.Emote
```

- **Readest** — preferred eBook reader.
- **Emote** — emoji picker.

LibreWolf is installed from its repository according to the project's instructions.

### Node Version Manager and nchat

Install `nvm` following its instructions. `nchat` is a TUI Telegram client; it requires upgrading npm to v22 (preferably via nvm). Build `nchat` from source with its `make.sh` script, then set up a profile:

```bash
nchat --setup
```

Telegram is available from Flatpak.

### Fixing screencasting

Screencasting to Telegram does not work out of the box. Install the following packages:

```bash
sudo apt install xdg-desktop-portal xdg-desktop-portal-wlr pipewire wireplumber
```

Then reboot.

### Obsidian

Download the latest `.deb` file and install it via apt:

```bash
sudo apt install ./obsidian_x.x.x_amd64.deb
```

### Syncthing

Add the Syncthing APT repository following its instructions, then install and enable the service:

```bash
sudo apt update
sudo apt install syncthing
sudo systemctl enable --now syncthing@theologicos.service
```

Reboot if Syncthing has trouble starting.

### Steam

The official apt instructions target Ubuntu LTS releases, so some package names may be outdated. In Ubuntu Resolute Raccoon 26.04, `libgl1-mesa-glx` no longer exists and has been replaced by `libglx-mesa0`. The adapted installation command is:

```bash
sudo apt install \
  libgl1-mesa-dri:amd64 \
  libgl1-mesa-dri:i386 \
  libglx-mesa0:amd64 \
  libglx-mesa0:i386 \
  steam-launcher
```

## Auditing packages manually

To see package installations and removals sorted by date:

```bash
zgrep -E " install | remove " /var/log/dpkg.log* | sort
```

### Removing compile-time packages

Removing compile-time packages prevents building software from source until they are reinstalled; this is mainly useful for saving storage space:

```bash
sudo apt remove \
  ccache \
  cmake \
  build-essential \
  gperf \
  help2man \
  golang \
  libreadline-dev \
  libssl-dev \
  libncurses-dev \
  libncursesw5-dev \
  ncurses-doc \
  zlib1g-dev \
  libsqlite3-dev \
  libmagic-dev
```

## Application themes

### Qt 6

To configure how Qt 6 applications look and behave, use `qt6ct` (Qt 6 Configuration Tool), set the style and color scheme, and apply.

### Hiding sudo asterisks

To hide the asterisks while typing a sudo password:

```bash
echo 'Defaults !pwfeedback' | sudo tee /etc/sudoers.d/9_no_pwfeedback
```

### TLP

To optimize battery life on a Linux laptop, install `tlp`. Start it in the recommended way rather than relying on `systemctl`:

```bash
sudo tlp start
```

Check its status with:

```bash
tlp-stat -s
```

### Brightness controls

`brightnessctl` requires sudo to adjust brightness. To avoid that, add your user to the `video` group and reboot:

```bash
sudo usermod --append --groups video ${USER}
```

### Waybar keyboard-state module

Waybar's `keyboard-state` module needs access to keyboard input events (`/dev/input/events/*`). Add your user to the `input` group and then log out and back in:

```bash
sudo usermod --append --groups input ${USER}
swaymsg exit
```

### Audio

Ubuntu Server does not include a complete audio stack. Install PipeWire from the apt packages and enable the user services:

```bash
systemctl --user enable --now pipewire.service pipewire-pulse.service wireplumber.service
```

Then reboot.
MD,
        'category_id' => $categoryIds['linux'],
        'publish_status' => 'published',
        'featured' => 0,
        'published_at' => '2026-04-12 10:00:00',
        'tags' => ['Linux', 'Ubuntu', 'Networking', 'VeraCrypt', 'Obsidian', 'Syncthing'],
    ],
    [
        'title' => 'Building a Calculator in Kotlin',
        'slug' => 'building-a-calculator-in-kotlin',
        'summary' => 'Implementation notes for a simple Android calculator in Kotlin: input handling, operator ordering, parsing, and calculation.',
        'content' => <<<'MD'
The Kotlin Calculator is a simple Android app built with Kotlin and Android Studio. It supports multiplication, division, addition, and subtraction of integers and decimal numbers. The walkthrough below follows the implementation, which references the Code With Cal calculator tutorial.

## Input handling

Input is handled by appending to the workings screen. Appending numbers and decimals is handled by `numberAction`:

```kotlin
// Called by every number button and the decimal point button
// Main number adding handler
fun numberAction(view: View) {
    if (view is Button) {
        // Decimal can only be added if the number doesn't already have one
        if (view.text == ".") {
            if (canAddDecimal) {
                // If workings screen is empty or its last text is an operator, add 0 to it
                if (workingsTV.text.isEmpty() || !workingsTV.text.last().isDigit()) {
                    workingsTV.append("0")
                }
                workingsTV.append(".")
                canAddDecimal = false
            }
        } else workingsTV.append(view.text)
        // Once a number is added, an operation and/or decimal can now be added to the results view
        canAddOperation = true
    }
}
```

## Operations

Appending operations is handled by `operationAction`:

```kotlin
// Called by every operator button
// Main operations handler
fun operationAction(view: View) {
    // Can only add operation once a number is added
    if (view is Button && canAddOperation) {
        workingsTV.append(view.text)
        canAddOperation = false
        canAddDecimal = true
    }
}
```

## Clearing and deletion

`AC` clears both screens, while the backspace key erases one character at a time:

```kotlin
// Clears both screens
fun allClearAction(view: View) {
    workingsTV.text = ""
    resultsTV.text = ""
    canAddDecimal = true
}

// Erases one character from the workings screen
fun backSpaceAction(view: View) {
    val length = workingsTV.text.length
    // Will only run if the workings screen is not empty
    if (length > 0) {
        // Takes the text inside the workings screen and reduces its length by one
        workingsTV.text = workingsTV.text.subSequence(0, length - 1)
    }
}
```

## Calculation

When the equals button is pressed, `equalsAction` runs the calculation:

```kotlin
// Runs a calculation function based on the operations on the workings screen
fun equalsAction(view: View) {
    resultsTV.text = calculateResults()
}
```

### Calculation handling

`calculateResults` parses the workings screen, handles multiplication and division first, then addition and subtraction:

```kotlin
private fun calculateResults(): String {
    // Parses from the workings screen to a list
    val digitsOperators = digitsOperators()
    if (digitsOperators.isEmpty()) return ""

    // Handle multiplication and division first
    val timesDivision = timesDivisionCalculate(digitsOperators)
    if (timesDivision.isEmpty()) return ""

    // Then addition and subtraction
    val result = addSubtractCalculate(timesDivision)

    // The result is returned as a string, for the results screen
    return result.toString()
}
```

### Parsing content for calculation

`digitsOperators` turns the workings screen into a list of numbers and operators, keeping multi-digit numbers together:

```kotlin
private fun digitsOperators(): MutableList<Any> {
    val list = mutableListOf<Any>()
    var currentDigit = ""
    for (character in workingsTV.text) {
        if (character.isDigit() || character == '.') currentDigit += character
        else {
            if (currentDigit.isNotEmpty() && currentDigit != ".") list.add(currentDigit.toFloat())
            currentDigit = ""
            list.add(character)
        }
    }
    if (currentDigit.isNotEmpty() && currentDigit != ".") list.add(currentDigit.toFloat())
    return list
}
```

### Addition and subtraction

```kotlin
private fun addSubtractCalculate(passedList: MutableList<Any>): Float {
    var result = passedList[0] as Float
    for (i in passedList.indices) {
        if (passedList[i] is Char && i != passedList.lastIndex) {
            val operator = passedList[i]
            val nextDigit = passedList[i + 1] as Float
            if (operator == '+') result += nextDigit
            if (operator == '-') result -= nextDigit
        }
    }
    return result
}
```

### Multiplication and division

Multiplication and division run first by repeatedly reducing the list until no `×` or `÷` remains:

```kotlin
private fun timesDivisionCalculate(passedList: MutableList<Any>): MutableList<Any> {
    var list = passedList
    while (list.contains('×') || list.contains('÷')) {
        list = calcTimesDiv(list)
    }
    return list
}

private fun calcTimesDiv(passedList: MutableList<Any>): MutableList<Any> {
    val newList = mutableListOf<Any>()
    var restartIndex = passedList.size
    for (i in passedList.indices) {
        if (passedList[i] is Char && i != passedList.lastIndex && i < restartIndex) {
            val operator = passedList[i]
            val prevDigit = passedList[i - 1] as Float
            val nextDigit = passedList[i + 1] as Float
            when (operator) {
                '×' -> {
                    newList.add(prevDigit * nextDigit)
                    restartIndex = i + 1
                }
                '÷' -> {
                    newList.add(prevDigit / nextDigit)
                    restartIndex = i + 1
                }
                else -> {
                    newList.add(prevDigit)
                    newList.add(operator)
                }
            }
        }
        if (i > restartIndex) newList.add(passedList[i])
    }
    return newList
}
```

## Reference

Code With Cal (Director). (2021, July 17). *Calculator App Android Studio Kotlin Tutorial* [Video recording].
MD,
        'category_id' => $categoryIds['computer-science'],
        'publish_status' => 'published',
        'featured' => 0,
        'published_at' => '2026-05-03 10:00:00',
        'tags' => ['Kotlin', 'Android', 'Android Studio'],
    ],
    [
        'title' => 'Principles for Treating Catholic Doctrine',
        'slug' => 'principles-for-treating-catholic-doctrine',
        'summary' => 'Working principles for writing and maintaining linked notes on Catholic doctrine with clarity, consistency, and fidelity to Church teaching.',
        'content' => <<<'MD'
This text defines the principles for writing and maintaining notes on Catholic doctrine and theology within theonary, in order to preserve clarity, consistency, and fidelity to Catholic teaching, for the glory of God and His Holy Church.

I aim to build an encyclopedic network of Catholic doctrine, faithfully presenting the Church's teaching through linked concepts, authoritative sources, and clear theological synthesis. The goal is not merely to summarize books, but to organize doctrine as a web of interconnected concepts that can be expanded, studied, and referenced.

Theology is not merely a collection of isolated truths. The Church's individual doctrines therefore must illuminate one another through meaningful relationships. This document, therefore, serves as a guide to make these relationships visible, searchable, and understandable.

## First Principles

### Truth before originality

The purpose of this treatment is to communicate Catholic teaching faithfully. Original explanations may clarify doctrine, but they must never alter or replace it. Generally, original explanations do not have authoritative sources while others do.

### One main concept per note

Each note should focus on one primary theological concept whenever practical. Related concepts should be connected through links instead of duplicated.

### Collect before organizing, one proposition per bullet

When reading a source, first collect atomic theological propositions. Do not force a structure without sufficient content. Let the note be written naturally from collected propositions using the inbox method.

The inbox should contain distinct theological claims. Each bullet should communicate one idea. For example:

- Faith is man's adequate response to God's self-revelation. (CCC 26; 142.)
- Faith is possible because of and presupposes man's inherent capacity for God. (Cf. CCC 27.)

### Synthesize after collecting

Only after sufficient propositions have been gathered should they be organized into coherent paragraphs.

> Faith is man's adequate response to God's self-revelation. It presupposes man's inherent capacity for God and is made possible because of it.

### Express relationships

Because theology is more than a collection of isolated truths, concepts must connect to one another through links whenever appropriate. These links should appear within concepts that genuinely depend on other concepts. Avoid creating links in concept notes solely for navigation.

> Divine Revelation is God's self-disclosure by which He makes known Himself and His will. It is transmitted through Sacred Scripture and Sacred Tradition, which together preserve and hand on the deposit of faith entrusted to the Church.

### Preserve sources

Every theological claim should be traceable to its source. Whenever practical, include references to:

- Sacred Scripture
- Catechism of the Catholic Church
- Ecumenical Councils
- Papal documents
- Church Fathers
- Doctors of the Church

For example:

- DV 5; CCC 143.
- Cf. Rom 1:5, 16:26; CCC 26, 142.
- CCC 150; cf. Jer 17:5-6; Ps 40:5; 146:3-4.
- CCC 152; cf. Trinity.
- St. Thomas Aquinas, STh II-II, 2, 9, resp.

### Distinguish authority

Clearly distinguish between magisterial teaching, common theological opinion, and personal synthesis through references, attribution, or footnotes. Catholic notes must explain the Church's teaching, not substitute for it.

### Prefer precision

Use precise theological language. Define terms carefully. Avoid unnecessary ambiguity.

### Grow organically

Notes are never considered finished. New propositions, sources, distinctions, and connections may be added as understanding grows.

## General flow

Therefore, the order of writing roughly becomes:

1. Read.
2. Extract and collect atomic propositions.
3. Record and footnote sources.
4. Link related concepts.
5. Organize propositions.
6. Write theological synthesis.
7. Revise as new knowledge is acquired.
MD,
        'category_id' => $categoryIds['catholic-doctrine'],
        'publish_status' => 'published',
        'featured' => 1,
        'published_at' => '2026-06-15 10:00:00',
        'tags' => ['Catholic Doctrine', 'Theology', 'Knowledge Management', 'Writing'],
    ],
];

foreach ($articles as $article) {
    $tags = $article['tags'];
    unset($article['tags']);
    $id = Database::insert('articles', $article);
    seed_attach_tags('article', $id, $tags, $tagIds);
}

// ---------------------------------------------------------------------------
// Social links (no email is published)
// ---------------------------------------------------------------------------
$socialLinks = [
    ['label' => 'GitHub', 'url' => 'https://github.com/TheoDrHashiriya', 'icon' => 'github', 'sort_order' => 1, 'is_active' => 1],
    ['label' => 'GitHub (theologicos)', 'url' => 'https://github.com/theologicos', 'icon' => 'github', 'sort_order' => 2, 'is_active' => 1],
    ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/theo-adanza-83750b3a8/', 'icon' => 'linkedin', 'sort_order' => 3, 'is_active' => 1],
    ['label' => 'theonary', 'url' => 'https://theonary.vercel.app/', 'icon' => 'globe', 'sort_order' => 4, 'is_active' => 1],
    ['label' => 'interngarden', 'url' => 'https://interngarden.vercel.app/', 'icon' => 'globe', 'sort_order' => 5, 'is_active' => 1],
];
foreach ($socialLinks as $link) {
    Database::insert('social_links', $link);
}

// ---------------------------------------------------------------------------
// Done
// ---------------------------------------------------------------------------
$counts = [
    'users' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM users')['c'] ?? 0),
    'pages' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM pages')['c'] ?? 0),
    'projects' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM projects')['c'] ?? 0),
    'articles' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM articles')['c'] ?? 0),
    'experiences' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM experiences')['c'] ?? 0),
    'education' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM education')['c'] ?? 0),
    'skills' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM skills')['c'] ?? 0),
    'categories' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM categories')['c'] ?? 0),
    'tags' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM tags')['c'] ?? 0),
    'social_links' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM social_links')['c'] ?? 0),
];

echo "Seed complete.\n";
foreach ($counts as $name => $count) {
    echo sprintf("  %-14s %d\n", $name, $count);
}
echo "  admin          {$adminEmail}\n";
echo "Sign in at /admin/login using the ADMIN_PASSWORD from .env.\n";
