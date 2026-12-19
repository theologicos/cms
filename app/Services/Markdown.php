<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Small, dependency-free Markdown renderer for portfolio content.
 *
 * Raw HTML is always escaped. Supported syntax: headings, paragraphs,
 * bold/italic/strikethrough, inline code, fenced code blocks, links, images,
 * blockquotes, ordered/unordered lists (with nesting), tables and horizontal rules.
 */
final class Markdown
{
    /**
     * @return array{html: string, toc: array<int, array{id: string, text: string, level: int}>}
     */
    public static function renderWithToc(string $text): array
    {
        $text = str_replace(["\r\n", "\r", "\0", "\x1A"], ["\n", "\n", '', ''], $text);
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text) ?? $text;
        $lines = explode("\n", str_replace("\t", '    ', $text));

        $toc = [];
        $usedIds = [];
        $html = self::parseBlocks($lines, $toc, $usedIds);

        return ['html' => $html, 'toc' => $toc];
    }

    public static function render(string $text): string
    {
        return self::renderWithToc($text)['html'];
    }

    public static function plainText(string $text): string
    {
        $text = preg_replace('/```.*?```/s', ' ', $text) ?? $text;
        $text = preg_replace('/`([^`]*)`/', '$1', $text) ?? $text;
        $text = preg_replace('/!\[([^\]]*)\]\([^)]*\)/', '$1', $text) ?? $text;
        $text = preg_replace('/\[([^\]]+)\]\([^)]*\)/', '$1', $text) ?? $text;
        $text = preg_replace('/^\s{0,3}(#{1,6}|>|[-*+]|\d+[.)])\s*/m', '', $text) ?? $text;
        $text = preg_replace('/^\s*\|?[\s:|-]+\|[\s:|-]*$/m', ' ', $text) ?? $text;
        $text = str_replace(['**', '__', '~~', '*', '`', '|'], ['', '', '', '', '', ' '], $text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
        return trim($text);
    }

    /**
     * @param array<int, string> $lines
     * @param array<int, array{id: string, text: string, level: int}> $toc
     * @param array<string, int> $usedIds
     */
    private static function parseBlocks(array $lines, array &$toc, array &$usedIds): string
    {
        $html = '';
        $count = count($lines);
        $i = 0;

        while ($i < $count) {
            $line = $lines[$i];

            // Blank line.
            if (trim($line) === '') {
                $i++;
                continue;
            }

            // Fenced code block.
            if (preg_match('/^\s{0,3}(`{3,}|~{3,})\s*([A-Za-z0-9_+\-]*)\s*$/', $line, $m)) {
                $fence = $m[1];
                $fenceChar = $fence[0];
                $fenceLen = strlen($fence);
                $lang = $m[2];
                $code = [];
                $i++;
                $closing = '/^\s{0,3}' . preg_quote($fenceChar, '/') . '{' . $fenceLen . ',}\s*$/';
                while ($i < $count && !preg_match($closing, $lines[$i])) {
                    $code[] = $lines[$i];
                    $i++;
                }
                if ($i < $count) {
                    $i++; // skip closing fence
                }
                $langAttr = $lang !== '' ? ' data-lang="' . e($lang) . '"' : '';
                $class = $lang !== '' ? ' class="language-' . e($lang) . '"' : '';
                $label = $lang !== '' ? '<span class="code-lang">' . e($lang) . '</span>' : '';
                $html .= '<div class="code-block">' . $label . '<pre' . $langAttr . '><code' . $class . '>'
                    . e(implode("\n", $code)) . '</code></pre></div>' . "\n";
                continue;
            }

            // ATX heading.
            if (preg_match('/^\s{0,3}(#{1,6})\s+(.+?)\s*#*\s*$/', $line, $m)) {
                $level = strlen($m[1]);
                $inner = self::inline($m[2]);
                $plain = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $idBase = slugify($plain);
                $id = $idBase;
                if (isset($usedIds[$id])) {
                    $usedIds[$id]++;
                    $id = $idBase . '-' . $usedIds[$id];
                } else {
                    $usedIds[$id] = 1;
                }
                if (in_array($level, [2, 3], true) && $plain !== '') {
                    $toc[] = ['id' => $id, 'text' => $plain, 'level' => $level];
                }
                $html .= '<h' . $level . ' id="' . e($id) . '">' . $inner
                    . '<a class="heading-anchor" href="#' . e($id) . '" aria-hidden="true" tabindex="-1">#</a></h' . $level . '>' . "\n";
                $i++;
                continue;
            }

            // Horizontal rule.
            if (preg_match('/^\s{0,3}([-*_])(?:\s*\1){2,}\s*$/', $line)) {
                $html .= "<hr>\n";
                $i++;
                continue;
            }

            // Blockquote.
            if (preg_match('/^\s{0,3}>\s?(.*)$/', $line)) {
                $quoteLines = [];
                while ($i < $count && preg_match('/^\s{0,3}>\s?(.*)$/', $lines[$i], $qm)) {
                    $quoteLines[] = $qm[1];
                    $i++;
                }
                $inner = self::parseBlocks($quoteLines, $toc, $usedIds);
                $html .= '<blockquote>' . "\n" . $inner . "</blockquote>\n";
                continue;
            }

            // List (ordered or unordered).
            if (self::matchListItem($line) !== null) {
                $html .= self::parseList($lines, $i, $toc, $usedIds) . "\n";
                continue;
            }

            // Table.
            if (self::isTableStart($lines, $i)) {
                $html .= self::parseTable($lines, $i) . "\n";
                continue;
            }

            // Paragraph: consume until blank line or another block starter.
            $paragraph = [];
            while ($i < $count && trim($lines[$i]) !== '' && !self::isBlockStart($lines, $i)) {
                $paragraph[] = $lines[$i];
                $i++;
            }
            if ($paragraph === []) {
                // Safety: never stall on an unrecognised line.
                $paragraph[] = $lines[$i];
                $i++;
            }
            $html .= '<p>' . self::inline(trim(implode("\n", $paragraph))) . "</p>\n";
        }

        return rtrim($html);
    }

    /**
     * @param array<int, string> $lines
     * @return array{indent: int, ordered: bool, marker: string, content: string}|null
     */
    private static function matchListItem(string $line): ?array
    {
        if (!preg_match('/^(\s{0,12})([-*+]|\d{1,9}[.)])\s+(.*)$/', $line, $m)) {
            return null;
        }
        return [
            'indent' => strlen($m[1]),
            'ordered' => (bool) preg_match('/^\d/', $m[2]),
            'marker' => $m[2],
            'content' => $m[3],
        ];
    }

    /**
     * @param array<int, string> $lines
     * @param array<int, array{id: string, text: string, level: int}> $toc
     * @param array<string, int> $usedIds
     */
    private static function parseList(array $lines, int &$i, array &$toc, array &$usedIds): string
    {
        $count = count($lines);
        $first = self::matchListItem($lines[$i]);
        if ($first === null) {
            return '';
        }
        $baseIndent = $first['indent'];
        $ordered = $first['ordered'];
        $start = $ordered ? (int) rtrim($first['marker'], '.)') : 1;
        $items = [];
        $tag = $ordered ? 'ol' : 'ul';
        $open = '<' . $tag . ($ordered && $start !== 1 ? ' start="' . $start . '"' : '') . '>';

        while ($i < $count) {
            $line = $lines[$i];
            if (trim($line) === '') {
                // Allow a single blank line between items of the same list.
                $lookahead = $i + 1;
                while ($lookahead < $count && trim($lines[$lookahead]) === '') {
                    $lookahead++;
                }
                if ($lookahead < $count) {
                    $next = self::matchListItem($lines[$lookahead]);
                    if ($next !== null && $next['indent'] >= $baseIndent && $next['ordered'] === $ordered) {
                        $i = $lookahead;
                        continue;
                    }
                }
                break;
            }

            $item = self::matchListItem($line);
            if ($item === null) {
                // Continuation line of the previous item.
                if ($items !== [] && preg_match('/^\s{2,}\S/', $line)) {
                    $idx = count($items) - 1;
                    $items[$idx] .= ' ' . self::inline(trim($line));
                    $i++;
                    continue;
                }
                break;
            }

            if ($item['indent'] < $baseIndent) {
                break;
            }

            if ($item['indent'] > $baseIndent) {
                // Nested list belongs to the previous item.
                if ($items === []) {
                    break;
                }
                $nested = self::parseList($lines, $i, $toc, $usedIds);
                $items[count($items) - 1] .= $nested;
                continue;
            }

            if ($item['ordered'] !== $ordered) {
                break;
            }

            $content = self::inline($item['content']);
            $items[] = $content;
            $i++;
        }

        $html = $open;
        foreach ($items as $itemHtml) {
            $html .= '<li>' . $itemHtml . '</li>';
        }
        $html .= '</' . $tag . '>';
        return $html;
    }

    /** @param array<int, string> $lines */
    private static function isTableStart(array $lines, int $i): bool
    {
        if (!isset($lines[$i + 1])) {
            return false;
        }
        if (!str_contains($lines[$i], '|') || !str_contains($lines[$i + 1], '|')) {
            return false;
        }
        return (bool) preg_match('/^\s*\|?\s*:?-{1,}:?\s*(\|\s*:?-{1,}:?\s*)+\|?\s*$/', $lines[$i + 1]);
    }

    /**
     * @param array<int, string> $lines
     */
    private static function parseTable(array $lines, int &$i): string
    {
        $count = count($lines);
        $header = self::splitTableRow($lines[$i]);
        $separator = self::splitTableRow($lines[$i + 1]);
        $i += 2;

        $alignments = [];
        foreach ($separator as $cell) {
            $cell = trim($cell);
            $left = str_starts_with($cell, ':');
            $right = str_ends_with($cell, ':');
            if ($left && $right) {
                $alignments[] = 'center';
            } elseif ($right) {
                $alignments[] = 'right';
            } elseif ($left) {
                $alignments[] = 'left';
            } else {
                $alignments[] = '';
            }
        }

        $html = '<div class="table-container"><table><thead><tr>';
        foreach ($header as $index => $cell) {
            $html .= '<th' . self::alignAttr($alignments[$index] ?? '') . '>' . self::inline(trim($cell)) . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        while ($i < $count && trim($lines[$i]) !== '' && str_contains($lines[$i], '|')) {
            $cells = self::splitTableRow($lines[$i]);
            $html .= '<tr>';
            foreach ($header as $index => $ignored) {
                $html .= '<td' . self::alignAttr($alignments[$index] ?? '') . '>' . self::inline(trim($cells[$index] ?? '')) . '</td>';
            }
            $html .= '</tr>';
            $i++;
        }
        $html .= '</tbody></table></div>';
        return $html;
    }

    /** @return array<int, string> */
    private static function splitTableRow(string $line): array
    {
        $line = trim($line);
        $line = preg_replace('/^\|/', '', $line) ?? $line;
        $line = preg_replace('/\|$/', '', $line) ?? $line;
        return array_map('trim', explode('|', $line));
    }

    private static function alignAttr(string $alignment): string
    {
        return $alignment !== '' ? ' style="text-align:' . $alignment . '"' : '';
    }

    /** @param array<int, string> $lines */
    private static function isBlockStart(array $lines, int $i): bool
    {
        $line = $lines[$i];
        if (preg_match('/^\s{0,3}(`{3,}|~{3,})/', $line)) {
            return true;
        }
        if (preg_match('/^\s{0,3}#{1,6}\s+/', $line)) {
            return true;
        }
        if (preg_match('/^\s{0,3}>\s?/', $line)) {
            return true;
        }
        if (self::matchListItem($line) !== null) {
            return true;
        }
        if (preg_match('/^\s{0,3}([-*_])(?:\s*\1){2,}\s*$/', $line)) {
            return true;
        }
        return self::isTableStart($lines, $i);
    }

    private static function inline(string $text): string
    {
        $tokens = [];
        $store = static function (string $html) use (&$tokens): string {
            $key = "\x1A" . count($tokens) . "\x1A";
            $tokens[$key] = $html;
            return $key;
        };

        // Inline code spans.
        $text = preg_replace_callback('/(`+)([^`]+?)\1/s', static function (array $m) use ($store): string {
            $code = $m[2];
            if (strlen($code) > 1 && $code[0] === ' ' && $code[strlen($code) - 1] === ' ') {
                $code = substr($code, 1, -1);
            }
            return $store('<code>' . e($code) . '</code>');
        }, $text) ?? $text;

        // Images.
        $text = preg_replace_callback('/!\[([^\]]*)\]\(\s*([^\s\)]+)(?:\s+"([^"]*)")?\s*\)/', static function (array $m) use ($store): string {
            $url = self::safeUrl($m[2]);
            if ($url === null) {
                return $m[0];
            }
            $title = isset($m[3]) && $m[3] !== '' ? ' title="' . e($m[3]) . '"' : '';
            return $store('<img src="' . e($url) . '" alt="' . e($m[1]) . '"' . $title . ' loading="lazy">');
        }, $text) ?? $text;

        // Links.
        $text = preg_replace_callback('/(?<!!)\[([^\]]+)\]\(\s*([^\s\)]+)(?:\s+"([^"]*)")?\s*\)/', static function (array $m) use ($store): string {
            $url = self::safeUrl($m[2]);
            if ($url === null) {
                return $m[0];
            }
            $label = self::emphasis(e($m[1]));
            $title = isset($m[3]) && $m[3] !== '' ? ' title="' . e($m[3]) . '"' : '';
            $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
            if (in_array($scheme, ['http', 'https'], true)) {
                return $store('<a href="' . e($url) . '" class="external" title="' . e($m[3] ?? '') . '" rel="noopener noreferrer" target="_blank">' . $label . '</a>');
            }
            if ($scheme === 'mailto') {
                return $store('<a href="' . e($url) . '" class="external"' . $title . '>' . $label . '</a>');
            }
            return $store('<a href="' . e($url) . '" class="internal"' . $title . '>' . $label . '</a>');
        }, $text) ?? $text;

        // Escape everything that remains.
        $text = e($text);
        $text = self::emphasis($text);
        $text = str_replace("\n", "<br>\n", $text);

        // Restore placeholders (loop handles nested placeholders in labels).
        $result = $text;
        do {
            $previous = $result;
            $result = strtr($result, $tokens);
        } while ($result !== $previous);

        return $result;
    }

    private static function emphasis(string $escaped): string
    {
        $escaped = preg_replace('/(\*\*\*|___)(?=\S)(.+?)(?<=\S)\1/s', '<strong><em>$2</em></strong>', $escaped) ?? $escaped;
        $escaped = preg_replace('/\*\*(?=\S)(.+?)(?<=\S)\*\*/s', '<strong>$1</strong>', $escaped) ?? $escaped;
        $escaped = preg_replace('/(?<![\w])__(?=\S)(.+?)(?<=\S)__(?![\w])/s', '<strong>$1</strong>', $escaped) ?? $escaped;
        $escaped = preg_replace('/(?<!\*)\*(?!\*)(?=\S)(.+?)(?<=\S)\*(?!\*)/s', '<em>$1</em>', $escaped) ?? $escaped;
        $escaped = preg_replace('/(?<![\w])_(?=\S)(.+?)(?<=\S)_(?![\w])/s', '<em>$1</em>', $escaped) ?? $escaped;
        $escaped = preg_replace('/~~(?=\S)(.+?)(?<=\S)~~/s', '<del>$1</del>', $escaped) ?? $escaped;
        return $escaped;
    }

    private static function safeUrl(string $url): ?string
    {
        $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $url = preg_replace('/[\x00-\x1F\x7F]/', '', $url) ?? '';
        if ($url === '') {
            return null;
        }
        if (str_starts_with($url, '//')) {
            return null;
        }
        if (preg_match('/^[a-z][a-z0-9+.\-]*:/i', $url)) {
            $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
            if (!in_array($scheme, ['http', 'https', 'mailto'], true)) {
                return null;
            }
        }
        if (preg_match('/[\s"\'<>]/', $url)) {
            return null;
        }
        return $url;
    }
}
