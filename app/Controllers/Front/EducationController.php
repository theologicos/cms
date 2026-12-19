<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Request;
use App\Core\Response;
use App\Models\Education;

final class EducationController extends FrontController
{
    public function index(Request $request): Response|string
    {
        return $this->render('education', [
            'entries' => Education::published(),
        ], [
            'title' => 'Education — ' . setting('site_title', 'theologicos'),
            'metaDescription' => 'Academic background of Theodore Adanza.',
            'breadcrumbs' => [['label' => 'education', 'url' => url('education')]],
            'pageClass' => 'page-list',
        ]);
    }
}
