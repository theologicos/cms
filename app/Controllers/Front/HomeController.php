<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Models\Article;
use App\Models\Experience;
use App\Models\Page;
use App\Models\Project;
use App\Models\Skill;

final class HomeController extends FrontController
{
    public function index(Request $request): Response|string
    {
        $preview = $this->isPreview($request);
        $home = Page::findPublishedBySlug('home');
        if (($home === null || $home['publish_status'] !== 'published') && $preview) {
            $home = Page::findBySlug('home');
        }
        if ($home === null && !$preview) {
            // Fall back to the first published page or a minimal landing.
            $home = Page::findPublishedBySlug('about');
        }
        if ($home !== null && ($home['publish_status'] ?? 'draft') !== 'published' && !$preview) {
            $home = null;
        }

        $projects = Project::featuredPublished(4);
        if ($projects === []) {
            $projects = array_slice(Project::published(), 0, 4);
        }
        $articles = Article::featuredPublished(3);
        if ($articles === []) {
            $articles = array_slice(Article::published(), 0, 3);
        }
        $experiences = array_slice(Experience::published(), 0, 2);
        $skills = array_slice(Skill::published(), 0, 12);

        $content = $home !== null
            ? $this->content((string) ($home['content'] ?? ''), $preview && $home['publish_status'] !== 'published')
            : ['html' => '', 'toc' => []];

        return $this->render('home', [
            'home' => $home,
            'homeHtml' => $content['html'],
            'projects' => $projects,
            'articles' => $articles,
            'experiences' => $experiences,
            'skills' => $skills,
        ], [
            'title' => $home !== null ? (($home['meta_title'] ?: $home['title']) . ' — ' . (setting('site_title', 'theologicos'))) : (setting('site_title', 'theologicos')),
            'metaDescription' => $home !== null ? (string) ($home['meta_description'] ?: $home['excerpt']) : (string) setting('site_description', ''),
            'pageClass' => 'page-home',
            'toc' => $content['toc'],
            'readingTime' => $home !== null ? $this->readingTime((string) $home['content']) : 0,
            'breadcrumbs' => [],
        ]);
    }
}
