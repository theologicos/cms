<?php

declare(strict_types=1);

use App\Controllers\Admin\ArticleController as AdminArticleController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\EducationController as AdminEducationController;
use App\Controllers\Admin\ExperienceController as AdminExperienceController;
use App\Controllers\Admin\MediaController as AdminMediaController;
use App\Controllers\Admin\PageController as AdminPageController;
use App\Controllers\Admin\PreviewController;
use App\Controllers\Admin\ProfileController;
use App\Controllers\Admin\ProjectController as AdminProjectController;
use App\Controllers\Admin\SettingController;
use App\Controllers\Admin\SkillController as AdminSkillController;
use App\Controllers\Admin\SocialLinkController;
use App\Controllers\Admin\TagController as AdminTagController;
use App\Controllers\Admin\UserController;
use App\Controllers\Api\V1Controller;
use App\Controllers\Front\CategoryController;
use App\Controllers\Front\ContactController;
use App\Controllers\Front\EducationController;
use App\Controllers\Front\ExperienceController;
use App\Controllers\Front\HomeController;
use App\Controllers\Front\PageController;
use App\Controllers\Front\ProjectController;
use App\Controllers\Front\SearchController;
use App\Controllers\Front\SkillController;
use App\Controllers\Front\TagController;
use App\Controllers\Front\WritingController;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;

/** @var Router $router */

// ---------------------------------------------------------------------------
// Public site
// ---------------------------------------------------------------------------
$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [PageController::class, 'about']);
$router->get('/pages/{slug}', [PageController::class, 'show']);

$router->get('/projects', [ProjectController::class, 'index']);
$router->get('/projects/{slug}', [ProjectController::class, 'show']);

$router->get('/experience', [ExperienceController::class, 'index']);
$router->get('/education', [EducationController::class, 'index']);
$router->get('/skills', [SkillController::class, 'index']);

$router->get('/writing', [WritingController::class, 'index']);
$router->get('/writing/{slug}', [WritingController::class, 'show']);

$router->get('/tags', [TagController::class, 'index']);
$router->get('/tags/{slug}', [TagController::class, 'show']);
$router->get('/categories/{slug}', [CategoryController::class, 'show']);

$router->get('/contact', [ContactController::class, 'index']);
$router->get('/api/search', [SearchController::class, 'index']);

// ---------------------------------------------------------------------------
// JSON API (v1) — reads are public, writes require the API_TOKEN bearer token
// ---------------------------------------------------------------------------
$router->get('/api/v1/health', [V1Controller::class, 'health']);
$router->get('/api/v1/projects', [V1Controller::class, 'projects']);
$router->get('/api/v1/projects/{slug}', [V1Controller::class, 'project']);
$router->get('/api/v1/articles', [V1Controller::class, 'articles']);
$router->get('/api/v1/articles/{slug}', [V1Controller::class, 'article']);
$router->post('/api/v1/articles', [V1Controller::class, 'createArticle']);

