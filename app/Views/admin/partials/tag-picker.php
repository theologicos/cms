<?php
/**
 * @var array<int, array<string, mixed>> $allTags
 * @var array<int, int> $selectedTagIds
 */
$selected = array_map('intval', (array) old('tag_ids', $selectedTagIds));
?>
<div class="field">
    <label>Tags</label>
    <?php if ($allTags !== []): ?>
        <div class="checkbox-grid">
            <?php foreach ($allTags as $tag): ?>
                <label class="check-item">
                    <input type="checkbox" name="tag_ids[]" value="<?= (int) $tag['id'] ?>"<?= in_array((int) $tag['id'], $selected, true) ? ' checked' : '' ?>>
                    <span><?= e((string) $tag['name']) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="field-hint">No tags exist yet. Add some below or create them under Tags.</p>
    <?php endif; ?>
    <label class="sub-label" for="new_tags">Add new tags</label>
    <input type="text" id="new_tags" name="new_tags" value="<?= e(old('new_tags')) ?>" placeholder="e.g. php, internship, linux">
    <p class="field-hint">Separate new tag names with commas. Existing tags are matched automatically.</p>
</div>
