<?php

declare(strict_types=1);

/**
 * CV parser
 *
 * Reads the t2t of the CV (the same files used to build the PDFs) and returns its
 * main part as data for the web: the sections (+title+) with their paragraphs, bullets
 * and subsections (++title++). The annex after the first [newpage] is not used.
 */

// Inline t2t to html: escape, then [text url] links and bare emails
function cv_inline(string $text): string
{
    $text = htmlspecialchars($text, ENT_QUOTES | ENT_HTML5);
    $text = preg_replace(
        '/\[([^\[\]]+?) (https?:\/\/[^\s\]]+)\]/',
        '<a href="$2" target="_blank" rel="noopener">$1</a>',
        $text
    );
    $text = preg_replace(
        '/(?<![\w.\/])([\w.+-]+@[\w-]+\.[\w.-]+\w)/',
        '<a href="mailto:$1">$1</a>',
        $text
    );
    return $text;
}

// Sections of the main part of the CV
function cv_load(string $file): array
{
    $lines = file($file, FILE_IGNORE_NEW_LINES);
    if (!$lines) {
        throw new RuntimeException("Missing or empty CV: $file");
    }
    $lines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);
    $sections = [];
    $section = null;
    $target = null;
    // The first 3 lines are the t2t header (title, author, date)
    foreach (array_slice($lines, 3) as $line) {
        $line = trim($line);
        if ($line === '[newpage]') {
            break;
        }
        if ($line === '' || $line[0] === '%' || preg_match('/^\[(begin|end)(left|right)\]$/', $line)) {
            continue;
        }
        if (preg_match('/^\[[^\s\]]+\.(png|jpg|jpeg)\]$/i', $line)) {
            continue;
        }
        if (preg_match('/^\+\+([^+].*)\+\+$/', $line, $match)) {
            $section['subs'][] = ['title' => trim($match[1]), 'paras' => [], 'bullets' => []];
            $target = &$section['subs'][count($section['subs']) - 1];
            continue;
        }
        if (preg_match('/^\+([^+].*)\+$/', $line, $match)) {
            unset($target);
            if ($section !== null) {
                $sections[] = $section;
            }
            $section = ['title' => trim($match[1]), 'paras' => [], 'bullets' => [], 'subs' => []];
            $target = &$section;
            continue;
        }
        if (str_starts_with($line, '- ')) {
            $target['bullets'][] = cv_inline(substr($line, 2));
            continue;
        }
        $target['paras'][] = cv_inline($line);
    }
    unset($target);
    if ($section !== null) {
        $sections[] = $section;
    }
    return $sections;
}

// Splits "Company (2019-2022)" or "Company (2007-2011 en Dept. I+D)" in company, years and note
function cv_job(string $title): array
{
    $company = $title;
    $years = '';
    $note = '';
    if (preg_match('/^(.*?)\s*\((.*)\)$/', $title, $match)) {
        $company = $match[1];
        $years = $match[2];
        if (preg_match('/^(\D*\d{4}(?:-\d{4})?)\s*(.*)$/u', $years, $match2)) {
            $years = $match2[1];
            $note = $match2[2];
        }
    }
    return [
        'company' => htmlspecialchars($company, ENT_QUOTES | ENT_HTML5),
        'years' => htmlspecialchars($years, ENT_QUOTES | ENT_HTML5),
        'note' => htmlspecialchars($note, ENT_QUOTES | ENT_HTML5),
    ];
}

// Splits a keywords bullet "Group: a, b, c" in the group and its items
function cv_keywords(string $bullet): array
{
    [$group, $items] = array_pad(explode(':', $bullet, 2), 2, '');
    $items = array_values(array_unique(array_filter(array_map('trim', explode(',', $items)))));
    return ['group' => trim($group), 'items' => $items];
}