// ---------------------------------------------------------------------------
// Admin authentication
// ---------------------------------------------------------------------------
$router->get('/admin/login', [AuthController::class, 'loginForm'], [GuestMiddleware::class]);
$router->post('/admin/login', [AuthController::class, 'login'], [GuestMiddleware::class]);
$router->post('/admin/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

// ---------------------------------------------------------------------------
// Admin panel (auth required)
// ---------------------------------------------------------------------------
$auth = [AuthMiddleware::class];

$router->get('/admin', [DashboardController::class, 'index'], $auth);

// Pages
$router->get('/admin/pages', [AdminPageController::class, 'index'], $auth);
$router->get('/admin/pages/create', [AdminPageController::class, 'create'], $auth);
$router->post('/admin/pages', [AdminPageController::class, 'store'], $auth);
$router->get('/admin/pages/{id}/edit', [AdminPageController::class, 'edit'], $auth);
$router->post('/admin/pages/{id}', [AdminPageController::class, 'update'], $auth);
$router->post('/admin/pages/{id}/delete', [AdminPageController::class, 'destroy'], $auth);

// Projects
$router->get('/admin/projects', [AdminProjectController::class, 'index'], $auth);
$router->get('/admin/projects/create', [AdminProjectController::class, 'create'], $auth);
$router->post('/admin/projects', [AdminProjectController::class, 'store'], $auth);
$router->get('/admin/projects/{id}/edit', [AdminProjectController::class, 'edit'], $auth);
$router->post('/admin/projects/{id}', [AdminProjectController::class, 'update'], $auth);
$router->post('/admin/projects/{id}/delete', [AdminProjectController::class, 'destroy'], $auth);

// Writing / articles
$router->get('/admin/articles', [AdminArticleController::class, 'index'], $auth);
$router->get('/admin/articles/create', [AdminArticleController::class, 'create'], $auth);
$router->post('/admin/articles', [AdminArticleController::class, 'store'], $auth);
$router->get('/admin/articles/{id}/edit', [AdminArticleController::class, 'edit'], $auth);
$router->post('/admin/articles/{id}', [AdminArticleController::class, 'update'], $auth);
$router->post('/admin/articles/{id}/delete', [AdminArticleController::class, 'destroy'], $auth);

// Experience
$router->get('/admin/experiences', [AdminExperienceController::class, 'index'], $auth);
$router->get('/admin/experiences/create', [AdminExperienceController::class, 'create'], $auth);
$router->post('/admin/experiences', [AdminExperienceController::class, 'store'], $auth);
$router->get('/admin/experiences/{id}/edit', [AdminExperienceController::class, 'edit'], $auth);
$router->post('/admin/experiences/{id}', [AdminExperienceController::class, 'update'], $auth);
$router->post('/admin/experiences/{id}/delete', [AdminExperienceController::class, 'destroy'], $auth);

// Education
$router->get('/admin/education', [AdminEducationController::class, 'index'], $auth);
$router->get('/admin/education/create', [AdminEducationController::class, 'create'], $auth);
$router->post('/admin/education', [AdminEducationController::class, 'store'], $auth);
$router->get('/admin/education/{id}/edit', [AdminEducationController::class, 'edit'], $auth);
$router->post('/admin/education/{id}', [AdminEducationController::class, 'update'], $auth);
$router->post('/admin/education/{id}/delete', [AdminEducationController::class, 'destroy'], $auth);

// Skills
$router->get('/admin/skills', [AdminSkillController::class, 'index'], $auth);
$router->get('/admin/skills/create', [AdminSkillController::class, 'create'], $auth);
$router->post('/admin/skills', [AdminSkillController::class, 'store'], $auth);
$router->get('/admin/skills/{id}/edit', [AdminSkillController::class, 'edit'], $auth);
$router->post('/admin/skills/{id}', [AdminSkillController::class, 'update'], $auth);
$router->post('/admin/skills/{id}/delete', [AdminSkillController::class, 'destroy'], $auth);

// Categories
$router->get('/admin/categories', [AdminCategoryController::class, 'index'], $auth);
$router->get('/admin/categories/create', [AdminCategoryController::class, 'create'], $auth);
$router->post('/admin/categories', [AdminCategoryController::class, 'store'], $auth);
$router->get('/admin/categories/{id}/edit', [AdminCategoryController::class, 'edit'], $auth);
$router->post('/admin/categories/{id}', [AdminCategoryController::class, 'update'], $auth);
$router->post('/admin/categories/{id}/delete', [AdminCategoryController::class, 'destroy'], $auth);

// Tags
$router->get('/admin/tags', [AdminTagController::class, 'index'], $auth);
$router->get('/admin/tags/create', [AdminTagController::class, 'create'], $auth);
$router->post('/admin/tags', [AdminTagController::class, 'store'], $auth);
$router->get('/admin/tags/{id}/edit', [AdminTagController::class, 'edit'], $auth);
$router->post('/admin/tags/{id}', [AdminTagController::class, 'update'], $auth);
$router->post('/admin/tags/{id}/delete', [AdminTagController::class, 'destroy'], $auth);

// Social links
$router->get('/admin/social-links', [SocialLinkController::class, 'index'], $auth);
$router->get('/admin/social-links/create', [SocialLinkController::class, 'create'], $auth);
$router->post('/admin/social-links', [SocialLinkController::class, 'store'], $auth);
$router->get('/admin/social-links/{id}/edit', [SocialLinkController::class, 'edit'], $auth);
$router->post('/admin/social-links/{id}', [SocialLinkController::class, 'update'], $auth);
$router->post('/admin/social-links/{id}/delete', [SocialLinkController::class, 'destroy'], $auth);

// Settings
$router->get('/admin/settings', [SettingController::class, 'index'], $auth);
$router->post('/admin/settings', [SettingController::class, 'update'], $auth);

// Users
$router->get('/admin/users', [UserController::class, 'index'], $auth);
$router->get('/admin/users/create', [UserController::class, 'create'], $auth);
$router->post('/admin/users', [UserController::class, 'store'], $auth);
$router->get('/admin/users/{id}/edit', [UserController::class, 'edit'], $auth);
$router->post('/admin/users/{id}', [UserController::class, 'update'], $auth);
$router->post('/admin/users/{id}/delete', [UserController::class, 'destroy'], $auth);

// Media library
$router->get('/admin/media', [AdminMediaController::class, 'index'], $auth);
$router->post('/admin/media', [AdminMediaController::class, 'store'], $auth);
$router->post('/admin/media/{id}', [AdminMediaController::class, 'update'], $auth);
$router->post('/admin/media/{id}/delete', [AdminMediaController::class, 'destroy'], $auth);

// Profile & markdown preview
$router->get('/admin/profile', [ProfileController::class, 'edit'], $auth);
$router->post('/admin/profile', [ProfileController::class, 'update'], $auth);
$router->post('/admin/profile/password', [ProfileController::class, 'password'], $auth);
$router->post('/admin/preview', [PreviewController::class, 'preview'], $auth);
