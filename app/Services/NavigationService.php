<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Article;
use App\Models\Page;
use App\Models\Project;
use App\Models\Setting;
use App\Models\SocialLink;

/**
 * Builds shared data for public layouts: explorer tree and site metadata.
 */
final class NavigationService
{
    /** @return array<string, string> */
    public static function settings(): array
    {
        return Setting::all();
    }

    /** @return array<int, array<string, mixed>> */
    public static function socialLinks(): array
    {
        return SocialLink::activeOrdered();
    }

    /**
     * Explorer tree inspired by a UNIX directory listing.
     *
     * @return array{items: array<int, array<string, mixed>>}
     */
    public static function explorer(): array
    {
        $projects = Project::published();
        $articles = Article::published();
        $pages = Page::published();

        $customPages = [];
        foreach ($pages as $page) {
            if (!in_array($page['slug'], ['home', 'about'], true)) {
                $customPages[] = [
                    'label' => $page['title'],
                    'url' => url('pages/' . rawurlencode((string) $page['slug'])),
                    'active' => is_current('pages/' . $page['slug']),
                ];
            }
        }

        $projectChildren = [];
        foreach ($projects as $project) {
            $projectChildren[] = [
                'label' => (string) $project['title'],
                'url' => url('projects/' . rawurlencode((string) $project['slug'])),
                'active' => is_current('projects/' . $project['slug']),
            ];
        }

        $writingChildren = [];
        foreach ($articles as $article) {
            $writingChildren[] = [
                'label' => (string) $article['title'],
                'url' => url('writing/' . rawurlencode((string) $article['slug'])),
                'active' => is_current('writing/' . $article['slug']),
            ];
        }

        $items = [
            ['label' => '~', 'url' => url(''), 'active' => is_current('')],
            ['label' => 'about', 'url' => url('about'), 'active' => is_current('about')],
            [
                'label' => 'projects',
                'url' => url('projects'),
                'active' => is_current('projects'),
                'children' => $projectChildren,
                'open' => is_current('projects'),
            ],
            ['label' => 'experience', 'url' => url('experience'), 'active' => is_current('experience')],
            ['label' => 'education', 'url' => url('education'), 'active' => is_current('education')],
            ['label' => 'skills', 'url' => url('skills'), 'active' => is_current('skills')],
            [
                'label' => 'writing',
                'url' => url('writing'),
                'active' => is_current('writing'),
                'children' => $writingChildren,
                'open' => is_current('writing'),
            ],
            ['label' => 'contact', 'url' => url('contact'), 'active' => is_current('contact')],
            ['label' => 'tags', 'url' => url('tags'), 'active' => is_current('tags')],
        ];

        foreach ($customPages as $page) {
            $items[] = $page;
        }

        return ['items' => $items];
    }
}
