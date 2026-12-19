<?php
/**
 * Reusable Markdown editor with toolbar, preview tab and live preview.
 *
 * Expected variables:
 * @var string $editorName
 * @var string $editorId
 * @var string $editorValue
 * @var int    $editorRows
 * @var string $editorPlaceholder
 */
$editorRows = $editorRows ?? 22;
$editorPlaceholder = $editorPlaceholder ?? 'Write in Markdown…';
$toolbar = [
    ['label' => 'B', 'title' => 'Bold', 'before' => '**', 'after' => '**', 'class' => 'md-btn-bold'],
    ['label' => 'I', 'title' => 'Italic', 'before' => '*', 'after' => '*', 'class' => 'md-btn-italic'],
    ['label' => 'H', 'title' => 'Heading', 'before' => '## ', 'after' => '', 'class' => 'md-btn-heading'],
    ['label' => 'Link', 'title' => 'Link', 'before' => '[', 'after' => '](https://)', 'class' => ''],
    ['label' => 'List', 'title' => 'List', 'before' => "- ", 'after' => '', 'class' => ''],
    ['label' => 'Quote', 'title' => 'Blockquote', 'before' => "> ", 'after' => '', 'class' => ''],
    ['label' => 'Code', 'title' => 'Inline code', 'before' => '`', 'after' => '`', 'class' => 'md-btn-mono'],
    ['label' => '{ }', 'title' => 'Code block', 'before' => "```\n", 'after' => "\n```", 'class' => 'md-btn-mono'],
];
?>
<div class="md-editor" data-md-editor>
    <div class="md-tabs" role="tablist" aria-label="Editor mode">
        <button type="button" class="md-tab is-active" role="tab" aria-selected="true" data-md-tab="write">Write</button>
        <button type="button" class="md-tab" role="tab" aria-selected="false" data-md-tab="preview">Preview</button>
        <span class="md-mode-hint">Markdown</span>
    </div>

    <div class="md-pane" data-md-pane="write">
        <div class="md-toolbar" role="toolbar" aria-label="Markdown formatting">
            <?php foreach ($toolbar as $tool): ?>
                <button type="button" class="md-tool<?= $tool['class'] !== '' ? ' ' . e($tool['class']) : '' ?>" title="<?= e($tool['title']) ?>" aria-label="<?= e($tool['title']) ?>" data-md-before="<?= e($tool['before']) ?>" data-md-after="<?= e($tool['after']) ?>"><?= e($tool['label']) ?></button>
            <?php endforeach; ?>
        </div>
        <textarea id="<?= e($editorId) ?>" name="<?= e($editorName) ?>" rows="<?= (int) $editorRows ?>" class="md-textarea" placeholder="<?= e($editorPlaceholder) ?>" data-md-input><?= e($editorValue) ?></textarea>
    </div>

    <div class="md-pane" data-md-pane="preview" hidden>
        <div class="md-preview markdown markdown-rendered" data-md-preview>
            <p class="md-preview-empty">Nothing to preview yet.</p>
        </div>
    </div>

    <p class="field-hint">Supports headings, lists, links, images, tables, blockquotes, inline formatting and fenced code blocks. Raw HTML is escaped for safety.</p>
</div>
