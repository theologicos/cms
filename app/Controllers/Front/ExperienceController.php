<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Request;
use App\Core\Response;
use App\Models\Experience;

final class ExperienceController extends FrontController
{
    public function index(Request $request): Response|string
    {
        $experiences = Experience::published();
        return $this->render('experience', [
            'experiences' => $experiences,
        ], [
            'title' => 'Experience — ' . setting('site_title', 'theologicos'),
            'metaDescription' => 'Internship and professional experience of Theodore Adanza.',
            'breadcrumbs' => [['label' => 'experience', 'url' => url('experience')]],
            'pageClass' => 'page-list',
        ]);
    }
}
