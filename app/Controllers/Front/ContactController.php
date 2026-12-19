<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Request;
use App\Core\Response;

final class ContactController extends FrontController
{
    public function index(Request $request): Response|string
    {
        $content = $this->content((string) setting(
            'contact_content',
            "## Get in touch\n\nI am always glad to connect about software projects, internships, or shared interests in computer science, knowledge management, and Catholic theology.\n\nUse the links below to reach me."
        ));

        return $this->render('contact', [
            'contactHtml' => $content['html'],
            'links' => \App\Services\NavigationService::socialLinks(),
            'settings' => \App\Services\NavigationService::settings(),
        ], [
            'title' => 'Contact — ' . setting('site_title', 'theologicos'),
            'metaDescription' => 'Contact Theodore Adanza through GitHub or LinkedIn.',
            'toc' => $content['toc'],
            'breadcrumbs' => [['label' => 'contact', 'url' => url('contact')]],
            'pageClass' => 'page-doc',
        ]);
    }
}
