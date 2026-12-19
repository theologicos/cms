<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Setting;

final class SettingController extends AdminController
{
    private const FIELDS = [
        'site_title' => 100,
        'site_tagline' => 200,
        'site_description' => 300,
        'owner_name' => 120,
        'owner_role' => 200,
        'owner_location' => 200,
        'footer_text' => 500,
    ];

    public function index(Request $request): Response|string
    {
        return $this->view('settings/index', [
            'settings' => Setting::all(),
        ], $this->takeErrors(), 'Site settings');
    }

    public function update(Request $request): Response
    {
        $errors = [];
        $values = [];

        foreach (self::FIELDS as $key => $max) {
            $value = $request->string($key);
            if (mb_strlen($value) > $max) {
                $errors[$key] = 'This field must not exceed ' . $max . ' characters.';
            }
            $values[$key] = $value;
        }

        if (trim($values['site_title']) === '') {
            $errors['site_title'] = 'Site title is required.';
        }

        $contact = $request->string('contact_content');
        if (mb_strlen($contact) > 20000) {
            $errors['contact_content'] = 'Contact content is too long.';
        }
        $values['contact_content'] = $contact;

        if ($errors !== []) {
            $this->rememberErrors($errors);
            $this->rememberInput($values);
            Flash::error('Please correct the highlighted fields.');
            return $this->redirect('admin/settings');
        }

        Setting::setMany($values);
        Session::remove('_old_input');
        Flash::success('Settings saved.');
        return $this->redirect('admin/settings');
    }
}
