<?php

// Match full headings (including dates) so two jobs at the same company stay distinct.
function expand_experience(string $source): string
{
    [$summary, $extended] = explode('[newpage]', $source, 2);
    $jobs = [];
    $heading = null;
    foreach (explode("\n", $summary) as $line) {
        if (str_starts_with($line, '+')) {
            $heading = preg_match('/^\+\+[^+].*\+\+$/', $line) ? $line : null;
            if ($heading !== null) {
                if (isset($jobs[$heading])) {
                    throw new RuntimeException("Duplicate job: $heading");
                }
                $jobs[$heading] = '';
            }
        } elseif ($heading !== null) {
            $jobs[$heading] .= $line . "\n";
        }
    }

    $lines = explode("\n", $extended);
    $heading = null;
    foreach ($lines as $key => $line) {
        if (str_starts_with($line, '+')) {
            $heading = $line;
        } elseif ($line === '[experience]') {
            if (!isset($jobs[$heading])) {
                throw new RuntimeException("Unknown or repeated [experience] for $heading");
            }
            $lines[$key] = trim($jobs[$heading]);
            unset($jobs[$heading]);
        }
    }
    if ($jobs) {
        throw new RuntimeException('Missing [experience] for ' . implode(', ', array_keys($jobs)));
    }
    return $summary . '[newpage]' . implode("\n", $lines);
}
