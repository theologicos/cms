<?php
/**
 * @var array<string, string> $settings
 * @var array<string, string> $errors
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">System</p>
        <h1>Site settings</h1>
        <p class="page-desc">Identity, footer and contact page copy used across the public site.</p>
    </div>
    <div class="head-actions">
        <a class="btn" href="<?= e(url('')) ?>" target="_blank" rel="noopener">Open website ↗</a>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="flash flash-error"><span>Please review the highlighted fields below.</span></div>
<?php endif; ?>

<form method="post" action="<?= e(url('admin/settings')) ?>" class="form-layout" novalidate>
    <?= csrf_field() ?>
    <div class="form-main">
        <section class="panel form-panel">
            <h2 class="panel-title">Site identity</h2>
            <div class="field">
                <label for="site_title">Site title <span class="req">*</span></label>
                <input type="text" id="site_title" name="site_title" value="<?= e(old('site_title', $settings['site_title'] ?? '')) ?>" required maxlength="100" class="<?= isset($errors['site_title']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['site_title'])): ?><p class="field-error"><?= e($errors['site_title']) ?></p><?php endif; ?>
                <p class="field-hint">Shown in the left sidebar brand, browser titles and footer.</p>
            </div>
            <div class="field">
                <label for="site_tagline">Tagline</label>
                <input type="text" id="site_tagline" name="site_tagline" value="<?= e(old('site_tagline', $settings['site_tagline'] ?? '')) ?>" maxlength="200" class="<?= isset($errors['site_tagline']) ? 'has-error' : '' ?>">
                <?php if (isset($errors['site_tagline'])): ?><p class="field-error"><?= e($errors['site_tagline']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="site_description">Site description</label>
                <textarea id="site_description" name="site_description" rows="3" maxlength="300"><?= e(old('site_description', $settings['site_description'] ?? '')) ?></textarea>
                <p class="field-hint">Used as the default meta description.</p>
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="owner_name">Owner name</label>
                    <input type="text" id="owner_name" name="owner_name" value="<?= e(old('owner_name', $settings['owner_name'] ?? '')) ?>" maxlength="120" class="<?= isset($errors['owner_name']) ? 'has-error' : '' ?>">
                </div>
                <div class="field">
                    <label for="owner_role">Owner role</label>
                    <input type="text" id="owner_role" name="owner_role" value="<?= e(old('owner_role', $settings['owner_role'] ?? '')) ?>" maxlength="200">
                </div>
            </div>
            <div class="field">
                <label for="owner_location">Owner location</label>
                <input type="text" id="owner_location" name="owner_location" value="<?= e(old('owner_location', $settings['owner_location'] ?? '')) ?>" maxlength="200">
            </div>
        </section>

        <section class="panel form-panel">
            <h2 class="panel-title">Contact page</h2>
            <div class="field">
                <label for="contact_content">Contact intro (Markdown)</label>
                <?php
                $editorName = 'contact_content';
                $editorId = 'contact_content';
                $editorValue = (string) old('contact_content', $settings['contact_content'] ?? '');
                $editorRows = 12;
                include BASE_DIR . '/app/Views/admin/partials/markdown-editor.php';
                ?>
                <?php if (isset($errors['contact_content'])): ?><p class="field-error"><?= e($errors['contact_content']) ?></p><?php endif; ?>
                <p class="field-hint">Contact channels (social links marked active) are listed automatically below this text.</p>
            </div>
        </section>
    </div>

    <aside class="form-side">
        <section class="panel form-panel">
            <h2 class="panel-title">Footer</h2>
            <div class="field">
                <label for="footer_text">Footer text</label>
                <textarea id="footer_text" name="footer_text" rows="4" maxlength="500"><?= e(old('footer_text', $settings['footer_text'] ?? '')) ?></textarea>
                <?php if (isset($errors['footer_text'])): ?><p class="field-error"><?= e($errors['footer_text']) ?></p><?php endif; ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block">Save settings</button>
            </div>
        </section>
        <section class="panel form-panel">
            <h2 class="panel-title">Quick reference</h2>
            <ul class="plain-list">
                <li>Navigation labels come from built-in sections.</li>
                <li>Social links are edited under <a href="<?= e(url('admin/social-links')) ?>">Social links</a>.</li>
                <li>Home and About copy live under <a href="<?= e(url('admin/pages')) ?>">Pages</a>.</li>
            </ul>
        </section>
    </aside>
</form>
