<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Request;
use App\Core\Response;
use App\Models\Skill;

final class SkillController extends FrontController
{
    public function index(Request $request): Response|string
    {
        $skills = Skill::published();
        return $this->render('skills', [
            'skills' => $skills,
            'grouped' => Skill::groupByCategory($skills),
        ], [
            'title' => 'Skills — ' . setting('site_title', 'theologicos'),
            'metaDescription' => 'Languages, frameworks, tools and concepts used by Theodore Adanza.',
            'breadcrumbs' => [['label' => 'skills', 'url' => url('skills')]],
            'pageClass' => 'page-list',
        ]);
    }
}
