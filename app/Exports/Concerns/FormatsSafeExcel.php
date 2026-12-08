<?php

namespace App\Exports\Concerns;

trait FormatsSafeExcel
{
    /**
     * Neutralize Excel/CSV formula injection on user-supplied text values.
     */
    protected function safeCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str) === 1) {
            return "'" . $str;
        }

        return $str;
    }

    /**
     * Build a safe HYPERLINK formula targeting the auth-protected /files route.
     */
    protected function safeFileHyperlink(?string $path): string
    {
        if (!$path) {
            return '-';
        }

        $url = str_replace('"', '""', route('files.show', ['filename' => basename($path)]));

        return '=HYPERLINK("' . $url . '","Lihat")';
    }

    /**
     * Build a safe HYPERLINK formula only for http(s) URLs.
     */
    protected function safeUrlHyperlink(?string $url): string
    {
        if (!$url) {
            return '-';
        }

        $trimmed = trim($url);
        if (!preg_match('#^https?://#i', $trimmed)) {
            return $this->safeCell($trimmed);
        }

        $escaped = str_replace('"', '""', $trimmed);

        return '=HYPERLINK("' . $escaped . '","' . $escaped . '")';
    }
}
