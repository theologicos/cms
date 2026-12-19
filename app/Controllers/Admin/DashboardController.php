<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Models\Article;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Media;
use App\Models\Page;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Tag;
use App\Models\User;

final class DashboardController extends AdminController
{
    public function index(Request $request): Response|string
    {
        $recentProjects = Database::fetchAll(
            'SELECT id, title, slug, publish_status, updated_at FROM projects ORDER BY updated_at DESC LIMIT 5'
        );
        $recentArticles = Database::fetchAll(
            'SELECT id, title, slug, publish_status, updated_at FROM articles ORDER BY updated_at DESC LIMIT 5'
        );
        $recentPages = Database::fetchAll(
            'SELECT id, title, slug, publish_status, updated_at FROM pages ORDER BY updated_at DESC LIMIT 5'
        );

        return $this->view('dashboard', [
            'counts' => [
                'projects' => count(Project::all()),
                'projects_published' => $this->countPublished('projects'),
                'articles' => count(Article::all()),
                'articles_published' => $this->countPublished('articles'),
                'experiences' => count(Experience::all()),
                'education' => count(Education::all()),
                'skills' => count(Skill::all()),
                'pages' => count(Page::all()),
                'pages_published' => $this->countPublished('pages'),
                'tags' => count(Tag::all()),
                'media' => count(Media::all()),
                'users' => User::count(),
            ],
            'recentProjects' => $recentProjects,
            'recentArticles' => $recentArticles,
            'recentPages' => $recentPages,
        ], [], 'Dashboard');
    }

    private function countPublished(string $table): int
    {
        $row = Database::fetch("SELECT COUNT(*) AS c FROM `$table` WHERE publish_status = 'published'");
        return (int) ($row['c'] ?? 0);
    }
}
